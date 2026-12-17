# Research: Docker Hub rate limit post

## R1. Which highlighter

- **Decision**: `scrivo/highlight.php` (port of highlight.js, ~185 languages, MIT), called in explicit mode with the fence's language.
- **Rationale**: it writes class names (`hljs-keyword`, `hljs-string`, `hljs-addition`), so the colours live in `prose.css` as `var()` on design tokens and follow dark mode and the theme button like every other utility. It knows every fenced language the content uses (`bash`, `json`, `markdown`, `php`, `yaml`, `diff`).
- **Alternatives**: `phiki/phiki` writes inline hex colours from VS Code themes, so colours would not come from tokens (principle VI). `tempest/highlight` has class output but fewer languages, and `diff` support is unconfirmed. A JavaScript highlighter adds a script to the page (principle X).

## R2. Where it runs

- **Decision**: a `$highlightCode` closure in `config.php`, beside `$imageAttributes`, applied in `$postSettings['bodyHtml']`. It finds `<pre><code class="language-x">…</code></pre>`, decodes the entities the Markdown parser wrote, highlights, and writes the result back with `hljs` added to the class.
- **Rationale**: it works on the HTML whatever the Markdown parser is, the post page, the index and the feed all read `bodyHtml()`, and the Markdown copy (built from the source) stays untouched.
- **Fallbacks**: a fence with no language, or one the library does not know (`text`, `csv`), is left exactly as it was: the library throws `DomainException`, which is caught.
- **Scope**: posts only, as the spec says. The handbook and the guides keep plain blocks, so they need nothing else.

## R3. Colours

| Token class | Colour |
| --- | --- |
| comment | `--muted` |
| keyword, built in, literal | identity colour (one) |
| string | `--success` |
| number | identity colour (another) |
| key (`hljs-attr`), name, title | identity colour (a third) |
| addition line | `--success` text on `--success-tint` |
| deletion line | `--danger` text on `--danger-tint` |
| everything else | the block's own text colour |

Each pair is checked for 4.5:1 against the block's background (`--sunken` side of `surface-subtle`) in light and dark mode before it is kept; a colour that fails falls back to `--ink-soft`. Diff lines keep their `-` and `+`, so colour is never the only signal.

## R4. Facts the post needs checked

| Fact | Source |
| --- | --- |
| The failure, the cause, the three changes, the trade off | PR #8305 (body, commit message, diff) |
| An excerpt of a failing job's log | `gh run list`/`gh run view --log-failed` on monicahq/monica, quoted as is, or left out |
| Docker Hub's anonymous pull limit and that it counts per address | docs.docker.com, "Docker Hub usage and limits", read at writing time |
| Whether GitHub hosted runners were exempt before | Docker or GitHub documentation; left out if no source |
| What `mirror.gcr.io` serves (Docker Hub cache, popular images) | Google Cloud documentation, "Pull cached Docker Hub images" |

## R5. Date and order

Two posts are already dated 2026-12-17, and the collection sorts by `-date` then `-filename`, so a third post that day lists after `smart-lists`. **Decision**: date the post 2026-12-18, its publication day, file `2026-12-18-docker-hub-rate-limit.md`. The spec's FR-001 date follows.

## R4 findings (2026-12-17)

| Fact | Finding |
| --- | --- |
| Log | Run 49894866667 (main, 2026-12-16 20:16 UTC), https://github.com/monicahq/monica/actions/runs/49894866667: `docker pull getmeili/meilisearch:v1.60` retried, failing first on `authentication required - incorrect username or password`, then `failed to fetch oauth token: unexpected status from POST request to https://auth.docker.io/token: 429 Too Many Requests`. REUSE job (run 49894866766) failed building `fsfe/reuse:6` on a `401 Unauthorized` from the same token endpoint. |
| Anonymous limit | 100 pulls per 6 hours per IPv4 address or IPv6 /64 (docs.docker.com/docker-hub/usage/pulls/). The pull limit answers with a long message; a bare `429 Too Many Requests` is what the docs give for the abuse limit (docs.docker.com/docker-hub/usage/). CI platforms may share one address across users (same page). |
| mirror.gcr.io | "Artifact Registry caches frequently-accessed public Docker Hub images on mirror.gcr.io"; cached pulls "do not count against Docker Hub rate limits"; no guarantee an image stays cached (docs.cloud.google.com/artifact-registry/docs/pull-cached-dockerhub-images). Fallback to Docker Hub exists only as a daemon `registry-mirrors` setting, not when the image is named `mirror.gcr.io/...`. |
| Runner exemption | No source found: left out. |
