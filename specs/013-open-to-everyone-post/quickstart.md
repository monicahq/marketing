# Quickstart: validate

1. `npm run build` passes (no missing locale, no dead link).
2. Post first on each blog index:
   `for l in en fr de es pt nl zh ru; do echo "$l: $(grep -ao "href=\"/$l/blog/[^\"/]*/\"" build_production/$l/blog/index.html | grep -v /page/ | head -1)"; done`
   Every line names `open-to-everyone`.
3. `build_production/<locale>/blog/open-to-everyone.md` exists for all eight locales, and each feed lists it first.
4. `source/og/blog-open-to-everyone-<locale>.jpg` exist and read well.
5. `/en/changes/` shows the new entry.
6. `npm run seo:report` runs clean.
