# Quickstart: checking the second guide

```sh
npm run og -- guide-how-to-remember-birthdays-and-anniversaries   # eight cards, then look at them
npm run build
npm run serve   # http://localhost:8000/en/guides/how-to-remember-birthdays-and-anniversaries/
```

| Check | Expected |
| --- | --- |
| `ls build_production/*/{guides,ratgeber,guias,gidsen,gaydy}/how-to-remember-birthdays-and-anniversaries/index.html` | eight pages, and eight `.md` copies with no `<!--` |
| `grep -rlE 'VERIFY\|SCREENSHOT\|COMPONENT\|ILLUSTRATION\|INTERNAL LINK\|PRODUCT' build_production --include='*.html' --include='*.md' --include='*.txt'` | nothing from this guide (SC-002) |
| `grep -c how-to-remember build_production/sitemap.xml` | eight `<loc>`, each with hreflang links |
| `grep how-to-remember build_production/llms.txt` | listed under Guides |
| Section 3 and the related guides, each locale | personal CRM page and first guide in that language |
| Resources menu | same guide leads on every build (FR-011) |
| Phone width, 200% zoom, German and Chinese | four tables scroll sideways, nothing clipped |
| Section 7 against the local instance | every step gives what its screenshot shows (SC-003) |
