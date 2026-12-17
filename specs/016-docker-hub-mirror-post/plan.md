# Implementation Plan: Blog post, our CI hit Docker Hub's pull limit

**Branch**: `2026-12-17-docker-hub-mirror-post` | **Date**: 2026-12-17 | **Spec**: [spec.md](spec.md)

## Summary

A technical post by Alexis Saettler telling the story of monicahq/monica#8305 in eight languages, with the workflow changes as code. To make that code read well, posts gain build time syntax highlighting through `scrivo/highlight.php`, coloured from design tokens. Choices and sources are in [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5 (Jigsaw 1.8), Blade, Tailwind 4 tokens, Markdown posts.
**Primary Dependencies**: new `scrivo/highlight.php` (Composer), approved by the owner on 2026-12-17.
**Testing**: `npm run build` (dead link and SEO checks), the blog-post skill's index order check, a contrast check of the code colours.
**Target Platform**: static files on Cloudflare Pages.
**Constraints**: eight locales together, no script added, colours only from tokens, AA in light and dark mode, blocks scroll inside themselves on a phone.
**Scale/Scope**: one post (8 files), 8 social cards, one helper, one stylesheet section. 16 posts per locale already hold code blocks and gain highlighting too.

## Constitution Check

| Principle | Verdict |
| --- | --- |
| I Static by default | Pass. Highlighting happens during the build. |
| II Simplicity | Pass. One closure beside `$imageAttributes`; one dependency, approved. |
| III Jigsaw conventions | Pass. Collection helper `bodyHtml()`, no new mechanism. |
| IV Every language together | Pass. Eight post files in one change; code identical across them. |
| V Accessible | Pass if R3's contrast check passes; diff markers keep meaning without colour. |
| VI Design system | Pass. Every colour is a token through `var()`; no new class in markup, styling by element is already the rule in `prose.css`. |
| VII Real product | Pass. Every claim comes from the PR or a cited documentation page. |
| VIII URLs checked | Pass. External links (PR, docs) are counted, not fetched; the post gets its card. |
| IX Changes logged | Pass. One `changes.php` entry covers the post and the highlighting. |
| X Fast | Pass. No script, a few hundred bytes of CSS. |
| XI Short record | Pass. No data model or contracts: nothing beyond what the spec names. |

Post design re-check: unchanged.

## Post outline

| Section | Content |
| --- | --- |
| Lede | Tests failing before running, in a project that never had the problem. |
| What we saw | The `429 Too Many Requests` on the Meilisearch service container; a log excerpt if one can be quoted. |
| Why | Anonymous pulls limited per address, hosted runners share addresses, so one busy neighbour spends the quota. |
| The fix, 1 | Service images through `mirror.gcr.io` (`diff` block, Meilisearch then MariaDB, noting the `library/` prefix for official images). |
| The fix, 2 | `reuse` from PyPI with `pipx run reuse==6.3.0 lint` instead of a Docker based action (`diff` block). |
| What it costs | Third party cache, no fallback; a tag the mirror lacks fails the job. Alternatives we did not take, one line each (authenticated pulls, own registry). |
| Takeaway | A short checklist for readers' own workflows, and the link to #8305. |

Code comments added to blocks are translated; code, image names, tags and commands are not.

## Files

```text
composer.json, composer.lock                 + scrivo/highlight.php
config.php                                   $highlightCode closure, applied in $postSettings bodyHtml
source/_assets/css/prose.css                 .mn-prose .hljs-* colours, diff lines; comment that ruled highlighting out rewritten
source/_posts_<locale>/2026-12-18-docker-hub-rate-limit.md (x8)
source/og/blog-docker-hub-rate-limit-<locale>.jpg (x8)
changes.php                                  one entry
.claude/CLAUDE.md                            one line under "The blog" on highlighting
```

## Project Structure

Documentation: `specs/016-docker-hub-mirror-post/` holds spec, plan, research, quickstart, tasks. Source layout unchanged.

## Complexity Tracking

None.
