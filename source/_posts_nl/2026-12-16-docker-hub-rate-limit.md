---
title: "Building Monica: onze testsuite liep tegen de pull-limiet van Docker Hub aan"
slug: docker-hub-rate-limit
date: 2026-12-16
author: 'Alexis Saettler'
description: "Onze CI begon te falen voordat er ook maar één test draaide, door een 429 van Docker Hub. Waarom dat gebeurt op gedeelde runners, en de kleine wijziging die we maakten om niet meer van anonieme pulls af te hangen."
---
Een paar dagen geleden begonnen onze testjobs te falen op een manier die we nog nooit hadden gezien. Er was geen enkele test rood. Er was zelfs geen enkele test gedraaid. De job stopte terwijl GitHub Actions nog bezig was de machine voor te bereiden, zowel bij pull requests als op `main`.

Dit artikel legt uit wat er aan de hand was, hoe we het hebben opgelost in [pull request #8305](https://github.com/monicahq/monica/pull/8305) en wat die oplossing ons kost. Het gaat alleen over de continuous integration van het project: noch de gehoste versie van Monica, noch zelf gehoste installaties werden getroffen.

## Wat we zagen

De testworkflow van Monica start naast de job twee servicecontainers. [Meilisearch](https://www.meilisearch.com/) is de referentiezoekmachine: de tests die matching, typotolerantie en ranking bewijzen draaien tegen een echte. MariaDB draait als container omdat de runner-image wel MySQL meelevert, maar geen MariaDB. Beide images kwamen van Docker Hub.

Voordat er een stap draait, haalt de runner die images binnen. Bij [een van de mislukte runs](https://github.com/monicahq/monica/actions/runs/49894866667) zag het log van die fase er zo uit (ingekort):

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

Drie pogingen, drie weigeringen, en daarna faalde elke volgende stap omdat de job niets had om mee te werken. We loggen in deze workflow nooit in bij Docker Hub, dus de melding "incorrect username or password" is misleidend. De laatste regel zegt wat er echt gebeurde: het endpoint dat tokens uitgeeft voor anonieme pulls antwoordde met `429 Too Many Requests`.

De licentiecontrole in een andere workflow faalde diezelfde avond om dezelfde reden. Die gebruikt `fsfe/reuse-action`, dat een container bouwt uit een `Dockerfile` op basis van `fsfe/reuse:6`, ook op Docker Hub, en de build faalde bij het ophalen van een token bij hetzelfde endpoint.

## Waarom een project dat twee images ophaalt een rate limit krijgt

Docker Hub [beperkt anonieme pulls](https://docs.docker.com/docker-hub/usage/pulls/) tot 100 per 6 uur, en de teller hangt niet aan een account, want dat is er niet. Hij hangt aan het adres waarvandaan het verzoek komt: één IPv4-adres of één IPv6 /64-subnet.

Een door GitHub gehoste runner is een verse virtuele machine, maar krijgt geen eigen adres. Veel runners, die jobs draaien voor veel niet-verwante projecten, bereiken het internet via adressen die ze delen. Het quotum dat we opmaakten was dus niet het onze: het was van iedereen wiens jobs toevallig op hetzelfde moment via hetzelfde adres naar buiten gingen. Onze workflow haalt per job één of twee images op, wat heel weinig is, maar een paar drukke buren zijn genoeg om de teller voor iedereen achter dat adres leeg te trekken. De documentatie van Docker zelf waarschuwt precies hiervoor bij CI-platforms, die één adres kunnen delen tussen veel gebruikers.

Het betekent ook dat de uitkomst afhangt van op welke machine, en dus welk adres, een job terechtkomt, en dat kan een project niet kiezen.

We hadden hier nooit eerder over na hoeven denken, en we wilden geen oplossing die afhangt van de goodwill van Docker Hub of van het verkeer van andere projecten.

## Oplossing 1: haal de service-images op via een mirror

Google draait op `mirror.gcr.io` een publieke cache van Docker Hub. [Volgens Google](https://docs.cloud.google.com/artifact-registry/docs/pull-cached-dockerhub-images) cachet die vaak opgevraagde publieke images, en telt het ophalen van een gecachete image niet mee voor de rate limits van Docker Hub. Meilisearch en MariaDB zijn populair genoeg om er te staan.

De images en hun versies blijven precies hetzelfde. Alleen het register ervoor verandert:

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

Twee details verdienen aandacht.

De `case()`-expressie staat er omdat een service waarvan de image een lege string is helemaal niet wordt gestart. Wanneer een pull request de code niet raakt, zegt de `changes`-job dat, en slaat de testjob beide containers over in plaats van ze voor niets op te halen. Dat bestond al vóór deze wijziging, en het voorkwam al pulls bij elke pull request die geen code raakt.

Het andere detail is `library/`. Als je `mariadb:11.8` schrijft, breidt Docker dat stilzwijgend uit tot `docker.io/library/mariadb:11.8`, omdat officiële images onder de namespace `library` staan. Een mirror doet die uitbreiding niet voor je, dus het volledige pad moet worden uitgeschreven. Images die door een organisatie zijn gepubliceerd, zoals `getmeili/meilisearch`, houden hun gebruikelijke pad.

Als je hetzelfde in je eigen workflow wilt proberen, is de regel kort:

```yaml
# Docker Hub:              Via de mirror:
# getmeili/meilisearch  →  mirror.gcr.io/getmeili/meilisearch
# mariadb               →  mirror.gcr.io/library/mariadb
# postgres              →  mirror.gcr.io/library/postgres
services:
  database:
    image: mirror.gcr.io/library/postgres:17
```

## Oplossing 2: stop met het bouwen van een container om een Python-tool te draaien

De licentiecontrole had een andere vorm van hetzelfde probleem. `fsfe/reuse-action` is een containeractie: elke run bouwt een image uit een `Dockerfile`, en die `Dockerfile` begint met `FROM` een image op Docker Hub. We haalden een image op om alleen `reuse lint` te draaien.

Maar `reuse` is een Python-pakket, gepubliceerd op PyPI, en de runner heeft al `pipx`. Dus verdween de actie:

```diff
       - name: Checkout sources
         uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1

+      # Run from PyPI: fsfe/reuse-action builds on an image from Docker Hub,
+      # which limits anonymous pulls from the addresses the runners share.
       - name: Run reuse lint
-        uses: fsfe/reuse-action@676e2d560c9a403aa252096d99fcab3e1132b0f5 # v6.0.0
+        run: pipx run reuse==6.3.0 lint
```

`pipx run` installeert het pakket in een tijdelijke, geïsoleerde omgeving en draait het, zodat er niets doorlekt naar de rest van de job. De versie is vastgepind, zoals de actie vastgepind was op een commit, zodat de controle niet onder ons kan veranderen zonder een pull request. Je kunt hetzelfde commando op je eigen machine draaien:

```bash
pipx run reuse==6.3.0 lint
```

## Wat dit kost

Dit is niet gratis, en de pull request zegt dat ook.

`mirror.gcr.io` is een cache van een derde partij, en we gebruiken die zonder fallback. Google cachet alleen images die vaak worden opgevraagd en belooft niet een bepaalde image voor altijd te bewaren. Wanneer Docker zelf is ingesteld met een mirror (`registry-mirrors` in `daemon.json`), valt het terug op Docker Hub als de mirror een image niet heeft. De mirror rechtstreeks in de image-verwijzing noemen, zoals wij doen, betekent dat die fallback er niet is: als de mirror een tag niet levert, faalt de job.

In de praktijk betekent het dat als we Meilisearch of MariaDB upgraden naar een net uitgebrachte versie, de mirror die mogelijk nog niet levert, en de tests falen totdat dat wel zo is. We weten hoe die storing eruitziet, en we hebben besloten dat we die verkiezen boven storingen waar we niets aan kunnen doen.

We overwogen twee alternatieven:

- **Inloggen bij Docker Hub.** Geauthenticeerde pulls krijgen een hogere limiet, maar dat vraagt om een Docker-account en een secret in de repository, en secrets zijn niet beschikbaar voor workflows die vanuit forks worden gestart, en daar komen de meeste bijdragen van buitenaf vandaan.
- **Onze eigen kopieën van de images hosten.** Dat zou de afhankelijkheid helemaal wegnemen, maar het is nog iets om te onderhouden, actueel te houden en te betalen, voor twee testcontainers.

## Als je CI draait op gedeelde runners

Wat wij hieruit hebben meegenomen, en wat je misschien in je eigen workflows wilt controleren:

1. Maak een lijst van alles wat van Docker Hub ophaalt: `services:`, `container:`, `docker://`-stappen en containeracties, waarvan je de `Dockerfile` niet ziet in je workflowbestand.
2. Onthoud dat een anonieme pull per adres wordt geteld, en dat dat adres op gehoste runners wordt gedeeld met anderen.
3. Schrijf officiële images voluit (`library/…`) wanneer je via een mirror gaat.
4. Als een tool als pakket bestaat, draai dan het pakket in plaats van een image dat eromheen is gebouwd.
5. Pin overal versies vast, of het nu gaat om een image-tag, een commit of een pakketversie.

De hele wijziging is een handvol regels in twee workflowbestanden, en je kunt haar nalezen in [pull request #8305](https://github.com/monicahq/monica/pull/8305). Sinds ze is gemerged, falen onze tests om de redenen waarom tests horen te falen.
