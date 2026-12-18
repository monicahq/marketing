---
title: 'Building Monica：我们的测试套件撞上了 Docker Hub 的拉取限制'
slug: docker-hub-rate-limit
date: 2026-12-16
author: 'Alexis Saettler'
description: 'CI 在一个测试都没跑之前就开始失败，原因是 Docker Hub 返回的 429。为什么共享 runner 上会出现这种情况，以及我们做的一处小改动，让我们不再依赖匿名拉取。'
---
几天前，我们的测试任务开始以一种从未见过的方式失败。没有任何测试变红，甚至没有任何测试运行过。任务在 GitHub Actions 还在准备机器的时候就停了，pull request 和 `main` 分支上都是如此。

这篇文章会讲清楚到底发生了什么，我们如何在 [pull request #8305](https://github.com/monicahq/monica/pull/8305) 中修复它，以及这个修复要我们付出什么代价。它只涉及项目的持续集成：Monica 的托管版本和自托管安装都没有受到影响。

## 我们看到了什么

Monica 的测试工作流会在任务旁边启动两个服务容器。[Meilisearch](https://www.meilisearch.com/) 是我们的参考搜索引擎：验证匹配、拼写容错和排序的测试，都是针对真实的 Meilisearch 运行的。MariaDB 以容器的方式运行，因为 runner 镜像自带 MySQL，但没有 MariaDB。这两个镜像都来自 Docker Hub。

在运行任何步骤之前，runner 会先拉取这些镜像。在[一次失败的运行](https://github.com/monicahq/monica/actions/runs/49894866667)中，这一阶段的日志是这样的（有删节）：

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

三次尝试，三次拒绝，之后每一个步骤都失败了，因为任务手上什么都没有。我们在这个工作流里从不登录 Docker Hub，所以 "incorrect username or password" 具有误导性。最后一行才说出了真相：为匿名拉取发放令牌的端点，一直在返回 `429 Too Many Requests`。

另一个工作流中的许可证检查在同一天晚上也因为同样的原因失败了。它使用 `fsfe/reuse-action`，这个 action 会根据一个基于 `fsfe/reuse:6` 的 `Dockerfile` 构建容器，而 `fsfe/reuse:6` 同样在 Docker Hub 上，构建在向同一个端点获取令牌时失败了。

## 为什么只拉取两个镜像的项目也会被限流

Docker Hub [限制匿名拉取](https://docs.docker.com/docker-hub/usage/pulls/)为每 6 小时 100 次，而且计数器并不绑定账号，因为根本没有账号。它绑定的是请求来源的地址：一个 IPv4 地址，或者一个 IPv6 /64 子网。

GitHub 托管的 runner 是一台全新的虚拟机，但它并没有自己独占的地址。许多 runner 为许多互不相关的项目运行任务，它们通过共享的地址访问互联网。所以，我们消耗的配额并不属于我们：它属于所有碰巧在同一时间从同一个地址出去的任务。我们的工作流每个任务只拉取一两个镜像，非常少，但只要有几个忙碌的邻居，就足以让这个地址背后所有人的计数器耗尽。Docker 自己的文档就针对 CI 平台提出过这样的警告：它们可能让许多用户共用一个地址。

这也意味着结果取决于任务落在哪台机器、哪个地址上，而这是项目无法选择的。

我们以前从未需要考虑过这个问题，也不想要一个依赖 Docker Hub 好意、或者依赖其他项目流量的修复方案。

## 修复一：通过镜像拉取服务镜像

Google 在 `mirror.gcr.io` 运行着一个 Docker Hub 的公共缓存。[根据 Google 的说明](https://docs.cloud.google.com/artifact-registry/docs/pull-cached-dockerhub-images)，它会缓存被频繁请求的公共镜像，而且拉取已缓存的镜像不计入 Docker Hub 的速率限制。Meilisearch 和 MariaDB 足够热门，所以都在里面。

镜像和版本完全不变，变的只是它们前面的仓库地址：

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

有两个细节值得一提。

之所以要用 `case()` 表达式，是因为镜像为空字符串的服务根本不会启动。当一个 pull request 没有改动代码时，`changes` 任务会这样告知，测试任务就会跳过这两个容器，而不是白白拉取它们。这在这次改动之前就已经存在了，对每一个不涉及代码的 pull request，它早就避免了拉取。

另一个细节是 `library/`。当你写 `mariadb:11.8` 时，Docker 会悄悄把它展开成 `docker.io/library/mariadb:11.8`，因为官方镜像都放在 `library` 命名空间下。镜像站不会替你做这个展开，所以必须把完整路径写出来。由组织发布的镜像，比如 `getmeili/meilisearch`，则保持原来的路径。

如果你想在自己的工作流里试试同样的做法，规则很简单：

```yaml
# Docker Hub：             通过镜像：
# getmeili/meilisearch  →  mirror.gcr.io/getmeili/meilisearch
# mariadb               →  mirror.gcr.io/library/mariadb
# postgres              →  mirror.gcr.io/library/postgres
services:
  database:
    image: mirror.gcr.io/library/postgres:17
```

## 修复二：不再为了运行一个 Python 工具而构建容器

许可证检查遇到的是同一个问题的另一种形态。`fsfe/reuse-action` 是一个容器 action：每次运行都会根据一个 `Dockerfile` 构建镜像，而这个 `Dockerfile` 以 `FROM` 开头，引用的是 Docker Hub 上的镜像。我们仅仅为了运行 `reuse lint`，就要去拉取一个镜像。

但 `reuse` 是一个发布在 PyPI 上的 Python 包，而 runner 上本来就有 `pipx`。于是我们去掉了这个 action：

```diff
       - name: Checkout sources
         uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1

+      # Run from PyPI: fsfe/reuse-action builds on an image from Docker Hub,
+      # which limits anonymous pulls from the addresses the runners share.
       - name: Run reuse lint
-        uses: fsfe/reuse-action@676e2d560c9a403aa252096d99fcab3e1132b0f5 # v6.0.0
+        run: pipx run reuse==6.3.0 lint
```

`pipx run` 会在一个临时、隔离的环境里安装这个包并运行它，所以不会污染任务的其他部分。版本是固定的，就像原来的 action 固定在某个提交上一样，因此这项检查不会在没有 pull request 的情况下悄悄变化。你也可以在自己的机器上运行同样的命令：

```bash
pipx run reuse==6.3.0 lint
```

## 这要付出什么代价

这并不是免费的，pull request 里也如实写了。

`mirror.gcr.io` 是第三方缓存，而我们在使用它时没有任何回退方案。Google 只会缓存被频繁请求的镜像，也不承诺永远保留某个镜像。当 Docker 本身配置了镜像站（`daemon.json` 中的 `registry-mirrors`）时，如果镜像站没有某个镜像，它会回退到 Docker Hub。而像我们这样在镜像引用里直接写出镜像站，就没有这种回退：如果镜像站没有提供某个标签，任务就会失败。

实际上，这意味着当我们把 Meilisearch 或 MariaDB 升级到刚刚发布的版本时，镜像站可能还没有它，测试就会失败，直到它有了为止。我们知道这种失败是什么样子，也决定宁可要它，也不要那些我们无能为力的失败。

我们考虑过两个替代方案：

- **登录 Docker Hub。** 经过认证的拉取有更高的限额，但这需要一个 Docker 账号，以及仓库里的一个 secret，而从 fork 触发的工作流拿不到 secret，大部分外部贡献恰恰来自 fork。
- **自己托管这些镜像的副本。** 这样可以彻底消除这项依赖，但这又多了一样要维护、要更新、要付费的东西，而它只是为了两个测试容器。

## 如果你在共享 runner 上运行 CI

这是我们的收获，你也许想在自己的工作流里检查一下：

1. 列出所有从 Docker Hub 拉取的地方：`services:`、`container:`、`docker://` 步骤，以及容器 action，它们的 `Dockerfile` 在你的工作流文件里是看不到的。
2. 记住匿名拉取是按地址计数的，而在托管 runner 上，这个地址是和其他人共用的。
3. 通过镜像站拉取时，要把官方镜像写完整（`library/…`）。
4. 当一个工具有对应的软件包时，运行这个包，而不是围绕它构建的镜像。
5. 所有地方都固定版本，无论是镜像标签、提交，还是软件包版本。

整个改动只是两个工作流文件里的寥寥几行，你可以在 [pull request #8305](https://github.com/monicahq/monica/pull/8305) 中看到全部内容。自从它合并以后，我们的测试只会因为测试本该失败的原因而失败。
