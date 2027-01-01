# Quickstart: validating press and mentions

```sh
npm test && npm run typecheck      # tests/press/query.test.ts, other suites unchanged
npm run build                      # catalogue, dead links, SEO, eight languages
npm run test:e2e                   # tests/e2e/press.spec.ts in three browsers
npm run serve                      # http://localhost:8000/en/press/
```

| # | Do | Expect |
| :--- | :--- | :--- |
| 1 | Count public mentions, sources, languages and countries with `jq` | the page's four figures, in every language |
| 2 | JavaScript off | every public id is on the page once, no filter shown |
| 3 | Search "synology", add a language and a year, open the address in a new window | same results, count and controls |
| 4 | Follow the two links of the introduction, by keyboard | focus lands on the catalogue, then on the press kit |
| 5 | Search "ECHANGE" for a title holding "échange" | found |
| 6 | `?country=zz&language=es` | `zz` ignored, Spanish results shown |
| 7 | Filters with no result, then clear | empty state, then the whole list back |
| 8 | Search a tag that no row shows | found |
| 9 | Back and forward after filtering and opening another page | the selection is restored |
| 10 | French page, German article, no French description | title marked German, description in English marked English |
| 11 | One entry each: normal, `sponsored`, source `uncertain` | no `rel`, `sponsored`, `nofollow`; `ugc` nowhere |
| 12 | Title holding `<script>` | shown as text, in the page and in results |
| 13 | Homepage list emptied | no section, no error |
| 14 | Homepage network log | no request for the catalogue or a publisher's site |
| 15 | Lines of `import.csv` | 411, each with an outcome, each exclusion with a reason |

**Each rule of [data-model.md](data-model.md) fails the build.** On a scratch copy, break one rule at a time (duplicate id, same address with `?utm_source=x`, unknown source, country `ZZZ`, year against date, published but unverified, selected draft, misspelt field, country without a flag) and check that the message names the entry. Two entries with one title and one source only warn.

**With 1,000 generated entries**, not committed: compressed size of the page, and time from the last key press to results with the processor slowed four times (SC-004).

**By hand**: light and dark, 390, 768 and 1440 px, keyboard only, screen reader announcement of the count, zoom 200%, reduced motion, German and Chinese.
