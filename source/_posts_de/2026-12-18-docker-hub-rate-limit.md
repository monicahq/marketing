---
title: "Building Monica: Unsere Testsuite ist an das Pull-Limit von Docker Hub gestoßen"
slug: docker-hub-rate-limit
date: 2026-12-18
author: 'Alexis Saettler'
description: "Unsere CI schlug fehl, bevor ein einziger Test lief, wegen eines 429 von Docker Hub. Warum das auf geteilten Runnern passiert, und die kleine Änderung, mit der wir nicht mehr von anonymen Pulls abhängen."
---
Vor ein paar Tagen begannen unsere Test-Jobs auf eine Weise zu scheitern, die wir noch nie gesehen hatten. Kein Test war rot. Es war nicht einmal ein Test gelaufen. Der Job brach ab, während GitHub Actions noch die Maschine vorbereitete, bei Pull Requests ebenso wie auf `main`.

Dieser Artikel erklärt, was los war, wie wir es in [Pull Request #8305](https://github.com/monicahq/monica/pull/8305) behoben haben und was uns diese Lösung kostet. Er betrifft nur die Continuous Integration des Projekts: Weder die gehostete Version von Monica noch selbst gehostete Installationen waren betroffen.

## Was wir gesehen haben

Der Test-Workflow von Monica startet neben dem Job zwei Service-Container. [Meilisearch](https://www.meilisearch.com/) ist die Referenz-Suchmaschine: Die Tests, die Treffer, Tippfehlertoleranz und Ranking prüfen, laufen gegen eine echte. MariaDB läuft als Container, weil das Runner-Image MySQL mitbringt, aber nicht MariaDB. Beide Images kamen von Docker Hub.

Bevor ein Schritt läuft, lädt der Runner diese Images herunter. Bei [einem der fehlgeschlagenen Läufe](https://github.com/monicahq/monica/actions/runs/49894866667) sah das Log dieser Phase so aus (gekürzt):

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

Drei Versuche, drei Absagen, und dann scheiterte jeder weitere Schritt, weil der Job nichts hatte, womit er arbeiten konnte. Wir melden uns in diesem Workflow nie bei Docker Hub an, daher ist das „incorrect username or password“ irreführend. Die letzte Zeile sagt, was wirklich passierte: Der Endpunkt, der Tokens für anonyme Pulls ausgibt, antwortete mit `429 Too Many Requests`.

Die Lizenzprüfung in einem anderen Workflow scheiterte am selben Abend aus demselben Grund. Sie nutzt `fsfe/reuse-action`, das einen Container aus einem `Dockerfile` auf Basis von `fsfe/reuse:6` baut, ebenfalls auf Docker Hub, und der Build scheiterte beim Abrufen eines Tokens vom selben Endpunkt.

## Warum ein Projekt, das zwei Images lädt, gedrosselt wird

Docker Hub [begrenzt anonyme Pulls](https://docs.docker.com/docker-hub/usage/pulls/) auf 100 pro 6 Stunden, und der Zähler hängt an keinem Konto, da es keines gibt. Er hängt an der Adresse, von der die Anfrage kommt: eine IPv4-Adresse oder ein IPv6-/64-Subnetz.

Ein von GitHub gehosteter Runner ist eine frische virtuelle Maschine, aber er bekommt keine eigene Adresse. Viele Runner, die Jobs für viele voneinander unabhängige Projekte ausführen, gehen über gemeinsam genutzte Adressen ins Internet. Das Kontingent, das wir verbrauchten, war also nicht unseres: Es gehörte allen, deren Jobs zufällig zur selben Zeit über dieselbe Adresse hinausgingen. Unser Workflow lädt pro Job ein oder zwei Images, was sehr wenig ist, aber ein paar ausgelastete Nachbarn genügen, um den Zähler für alle hinter dieser Adresse aufzubrauchen. Die Dokumentation von Docker warnt genau davor für CI-Plattformen, die eine Adresse unter vielen Nutzern teilen können.

Es bedeutet auch, dass das Ergebnis davon abhängt, auf welcher Maschine und damit unter welcher Adresse ein Job landet, und das kann ein Projekt nicht wählen.

Wir hatten nie darüber nachdenken müssen, und wir wollten keine Lösung, die vom Wohlwollen von Docker Hub oder vom Verkehr anderer Projekte abhängt.

## Lösung 1: Die Service-Images über einen Mirror laden

Google betreibt unter `mirror.gcr.io` einen öffentlichen Cache von Docker Hub. [Laut Google](https://docs.cloud.google.com/artifact-registry/docs/pull-cached-dockerhub-images) werden häufig angefragte öffentliche Images zwischengespeichert, und das Laden eines gecachten Images zählt nicht auf die Rate Limits von Docker Hub. Meilisearch und MariaDB sind beliebt genug, um dort zu liegen.

Die Images und ihre Versionen bleiben exakt gleich. Nur die Registry davor ändert sich:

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

Zwei Details sind erwähnenswert.

Der `case()`-Ausdruck ist da, weil ein Service, dessen Image ein leerer String ist, gar nicht gestartet wird. Wenn ein Pull Request den Code nicht berührt, meldet das der `changes`-Job, und der Test-Job überspringt beide Container, statt sie umsonst zu laden. Das war schon vor dieser Änderung so und ersparte bereits bei jedem Pull Request ohne Codeänderung die Pulls.

Das andere Detail ist `library/`. Wenn du `mariadb:11.8` schreibst, erweitert Docker das stillschweigend zu `docker.io/library/mariadb:11.8`, weil offizielle Images im Namespace `library` liegen. Ein Mirror nimmt diese Erweiterung nicht für dich vor, also muss der vollständige Pfad ausgeschrieben werden. Images, die von einer Organisation veröffentlicht werden, wie `getmeili/meilisearch`, behalten ihren üblichen Pfad.

Wenn du dasselbe in deinem eigenen Workflow ausprobieren willst, ist die Regel kurz:

```yaml
# Docker Hub:              Über den Mirror:
# getmeili/meilisearch  →  mirror.gcr.io/getmeili/meilisearch
# mariadb               →  mirror.gcr.io/library/mariadb
# postgres              →  mirror.gcr.io/library/postgres
services:
  database:
    image: mirror.gcr.io/library/postgres:17
```

## Lösung 2: Keinen Container mehr bauen, um ein Python-Tool auszuführen

Die Lizenzprüfung hatte eine andere Ausprägung desselben Problems. `fsfe/reuse-action` ist eine Container-Action: Jeder Lauf baut ein Image aus einem `Dockerfile`, und dieses `Dockerfile` beginnt mit `FROM` auf ein Image von Docker Hub. Wir luden ein Image, nur um `reuse lint` auszuführen.

Aber `reuse` ist ein Python-Paket, veröffentlicht auf PyPI, und der Runner hat bereits `pipx`. Also flog die Action raus:

```diff
       - name: Checkout sources
         uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1

+      # Run from PyPI: fsfe/reuse-action builds on an image from Docker Hub,
+      # which limits anonymous pulls from the addresses the runners share.
       - name: Run reuse lint
-        uses: fsfe/reuse-action@676e2d560c9a403aa252096d99fcab3e1132b0f5 # v6.0.0
+        run: pipx run reuse==6.3.0 lint
```

`pipx run` installiert das Paket in einer temporären, isolierten Umgebung und führt es aus, sodass nichts in den Rest des Jobs durchsickert. Die Version ist festgepinnt, so wie die Action auf einen Commit gepinnt war, damit sich die Prüfung nicht ohne Pull Request unter uns ändern kann. Denselben Befehl kannst du auf deinem eigenen Rechner ausführen:

```bash
pipx run reuse==6.3.0 lint
```

## Was das kostet

Das ist nicht gratis, und der Pull Request sagt das auch.

`mirror.gcr.io` ist ein Cache eines Dritten, und wir nutzen ihn ohne Fallback. Google cached nur Images, die oft angefragt werden, und verspricht nicht, ein bestimmtes Image für immer zu behalten. Ist Docker selbst mit einem Mirror konfiguriert (`registry-mirrors` in `daemon.json`), fällt es auf Docker Hub zurück, wenn der Mirror ein Image nicht hat. Den Mirror direkt in der Image-Referenz zu nennen, wie wir es tun, bedeutet, dass es diesen Fallback nicht gibt: Liefert der Mirror einen Tag nicht aus, scheitert der Job.

In der Praxis heißt das: Wenn wir Meilisearch oder MariaDB auf eine gerade erschienene Version anheben, liefert der Mirror sie vielleicht noch nicht aus, und die Tests scheitern, bis er es tut. Wir wissen, wie dieser Fehler aussieht, und wir haben entschieden, ihn Fehlern vorzuziehen, gegen die wir nichts tun können.

Wir haben zwei Alternativen erwogen:

- **Bei Docker Hub anmelden.** Authentifizierte Pulls bekommen ein höheres Limit, aber das heißt ein Docker-Konto und ein Secret im Repository, und Secrets stehen Workflows, die von Forks ausgelöst werden, nicht zur Verfügung, und von dort kommen die meisten externen Beiträge.
- **Eigene Kopien der Images hosten.** Das würde die Abhängigkeit ganz beseitigen, ist aber eine Sache mehr, die man pflegen, aktuell halten und bezahlen muss, für zwei Test-Container.

## Wenn du CI auf geteilten Runnern betreibst

Das haben wir mitgenommen, und das willst du vielleicht in deinen eigenen Workflows prüfen:

1. Liste alles auf, was von Docker Hub lädt: `services:`, `container:`, `docker://`-Schritte und Container-Actions, deren `Dockerfile` du in deiner Workflow-Datei nicht siehst.
2. Denk daran, dass ein anonymer Pull pro Adresse gezählt wird und dass diese Adresse auf gehosteten Runnern mit anderen geteilt wird.
3. Schreib offizielle Images vollständig aus (`library/…`), wenn du über einen Mirror gehst.
4. Wenn es ein Tool als Paket gibt, führ das Paket aus statt eines darum gebauten Images.
5. Pinne überall Versionen, sei es ein Image-Tag, ein Commit oder eine Paketversion.

Die ganze Änderung sind eine Handvoll Zeilen in zwei Workflow-Dateien, und du kannst sie in [Pull Request #8305](https://github.com/monicahq/monica/pull/8305) nachlesen. Seit sie gemergt ist, scheitern unsere Tests aus den Gründen, aus denen Tests scheitern sollen.
