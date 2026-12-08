# Quickstart: checking the guide

```sh
npm run og -- guide-how-to-keep-in-touch-with-friends   # draw the eight cards, then look at them
npm run build                                           # build, dead link check, SEO check
npm run serve                                           # http://localhost:8000/en/guides/how-to-keep-in-touch-with-friends/
```

| Check | Expected |
| --- | --- |
| `ls build_production/*/{guides,ratgeber,guias,gidsen,gaydy}/how-to-keep-in-touch-with-friends/index.html` | eight pages |
| Same paths with `.md` instead of `/index.html` | eight Markdown copies, no `<!--` in any |
| `grep -rlE 'VERIFY\|SCREENSHOT\|COMPONENT\|ILLUSTRATION' build_production` | nothing (SC-002) |
| `grep how-to-keep-in-touch build_production/sitemap.xml` | eight `<loc>`, each with eight hreflang links |
| `grep -i guide build_production/llms.txt` | a Guides section listing the English `.md` |
| Open Resources on any page | Guides heading and "Relationships & people" lead to the guide; the rest is text |
| Guide page, phone width, 200% zoom | contents list opens; the table scrolls sideways; nothing overflows |
| Keyboard only | contents, links, screenshots and the closing button reachable, focus visible |
| Light and dark mode, German and Chinese | readable, nothing clipped |
| Section 7 against the local instance | every step gives what its screenshot shows (SC-003) |
