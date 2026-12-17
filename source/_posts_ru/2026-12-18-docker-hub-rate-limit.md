---
title: 'Building Monica: наш набор тестов упёрся в лимит загрузок Docker Hub'
slug: docker-hub-rate-limit
date: 2026-12-18
author: 'Alexis Saettler'
description: 'Наш CI начал падать ещё до запуска первого теста из-за ответа 429 от Docker Hub. Почему так бывает на общих раннерах и какое небольшое изменение мы внесли, чтобы не зависеть от анонимных загрузок.'
---
Несколько дней назад наши тестовые задания стали падать так, как мы раньше не видели. Ни один тест не был красным. Ни один тест даже не успел запуститься. Задание останавливалось, пока GitHub Actions ещё готовил машину, и в pull request'ах, и в `main`.

В этой статье мы расскажем, что происходило, как мы это исправили в [pull request #8305](https://github.com/monicahq/monica/pull/8305) и чего нам это стоит. Речь только о непрерывной интеграции проекта: ни хостируемая версия Monica, ни установки на собственных серверах не пострадали.

## Что мы увидели

Тестовый workflow Monica запускает рядом с заданием два сервисных контейнера. [Meilisearch](https://www.meilisearch.com/) это эталонный поисковый движок: тесты, которые проверяют сопоставление, устойчивость к опечаткам и ранжирование, идут против настоящего Meilisearch. MariaDB работает как контейнер, потому что образ раннера содержит MySQL, но не MariaDB. Оба образа брались из Docker Hub.

Перед любым шагом раннер загружает эти образы. В [одном из упавших запусков](https://github.com/monicahq/monica/actions/runs/49894866667) лог этой фазы выглядел так (сокращённо):

```text
Starting meilisearch service container
/usr/bin/docker pull getmeili/meilisearch:v1.60
Error response from daemon: authentication required - incorrect username or password
Docker pull failed with exit code 1, back off 6.682 seconds before retry.
/usr/bin/docker pull getmeili/meilisearch:v1.60
Error response from daemon: authentication required - incorrect username or password
Docker pull failed with exit code 1, back off 1.867 seconds before retry.
/usr/bin/docker pull getmeili/meilisearch:v1.60
Error response from daemon: error from registry: failed to resolve reference
  "docker.io/getmeili/meilisearch:v1.60": failed to authorize: failed to fetch
  oauth token: unexpected status from POST request to
  https://auth.docker.io/token: 429 Too Many Requests
Docker pull failed with exit code 1
```

Три попытки, три отказа, а после этого каждый следующий шаг падал, потому что у задания не было с чем работать. В этом workflow мы никогда не входим в Docker Hub, поэтому «incorrect username or password» вводит в заблуждение. Последняя строка говорит, что происходило на самом деле: эндпоинт, который выдаёт токены для анонимных загрузок, отвечал `429 Too Many Requests`.

Проверка лицензий в другом workflow упала тем же вечером по той же причине. Она использует `fsfe/reuse-action`, который собирает контейнер из `Dockerfile` на основе `fsfe/reuse:6`, тоже из Docker Hub, и сборка упала при получении токена с того же эндпоинта.

## Почему проект, который загружает два образа, попадает под лимит

Docker Hub [ограничивает анонимные загрузки](https://docs.docker.com/docker-hub/usage/pulls/) до 100 за 6 часов, и счётчик привязан не к аккаунту, потому что аккаунта нет. Он привязан к адресу, с которого пришёл запрос: одному адресу IPv4 или одной подсети IPv6 /64.

Раннер, размещённый на GitHub, это новая виртуальная машина, но собственного адреса у неё нет. Множество раннеров, выполняющих задания множества не связанных между собой проектов, выходят в интернет через общие адреса. Поэтому квота, которую мы тратили, была не нашей: она принадлежала всем, чьи задания случайно выходили через тот же адрес в то же время. Наш workflow загружает один или два образа за задание, это очень мало, но нескольких загруженных соседей достаточно, чтобы исчерпать счётчик для всех, кто стоит за этим адресом. Документация самого Docker предупреждает именно об этом для CI-платформ, которые могут использовать один адрес для многих пользователей.

Это значит и то, что результат зависит от того, на какую машину и на какой адрес попадёт задание, а проект выбрать это не может.

Раньше нам не приходилось об этом думать, и нам не хотелось исправления, которое зависит от доброй воли Docker Hub или от трафика чужих проектов.

## Исправление 1: загружать образы сервисов через зеркало

Google держит публичный кеш Docker Hub по адресу `mirror.gcr.io`. [По словам Google](https://docs.cloud.google.com/artifact-registry/docs/pull-cached-dockerhub-images), он кеширует часто запрашиваемые публичные образы, а загрузка кешированного образа не учитывается в лимитах Docker Hub. Meilisearch и MariaDB достаточно популярны, чтобы там быть.

Образы и их версии остаются точно такими же. Меняется только реестр перед ними:

```diff
 services:
   meilisearch:
     # An empty image does not start the service.
-    image: ${{ case(needs.changes.outputs.code == 'true', 'getmeili/meilisearch:v1.60', '') }}
+    image: ${{ case(needs.changes.outputs.code == 'true', 'mirror.gcr.io/getmeili/meilisearch:v1.60', '') }}
     env:
       MEILI_MASTER_KEY: testing-master-key
       MEILI_NO_ANALYTICS: true

   # The runner ships MySQL but not MariaDB, so MariaDB runs as a container,
   # started only for its own matrix entries.
   mariadb:
-    image: ${{ case(needs.changes.outputs.code == 'true' && matrix.connection == 'mariadb', 'mariadb:11.8', '') }}
+    image: ${{ case(needs.changes.outputs.code == 'true' && matrix.connection == 'mariadb', 'mirror.gcr.io/library/mariadb:11.8', '') }}
     env:
       MARIADB_ROOT_PASSWORD: root
       MARIADB_DATABASE: monica
```

Стоит отметить две детали.

Выражение `case()` нужно потому, что сервис с пустой строкой вместо образа вообще не запускается. Когда pull request не затрагивает код, задание `changes` сообщает об этом, и тестовое задание пропускает оба контейнера, а не загружает их впустую. Это появилось ещё до данного изменения и уже избавляло от загрузок в каждом pull request, не затрагивающем код.

Вторая деталь это `library/`. Когда вы пишете `mariadb:11.8`, Docker молча расширяет это до `docker.io/library/mariadb:11.8`, потому что официальные образы лежат в пространстве имён `library`. Зеркало этого расширения за вас не делает, поэтому полный путь нужно написать явно. Образы, опубликованные организацией, такие как `getmeili/meilisearch`, сохраняют свой обычный путь.

Если вы хотите попробовать то же самое в своём workflow, правило короткое:

```yaml
# Docker Hub:              Через зеркало:
# getmeili/meilisearch  →  mirror.gcr.io/getmeili/meilisearch
# mariadb               →  mirror.gcr.io/library/mariadb
# postgres              →  mirror.gcr.io/library/postgres
services:
  database:
    image: mirror.gcr.io/library/postgres:17
```

## Исправление 2: не собирать контейнер ради запуска инструмента на Python

У проверки лицензий была другая форма той же проблемы. `fsfe/reuse-action` это контейнерный action: каждый запуск собирает образ из `Dockerfile`, а этот `Dockerfile` начинается с `FROM` образа из Docker Hub. Мы загружали образ только ради запуска `reuse lint`.

Но `reuse` это пакет на Python, опубликованный в PyPI, а на раннере уже есть `pipx`. Поэтому action убрали:

```diff
       - name: Checkout sources
         uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1

+      # Run from PyPI: fsfe/reuse-action builds on an image from Docker Hub,
+      # which limits anonymous pulls from the addresses the runners share.
       - name: Run reuse lint
-        uses: fsfe/reuse-action@676e2d560c9a403aa252096d99fcab3e1132b0f5 # v6.0.0
+        run: pipx run reuse==6.3.0 lint
```

`pipx run` устанавливает пакет во временное изолированное окружение и запускает его, так что ничего не просачивается в остальную часть задания. Версия закреплена, как action был закреплён на коммите, поэтому проверка не может измениться у нас под ногами без pull request. Ту же команду можно запустить на своей машине:

```bash
pipx run reuse==6.3.0 lint
```

## Чего это стоит

Это не бесплатно, и pull request говорит об этом прямо.

`mirror.gcr.io` это кеш третьей стороны, и мы используем его без запасного варианта. Google кеширует только часто запрашиваемые образы и не обещает хранить конкретный образ вечно. Когда сам Docker настроен на зеркало (`registry-mirrors` в `daemon.json`), он возвращается к Docker Hub, если в зеркале нет образа. Если указать зеркало прямо в ссылке на образ, как делаем мы, такого запасного пути нет: если зеркало не отдаёт тег, задание падает.

На практике это значит, что когда мы обновляем Meilisearch или MariaDB до только что вышедшей версии, зеркало может её ещё не отдавать, и тесты будут падать, пока она не появится. Мы знаем, как выглядит такой сбой, и решили, что он нам больше по душе, чем сбои, с которыми мы ничего не можем поделать.

Мы рассматривали две альтернативы:

- **Вход в Docker Hub.** Авторизованные загрузки получают более высокий лимит, но для этого нужны аккаунт Docker и секрет в репозитории, а секреты недоступны workflow, запущенным из форков, откуда приходит большая часть внешних вкладов.
- **Собственные копии образов.** Это полностью убрало бы зависимость, но это ещё одна вещь, которую нужно поддерживать, обновлять и оплачивать, ради двух тестовых контейнеров.

## Если вы запускаете CI на общих раннерах

Вот что мы из этого вынесли и что вы, возможно, захотите проверить в своих workflow:

1. Составьте список всего, что загружает из Docker Hub: `services:`, `container:`, шаги `docker://` и контейнерные action'ы, `Dockerfile` которых вы не видите в файле workflow.
2. Помните, что анонимная загрузка считается по адресу, а на размещённых раннерах этот адрес общий с другими людьми.
3. Пишите официальные образы полностью (`library/…`), когда идёте через зеркало.
4. Если инструмент существует как пакет, запускайте пакет, а не образ, собранный вокруг него.
5. Закрепляйте версии везде, будь то тег образа, коммит или версия пакета.

Всё изменение это горсть строк в двух файлах workflow, и вы можете прочитать его в [pull request #8305](https://github.com/monicahq/monica/pull/8305). С тех пор как его влили, наши тесты падают по тем причинам, по которым тесты и должны падать.
