---
title: 'Building Monica: our test suite ran into Docker Hub''s pull limit'
slug: docker-hub-rate-limit
date: 2026-12-18
author: 'Alexis Saettler'
description: 'Our CI started failing before a single test ran, on a 429 from Docker Hub. Why it happens on shared runners, and the small change we made to stop depending on anonymous pulls.'
---
A few days ago, our test jobs started failing in a way we had never seen before. No test was red. No test had even run. The job stopped while GitHub Actions was still preparing the machine, on pull requests and on `main` alike.

This post explains what was going on, how we fixed it in [pull request #8305](https://github.com/monicahq/monica/pull/8305), and what that fix costs us. It is about the project's continuous integration only: neither the hosted version of Monica nor self hosted installations were affected.

## What we saw

Monica's test workflow starts two service containers next to the job. [Meilisearch](https://www.meilisearch.com/) is the reference search engine: the tests that prove matching, typo tolerance and ranking run against a real one. MariaDB runs as a container because the runner image ships MySQL but not MariaDB. Both images came from Docker Hub.

Before running any step, the runner pulls those images. On [one of the failing runs](https://github.com/monicahq/monica/actions/runs/49894866667), the log of that phase looked like this (trimmed):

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

Three attempts, three refusals, and then every following step failed because the job had nothing to work with. We never log in to Docker Hub in this workflow, so the "incorrect username or password" is misleading. The last line says what was really happening: the endpoint that hands out tokens for anonymous pulls was answering `429 Too Many Requests`.

The licence check in another workflow failed the same evening for the same reason. It uses `fsfe/reuse-action`, which builds a container from a `Dockerfile` based on `fsfe/reuse:6`, also on Docker Hub, and the build failed while fetching a token from the same endpoint.

## Why a project that pulls two images gets rate limited

Docker Hub [limits anonymous pulls](https://docs.docker.com/docker-hub/usage/pulls/) to 100 per 6 hours, and the counter is not attached to an account, since there is none. It is attached to the address the request comes from: one IPv4 address, or one IPv6 /64 subnet.

A GitHub hosted runner is a fresh virtual machine, but it does not get an address of its own. Many runners, running jobs for many unrelated projects, reach the internet through addresses they share. The quota we were spending was therefore not ours: it belonged to everyone whose jobs happened to leave through the same address at the same time. Our workflow pulls one or two images per job, which is very little, but it only takes a few busy neighbours to exhaust the counter for everybody behind that address. Docker's own documentation warns about exactly this for CI platforms, which may share one address across many users.

It also means the outcome depends on which machine, and which address, a job lands on, which is not something a project can choose.

We had never needed to think about this before, and we did not want a fix that depends on Docker Hub's goodwill or on the traffic of other projects.

## Fix 1: pull the service images through a mirror

Google runs a public cache of Docker Hub at `mirror.gcr.io`. [According to Google](https://docs.cloud.google.com/artifact-registry/docs/pull-cached-dockerhub-images), it caches frequently requested public images, and pulling a cached image does not count against Docker Hub's rate limits. Meilisearch and MariaDB are popular enough to be there.

The images and their versions stay exactly the same. Only the registry in front of them changes:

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

Two details are worth pointing out.

The `case()` expression is there because a service whose image is an empty string is not started at all. When a pull request does not touch the code, the `changes` job says so, and the test job skips both containers instead of pulling them for nothing. That was already in place before this change, and it already avoided pulls on every pull request that touches no code.

The other detail is `library/`. When you write `mariadb:11.8`, Docker silently expands it to `docker.io/library/mariadb:11.8`, because official images live under the `library` namespace. A mirror does not do that expansion for you, so the full path has to be written out. Images published by an organisation, like `getmeili/meilisearch`, keep their usual path.

If you want to try the same thing in your own workflow, the rule is short:

```yaml
# Docker Hub:              Through the mirror:
# getmeili/meilisearch  →  mirror.gcr.io/getmeili/meilisearch
# mariadb               →  mirror.gcr.io/library/mariadb
# postgres              →  mirror.gcr.io/library/postgres
services:
  database:
    image: mirror.gcr.io/library/postgres:17
```

## Fix 2: stop building a container to run a Python tool

The licence check had a different shape of the same problem. `fsfe/reuse-action` is a container action: every run builds an image from a `Dockerfile`, and that `Dockerfile` starts `FROM` an image on Docker Hub. We were pulling an image just to run `reuse lint`.

But `reuse` is a Python package, published on PyPI, and the runner already has `pipx`. So the action went away:

```diff
       - name: Checkout sources
         uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1

+      # Run from PyPI: fsfe/reuse-action builds on an image from Docker Hub,
+      # which limits anonymous pulls from the addresses the runners share.
       - name: Run reuse lint
-        uses: fsfe/reuse-action@676e2d560c9a403aa252096d99fcab3e1132b0f5 # v6.0.0
+        run: pipx run reuse==6.3.0 lint
```

`pipx run` installs the package in a temporary, isolated environment and runs it, so nothing leaks into the rest of the job. The version is pinned, as the action was pinned to a commit, so the check cannot change under us without a pull request. You can run the same command on your own machine:

```bash
pipx run reuse==6.3.0 lint
```

## What this costs

This is not free, and the pull request says so.

`mirror.gcr.io` is a third party cache, and we use it without any fallback. Google only caches images that are requested often, and makes no promise to keep a given image forever. When Docker itself is configured with a mirror (`registry-mirrors` in `daemon.json`), it falls back to Docker Hub when the mirror does not have an image. Naming the mirror directly in the image reference, as we do, means there is no such fallback: if the mirror does not serve a tag, the job fails.

In practice, it means that when we upgrade Meilisearch or MariaDB to a version that was just released, the mirror might not serve it yet, and the tests will fail until it does. We know what that failure looks like, and we decided we prefer it to failures we cannot do anything about.

We considered two alternatives:

- **Logging in to Docker Hub.** Authenticated pulls get a higher limit, but that means a Docker account and a secret in the repository, and secrets are not available to workflows triggered from forks, which is where most outside contributions come from.
- **Hosting our own copies of the images.** That would remove the dependency entirely, but it is one more thing to maintain, keep up to date and pay for, for two test containers.

## If you run CI on shared runners

What we took away from this, and what you may want to check in your own workflows:

1. List everything that pulls from Docker Hub: `services:`, `container:`, `docker://` steps, and container actions, whose `Dockerfile` you do not see in your workflow file.
2. Remember that an anonymous pull is counted per address, and that on hosted runners that address is shared with other people.
3. Write official images in full (`library/…`) when you go through a mirror.
4. When a tool exists as a package, run the package rather than an image built around it.
5. Pin versions everywhere, whether that means an image tag, a commit or a package version.

The whole change is a handful of lines in two workflow files, and you can read it in [pull request #8305](https://github.com/monicahq/monica/pull/8305). Since it was merged, our tests fail for the reasons tests are supposed to fail.
