# Quickstart: validate

1. `npm run build` passes (no missing locale, no dead link, SEO checks).
2. Post first on each blog index:
   `for l in en fr de es pt nl zh ru; do echo "$l: $(grep -ao "href=\"/$l/blog/[^\"/]*/\"" build_production/$l/blog/index.html | head -1)"; done`
   Every line names `happy-new-year`.
3. `build_production/<locale>/blog/happy-new-year.md` exists for all eight locales, and each `blog/feed.xml` lists the post first.
4. `source/og/blog-happy-new-year-<locale>.jpg` exist; look at them in English, French, German and Chinese.
5. No `!`, `！`, dash or emoji in the eight files:
   `grep -nP '[!！—–]|[\x{1F300}-\x{1FAFF}]' source/_posts_*/2026-12-30-happy-new-year.md` prints nothing.
6. `/en/changes/` shows the new entry; `npm run seo:report` runs clean.
7. Open `/de/blog/happy-new-year/` at phone width in light and dark mode.
