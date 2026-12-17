---
title: "Building Monica : notre suite de tests s’est heurtée à la limite de pulls de Docker Hub"
slug: docker-hub-rate-limit
date: 2026-12-18
author: 'Alexis Saettler'
description: "Notre CI s’est mise à échouer avant même qu’un seul test ne s’exécute, sur une erreur 429 de Docker Hub. Pourquoi cela arrive sur des runners partagés, et le petit changement que nous avons fait pour ne plus dépendre des pulls anonymes."
---
Il y a quelques jours, nos jobs de test se sont mis à échouer d’une façon que nous n’avions jamais vue. Aucun test n’était rouge. Aucun test ne s’était même exécuté. Le job s’arrêtait pendant que GitHub Actions préparait encore la machine, sur les pull requests comme sur `main`.

Cet article explique ce qui se passait, comment nous l’avons corrigé dans la [pull request #8305](https://github.com/monicahq/monica/pull/8305), et ce que cette correction nous coûte. Il ne concerne que l’intégration continue du projet : ni la version hébergée de Monica ni les installations auto-hébergées n’ont été touchées.

## Ce que nous avons vu

Le workflow de test de Monica démarre deux conteneurs de service à côté du job. [Meilisearch](https://www.meilisearch.com/) est le moteur de recherche de référence : les tests qui vérifient la correspondance, la tolérance aux fautes de frappe et le classement s’exécutent sur un vrai moteur. MariaDB tourne dans un conteneur parce que l’image du runner embarque MySQL mais pas MariaDB. Les deux images venaient de Docker Hub.

Avant d’exécuter la moindre étape, le runner télécharge ces images. Sur [l’une des exécutions en échec](https://github.com/monicahq/monica/actions/runs/49894866667), le journal de cette phase ressemblait à ceci (abrégé) :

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

Trois tentatives, trois refus, puis chaque étape suivante a échoué parce que le job n’avait plus rien sur quoi travailler. Nous ne nous connectons jamais à Docker Hub dans ce workflow, donc le message « incorrect username or password » est trompeur. La dernière ligne dit ce qui se passait vraiment : le point d’accès qui délivre les jetons pour les pulls anonymes répondait `429 Too Many Requests`.

La vérification des licences, dans un autre workflow, a échoué le même soir pour la même raison. Elle utilise `fsfe/reuse-action`, qui construit un conteneur à partir d’un `Dockerfile` basé sur `fsfe/reuse:6`, lui aussi sur Docker Hub, et la construction a échoué en récupérant un jeton auprès du même point d’accès.

## Pourquoi un projet qui télécharge deux images est limité

Docker Hub [limite les pulls anonymes](https://docs.docker.com/docker-hub/usage/pulls/) à 100 toutes les 6 heures, et le compteur n’est pas rattaché à un compte, puisqu’il n’y en a pas. Il est rattaché à l’adresse d’où vient la requête : une adresse IPv4, ou un sous-réseau IPv6 /64.

Un runner hébergé par GitHub est une machine virtuelle neuve, mais il n’a pas d’adresse bien à lui. De nombreux runners, qui exécutent les jobs de nombreux projets sans lien entre eux, accèdent à Internet par des adresses qu’ils partagent. Le quota que nous consommions n’était donc pas le nôtre : il appartenait à tous ceux dont les jobs sortaient par la même adresse au même moment. Notre workflow télécharge une ou deux images par job, ce qui est très peu, mais il suffit de quelques voisins très actifs pour épuiser le compteur de tous ceux qui sont derrière cette adresse. La documentation de Docker met précisément en garde contre cela pour les plateformes de CI, qui peuvent partager une même adresse entre de nombreux utilisateurs.

Cela signifie aussi que le résultat dépend de la machine, et donc de l’adresse, sur laquelle tombe un job, ce qu’un projet ne peut pas choisir.

Nous n’avions jamais eu à y penser, et nous ne voulions pas d’une correction qui dépende du bon vouloir de Docker Hub ou du trafic des autres projets.

## Correction 1 : télécharger les images de service via un miroir

Google exploite un cache public de Docker Hub à l’adresse `mirror.gcr.io`. [Selon Google](https://docs.cloud.google.com/artifact-registry/docs/pull-cached-dockerhub-images), il met en cache les images publiques fréquemment demandées, et télécharger une image en cache ne compte pas dans les limites de Docker Hub. Meilisearch et MariaDB sont assez populaires pour y figurer.

Les images et leurs versions restent exactement les mêmes. Seul le registry placé devant elles change :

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

Deux détails méritent d’être signalés.

L’expression `case()` est là parce qu’un service dont l’image est une chaîne vide n’est pas démarré du tout. Quand une pull request ne touche pas au code, le job `changes` le signale, et le job de test ignore les deux conteneurs au lieu de les télécharger pour rien. Cela existait déjà avant ce changement, et évitait déjà les pulls sur chaque pull request qui ne touche pas au code.

L’autre détail est `library/`. Quand vous écrivez `mariadb:11.8`, Docker l’étend silencieusement en `docker.io/library/mariadb:11.8`, parce que les images officielles vivent dans l’espace de noms `library`. Un miroir ne fait pas cette expansion à votre place, donc le chemin complet doit être écrit. Les images publiées par une organisation, comme `getmeili/meilisearch`, gardent leur chemin habituel.

Si vous voulez essayer la même chose dans votre propre workflow, la règle est courte :

```yaml
# Docker Hub :             Via le miroir :
# getmeili/meilisearch  →  mirror.gcr.io/getmeili/meilisearch
# mariadb               →  mirror.gcr.io/library/mariadb
# postgres              →  mirror.gcr.io/library/postgres
services:
  database:
    image: mirror.gcr.io/library/postgres:17
```

## Correction 2 : ne plus construire un conteneur pour lancer un outil Python

La vérification des licences avait une autre forme du même problème. `fsfe/reuse-action` est une action de type conteneur : chaque exécution construit une image à partir d’un `Dockerfile`, et ce `Dockerfile` commence par `FROM` une image de Docker Hub. Nous téléchargions une image uniquement pour lancer `reuse lint`.

Or `reuse` est un paquet Python, publié sur PyPI, et le runner dispose déjà de `pipx`. L’action a donc disparu :

```diff
       - name: Checkout sources
         uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1

+      # Run from PyPI: fsfe/reuse-action builds on an image from Docker Hub,
+      # which limits anonymous pulls from the addresses the runners share.
       - name: Run reuse lint
-        uses: fsfe/reuse-action@676e2d560c9a403aa252096d99fcab3e1132b0f5 # v6.0.0
+        run: pipx run reuse==6.3.0 lint
```

`pipx run` installe le paquet dans un environnement temporaire et isolé, puis l’exécute, de sorte que rien ne déborde sur le reste du job. La version est épinglée, comme l’action l’était à un commit, donc la vérification ne peut pas changer sous nos pieds sans une pull request. Vous pouvez lancer la même commande sur votre machine :

```bash
pipx run reuse==6.3.0 lint
```

## Ce que cela coûte

Ce n’est pas gratuit, et la pull request le dit.

`mirror.gcr.io` est un cache tiers, et nous l’utilisons sans solution de repli. Google ne met en cache que les images demandées souvent, et ne promet pas de conserver une image donnée indéfiniment. Quand Docker lui-même est configuré avec un miroir (`registry-mirrors` dans `daemon.json`), il se rabat sur Docker Hub si le miroir n’a pas l’image. Nommer le miroir directement dans la référence de l’image, comme nous le faisons, supprime ce repli : si le miroir ne sert pas un tag, le job échoue.

Concrètement, cela veut dire que lorsque nous passerons Meilisearch ou MariaDB à une version tout juste publiée, le miroir pourrait ne pas la servir encore, et les tests échoueront jusqu’à ce qu’il le fasse. Nous savons à quoi ressemble cet échec, et nous avons décidé de le préférer aux échecs sur lesquels nous ne pouvons rien.

Nous avons envisagé deux alternatives :

- **Se connecter à Docker Hub.** Les pulls authentifiés bénéficient d’une limite plus élevée, mais cela suppose un compte Docker et un secret dans le dépôt, et les secrets ne sont pas disponibles pour les workflows déclenchés depuis des forks, d’où viennent la plupart des contributions extérieures.
- **Héberger nos propres copies des images.** Cela supprimerait totalement la dépendance, mais c’est une chose de plus à maintenir, à tenir à jour et à payer, pour deux conteneurs de test.

## Si vous faites tourner votre CI sur des runners partagés

Ce que nous en retenons, et ce que vous voudrez peut-être vérifier dans vos propres workflows :

1. Listez tout ce qui télécharge depuis Docker Hub : `services:`, `container:`, les étapes `docker://`, et les actions de type conteneur, dont vous ne voyez pas le `Dockerfile` dans votre fichier de workflow.
2. Rappelez-vous qu’un pull anonyme est compté par adresse, et que sur des runners hébergés cette adresse est partagée avec d’autres.
3. Écrivez les images officielles en entier (`library/…`) quand vous passez par un miroir.
4. Quand un outil existe sous forme de paquet, exécutez le paquet plutôt qu’une image construite autour.
5. Épinglez les versions partout, qu’il s’agisse d’un tag d’image, d’un commit ou d’une version de paquet.

Tout le changement tient en une poignée de lignes dans deux fichiers de workflow, et vous pouvez le lire dans la [pull request #8305](https://github.com/monicahq/monica/pull/8305). Depuis qu’elle a été fusionnée, nos tests échouent pour les raisons pour lesquelles des tests sont censés échouer.
