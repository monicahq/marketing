# Quickstart: validate

1. `npm run build` passes (no missing locale, no dead link, SEO checks).
2. Post first on each blog index:
   `for l in en fr de es pt nl zh ru; do echo "$l: $(grep -ao "href=\"/$l/blog/[^\"/]*/\"" build_production/$l/blog/index.html | head -1)"; done`
   Every line names `open-source-should-be-more-open`.
3. `build_production/<locale>/blog/open-source-should-be-more-open.md` exists for all eight locales, and each `blog/feed.xml` lists the post first.
4. `source/og/blog-open-source-should-be-more-open-<locale>.jpg` exist; look at them in English, French, German and Russian.
5. No `!`, `！`, dash or emoji in the eight files:
   `grep -nP '[!！—–]|[\x{1F300}-\x{1FAFF}]' source/_posts_*/2027-01-01-open-source-should-be-more-open.md` prints nothing.
6. Each file carries the seven external links and `/<locale>/`:
   `for f in source/_posts_*/2027-01-01-open-source-should-be-more-open.md; do echo "$f $(grep -o '](https://[^)]*)' $f | wc -l)"; done` prints 7 each.
7. `/en/changes/` shows the new entry; `npm run seo:report` runs clean.
8. Open `/de/blog/open-source-should-be-more-open/` at phone width in light and dark mode.
