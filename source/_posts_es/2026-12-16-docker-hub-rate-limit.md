---
title: "Building Monica: nuestra suite de pruebas chocó con el límite de descargas de Docker Hub"
slug: docker-hub-rate-limit
date: 2026-12-16
author: 'Alexis Saettler'
description: "Nuestra CI empezó a fallar antes de que se ejecutara una sola prueba, con un 429 de Docker Hub. Por qué ocurre en runners compartidos y el pequeño cambio que hicimos para dejar de depender de las descargas anónimas."
---
Hace unos días, nuestros jobs de pruebas empezaron a fallar de una forma que nunca habíamos visto. Ninguna prueba estaba en rojo. Ni siquiera se había ejecutado ninguna. El job se detenía mientras GitHub Actions aún preparaba la máquina, tanto en pull requests como en `main`.

Este artículo explica qué estaba pasando, cómo lo arreglamos en la [pull request #8305](https://github.com/monicahq/monica/pull/8305) y qué nos cuesta ese arreglo. Trata solo de la integración continua del proyecto: ni la versión alojada de Monica ni las instalaciones autoalojadas se vieron afectadas.

## Lo que vimos

El workflow de pruebas de Monica arranca dos contenedores de servicio junto al job. [Meilisearch](https://www.meilisearch.com/) es el motor de búsqueda de referencia: las pruebas que comprueban la coincidencia, la tolerancia a errores tipográficos y el orden de los resultados se ejecutan contra uno real. MariaDB se ejecuta como contenedor porque la imagen del runner incluye MySQL pero no MariaDB. Las dos imágenes venían de Docker Hub.

Antes de ejecutar ningún paso, el runner descarga esas imágenes. En [una de las ejecuciones fallidas](https://github.com/monicahq/monica/actions/runs/49894866667), el registro de esa fase tenía este aspecto (abreviado):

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

Tres intentos, tres rechazos, y después fallaron todos los pasos siguientes porque el job no tenía con qué trabajar. En este workflow nunca iniciamos sesión en Docker Hub, así que el «incorrect username or password» es engañoso. La última línea dice lo que ocurría de verdad: el endpoint que entrega los tokens para las descargas anónimas respondía `429 Too Many Requests`.

La comprobación de licencias de otro workflow falló esa misma tarde por el mismo motivo. Usa `fsfe/reuse-action`, que construye un contenedor a partir de un `Dockerfile` basado en `fsfe/reuse:6`, también en Docker Hub, y la construcción falló al pedir un token al mismo endpoint.

## Por qué un proyecto que descarga dos imágenes es limitado

Docker Hub [limita las descargas anónimas](https://docs.docker.com/docker-hub/usage/pulls/) a 100 cada 6 horas, y el contador no está asociado a una cuenta, porque no hay ninguna. Está asociado a la dirección desde la que llega la petición: una dirección IPv4 o una subred IPv6 /64.

Un runner alojado por GitHub es una máquina virtual nueva, pero no tiene una dirección propia. Muchos runners, que ejecutan jobs de muchos proyectos sin relación entre sí, salen a internet por direcciones que comparten. La cuota que gastábamos no era, por tanto, nuestra: pertenecía a todos aquellos cuyos jobs salían por la misma dirección al mismo tiempo. Nuestro workflow descarga una o dos imágenes por job, que es muy poco, pero basta con unos pocos vecinos muy activos para agotar el contador de todos los que están detrás de esa dirección. La propia documentación de Docker advierte exactamente de esto para las plataformas de CI, que pueden compartir una dirección entre muchos usuarios.

También significa que el resultado depende de en qué máquina, y con qué dirección, cae un job, algo que un proyecto no puede elegir.

Nunca habíamos tenido que pensar en esto, y no queríamos un arreglo que dependiera de la buena voluntad de Docker Hub ni del tráfico de otros proyectos.

## Arreglo 1: descargar las imágenes de servicio a través de un mirror

Google mantiene una caché pública de Docker Hub en `mirror.gcr.io`. [Según Google](https://docs.cloud.google.com/artifact-registry/docs/pull-cached-dockerhub-images), guarda en caché las imágenes públicas que se piden con frecuencia, y descargar una imagen en caché no cuenta para los límites de Docker Hub. Meilisearch y MariaDB son lo bastante populares para estar ahí.

Las imágenes y sus versiones siguen siendo exactamente las mismas. Solo cambia el registry que tienen delante:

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

Hay dos detalles que conviene señalar.

La expresión `case()` está ahí porque un servicio cuya imagen es una cadena vacía no se arranca en absoluto. Cuando una pull request no toca el código, el job `changes` lo indica, y el job de pruebas se salta los dos contenedores en lugar de descargarlos para nada. Eso ya existía antes de este cambio, y ya evitaba descargas en cada pull request que no toca código.

El otro detalle es `library/`. Cuando escribes `mariadb:11.8`, Docker lo expande en silencio a `docker.io/library/mariadb:11.8`, porque las imágenes oficiales viven en el espacio de nombres `library`. Un mirror no hace esa expansión por ti, así que hay que escribir la ruta completa. Las imágenes publicadas por una organización, como `getmeili/meilisearch`, conservan su ruta habitual.

Si quieres probar lo mismo en tu propio workflow, la regla es corta:

```yaml
# Docker Hub:              A través del mirror:
# getmeili/meilisearch  →  mirror.gcr.io/getmeili/meilisearch
# mariadb               →  mirror.gcr.io/library/mariadb
# postgres              →  mirror.gcr.io/library/postgres
services:
  database:
    image: mirror.gcr.io/library/postgres:17
```

## Arreglo 2: dejar de construir un contenedor para ejecutar una herramienta de Python

La comprobación de licencias tenía otra versión del mismo problema. `fsfe/reuse-action` es una action de contenedor: cada ejecución construye una imagen a partir de un `Dockerfile`, y ese `Dockerfile` empieza con `FROM` una imagen de Docker Hub. Descargábamos una imagen solo para ejecutar `reuse lint`.

Pero `reuse` es un paquete de Python, publicado en PyPI, y el runner ya tiene `pipx`. Así que la action desapareció:

```diff
       - name: Checkout sources
         uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1

+      # Run from PyPI: fsfe/reuse-action builds on an image from Docker Hub,
+      # which limits anonymous pulls from the addresses the runners share.
       - name: Run reuse lint
-        uses: fsfe/reuse-action@676e2d560c9a403aa252096d99fcab3e1132b0f5 # v6.0.0
+        run: pipx run reuse==6.3.0 lint
```

`pipx run` instala el paquete en un entorno temporal y aislado y lo ejecuta, de modo que nada se filtra al resto del job. La versión está fijada, igual que la action estaba fijada a un commit, así que la comprobación no puede cambiar bajo nuestros pies sin una pull request. Puedes ejecutar el mismo comando en tu propia máquina:

```bash
pipx run reuse==6.3.0 lint
```

## Lo que cuesta

No es gratis, y la pull request lo dice.

`mirror.gcr.io` es una caché de un tercero, y la usamos sin ningún plan alternativo. Google solo guarda en caché las imágenes que se piden a menudo, y no promete conservar una imagen concreta para siempre. Cuando el propio Docker está configurado con un mirror (`registry-mirrors` en `daemon.json`), recurre a Docker Hub si el mirror no tiene una imagen. Nombrar el mirror directamente en la referencia de la imagen, como hacemos nosotros, significa que no existe ese recurso: si el mirror no sirve un tag, el job falla.

En la práctica, significa que cuando actualicemos Meilisearch o MariaDB a una versión recién publicada, puede que el mirror aún no la sirva, y las pruebas fallarán hasta que lo haga. Sabemos qué aspecto tiene ese fallo, y decidimos preferirlo a fallos sobre los que no podemos hacer nada.

Consideramos dos alternativas:

- **Iniciar sesión en Docker Hub.** Las descargas autenticadas tienen un límite más alto, pero eso supone una cuenta de Docker y un secreto en el repositorio, y los secretos no están disponibles para los workflows lanzados desde forks, que es de donde vienen la mayoría de las contribuciones externas.
- **Alojar nuestras propias copias de las imágenes.** Eliminaría la dependencia por completo, pero es una cosa más que mantener, actualizar y pagar, para dos contenedores de pruebas.

## Si ejecutas CI en runners compartidos

Lo que sacamos en claro, y lo que quizá quieras revisar en tus propios workflows:

1. Haz una lista de todo lo que descarga de Docker Hub: `services:`, `container:`, los pasos `docker://` y las actions de contenedor, cuyo `Dockerfile` no ves en tu archivo de workflow.
2. Recuerda que una descarga anónima se cuenta por dirección, y que en los runners alojados esa dirección se comparte con otras personas.
3. Escribe las imágenes oficiales completas (`library/…`) cuando pases por un mirror.
4. Cuando una herramienta existe como paquete, ejecuta el paquete en lugar de una imagen construida a su alrededor.
5. Fija las versiones en todas partes, ya sea un tag de imagen, un commit o la versión de un paquete.

Todo el cambio son un puñado de líneas en dos archivos de workflow, y puedes leerlo en la [pull request #8305](https://github.com/monicahq/monica/pull/8305). Desde que se fusionó, nuestras pruebas fallan por las razones por las que se supone que fallan las pruebas.
