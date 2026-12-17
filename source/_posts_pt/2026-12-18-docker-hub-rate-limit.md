---
title: "Building Monica: a nossa suite de testes bateu no limite de pulls do Docker Hub"
slug: docker-hub-rate-limit
date: 2026-12-18
author: 'Alexis Saettler'
description: "A nossa CI começou a falhar antes de um único teste correr, com um 429 do Docker Hub. Porque acontece em runners partilhados e a pequena alteração que fizemos para deixar de depender de pulls anónimos."
---
Há alguns dias, os nossos jobs de testes começaram a falhar de uma forma que nunca tínhamos visto. Nenhum teste estava vermelho. Nenhum teste chegou sequer a correr. O job parava enquanto o GitHub Actions ainda preparava a máquina, tanto em pull requests como em `main`.

Este artigo explica o que se passava, como o corrigimos na [pull request #8305](https://github.com/monicahq/monica/pull/8305) e o que essa correção nos custa. Diz respeito apenas à integração contínua do projeto: nem a versão alojada do Monica nem as instalações auto-alojadas foram afetadas.

## O que vimos

O workflow de testes do Monica arranca dois contentores de serviço ao lado do job. O [Meilisearch](https://www.meilisearch.com/) é o motor de pesquisa de referência: os testes que verificam a correspondência, a tolerância a erros de escrita e a ordenação correm contra um motor real. O MariaDB corre num contentor porque a imagem do runner traz o MySQL mas não o MariaDB. As duas imagens vinham do Docker Hub.

Antes de executar qualquer passo, o runner descarrega essas imagens. Numa [das execuções que falharam](https://github.com/monicahq/monica/actions/runs/49894866667), o registo dessa fase tinha este aspeto (abreviado):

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

Três tentativas, três recusas, e depois todos os passos seguintes falharam porque o job não tinha nada com que trabalhar. Neste workflow nunca iniciamos sessão no Docker Hub, por isso o «incorrect username or password» é enganador. A última linha diz o que realmente se passava: o endpoint que entrega os tokens para os pulls anónimos respondia `429 Too Many Requests`.

A verificação de licenças, noutro workflow, falhou na mesma noite pelo mesmo motivo. Usa o `fsfe/reuse-action`, que constrói um contentor a partir de um `Dockerfile` baseado em `fsfe/reuse:6`, também no Docker Hub, e a construção falhou ao obter um token do mesmo endpoint.

## Porque é que um projeto que descarrega duas imagens é limitado

O Docker Hub [limita os pulls anónimos](https://docs.docker.com/docker-hub/usage/pulls/) a 100 por 6 horas, e o contador não está associado a uma conta, porque não há nenhuma. Está associado ao endereço de onde vem o pedido: um endereço IPv4 ou uma sub-rede IPv6 /64.

Um runner alojado pelo GitHub é uma máquina virtual nova, mas não tem um endereço só seu. Muitos runners, que executam jobs de muitos projetos sem relação entre si, chegam à internet por endereços que partilham. A quota que gastávamos não era, portanto, nossa: pertencia a todos aqueles cujos jobs saíam pelo mesmo endereço ao mesmo tempo. O nosso workflow descarrega uma ou duas imagens por job, o que é muito pouco, mas bastam alguns vizinhos muito ativos para esgotar o contador de todos os que estão atrás desse endereço. A própria documentação do Docker avisa exatamente disto para as plataformas de CI, que podem partilhar um endereço entre muitos utilizadores.

Significa também que o resultado depende da máquina, e do endereço, em que um job calha, algo que um projeto não pode escolher.

Nunca tínhamos precisado de pensar nisto, e não queríamos uma correção que dependesse da boa vontade do Docker Hub ou do tráfego de outros projetos.

## Correção 1: descarregar as imagens de serviço através de um mirror

A Google mantém uma cache pública do Docker Hub em `mirror.gcr.io`. [Segundo a Google](https://docs.cloud.google.com/artifact-registry/docs/pull-cached-dockerhub-images), guarda em cache as imagens públicas pedidas com frequência, e descarregar uma imagem em cache não conta para os limites do Docker Hub. O Meilisearch e o MariaDB são populares o suficiente para lá estarem.

As imagens e as suas versões ficam exatamente iguais. Só muda o registry à frente delas:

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

Há dois detalhes que vale a pena assinalar.

A expressão `case()` existe porque um serviço cuja imagem é uma cadeia vazia não é arrancado de todo. Quando uma pull request não toca no código, o job `changes` di-lo, e o job de testes salta os dois contentores em vez de os descarregar para nada. Isto já existia antes desta alteração, e já evitava pulls em todas as pull requests que não tocam no código.

O outro detalhe é `library/`. Quando escreve `mariadb:11.8`, o Docker expande-o silenciosamente para `docker.io/library/mariadb:11.8`, porque as imagens oficiais vivem no espaço de nomes `library`. Um mirror não faz essa expansão por si, por isso o caminho completo tem de ser escrito. As imagens publicadas por uma organização, como `getmeili/meilisearch`, mantêm o caminho habitual.

Se quiser experimentar o mesmo no seu próprio workflow, a regra é curta:

```yaml
# Docker Hub:              Através do mirror:
# getmeili/meilisearch  →  mirror.gcr.io/getmeili/meilisearch
# mariadb               →  mirror.gcr.io/library/mariadb
# postgres              →  mirror.gcr.io/library/postgres
services:
  database:
    image: mirror.gcr.io/library/postgres:17
```

## Correção 2: deixar de construir um contentor para executar uma ferramenta Python

A verificação de licenças tinha outra forma do mesmo problema. O `fsfe/reuse-action` é uma action de contentor: cada execução constrói uma imagem a partir de um `Dockerfile`, e esse `Dockerfile` começa com `FROM` uma imagem do Docker Hub. Estávamos a descarregar uma imagem só para executar `reuse lint`.

Mas o `reuse` é um pacote Python, publicado no PyPI, e o runner já tem o `pipx`. Por isso a action desapareceu:

```diff
       - name: Checkout sources
         uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1

+      # Run from PyPI: fsfe/reuse-action builds on an image from Docker Hub,
+      # which limits anonymous pulls from the addresses the runners share.
       - name: Run reuse lint
-        uses: fsfe/reuse-action@676e2d560c9a403aa252096d99fcab3e1132b0f5 # v6.0.0
+        run: pipx run reuse==6.3.0 lint
```

O `pipx run` instala o pacote num ambiente temporário e isolado e executa-o, pelo que nada passa para o resto do job. A versão está fixada, tal como a action estava fixada a um commit, por isso a verificação não pode mudar debaixo de nós sem uma pull request. Pode executar o mesmo comando na sua própria máquina:

```bash
pipx run reuse==6.3.0 lint
```

## O que isto custa

Não é grátis, e a pull request di-lo.

O `mirror.gcr.io` é uma cache de terceiros, e usamo-lo sem qualquer alternativa. A Google só guarda em cache as imagens pedidas com frequência, e não promete manter uma dada imagem para sempre. Quando o próprio Docker está configurado com um mirror (`registry-mirrors` no `daemon.json`), recorre ao Docker Hub se o mirror não tiver uma imagem. Indicar o mirror diretamente na referência da imagem, como fazemos, significa que esse recurso não existe: se o mirror não servir um tag, o job falha.

Na prática, quando atualizarmos o Meilisearch ou o MariaDB para uma versão acabada de sair, o mirror pode ainda não a servir, e os testes falharão até que o faça. Sabemos como é essa falha, e decidimos preferi-la a falhas em que não podemos fazer nada.

Considerámos duas alternativas:

- **Iniciar sessão no Docker Hub.** Os pulls autenticados têm um limite mais alto, mas isso implica uma conta Docker e um segredo no repositório, e os segredos não estão disponíveis para workflows acionados a partir de forks, de onde vem a maioria das contribuições externas.
- **Alojar as nossas próprias cópias das imagens.** Eliminaria a dependência por completo, mas é mais uma coisa para manter, atualizar e pagar, para dois contentores de teste.

## Se executa CI em runners partilhados

O que retirámos disto, e o que talvez queira verificar nos seus próprios workflows:

1. Liste tudo o que descarrega do Docker Hub: `services:`, `container:`, os passos `docker://` e as actions de contentor, cujo `Dockerfile` não vê no seu ficheiro de workflow.
2. Lembre-se de que um pull anónimo é contado por endereço, e de que nos runners alojados esse endereço é partilhado com outras pessoas.
3. Escreva as imagens oficiais por inteiro (`library/…`) quando passar por um mirror.
4. Quando uma ferramenta existe como pacote, execute o pacote em vez de uma imagem construída à sua volta.
5. Fixe as versões em todo o lado, seja um tag de imagem, um commit ou a versão de um pacote.

Toda a alteração são meia dúzia de linhas em dois ficheiros de workflow, e pode lê-la na [pull request #8305](https://github.com/monicahq/monica/pull/8305). Desde que foi integrada, os nossos testes falham pelas razões por que os testes devem falhar.
