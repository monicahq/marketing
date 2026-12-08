# Quickstart: validating the Keep in touch post

1. `npm run build` exits 0 (no missing front matter, no dead link, cards present for all eight locales).
2. `npm run serve`, then open `http://localhost:8000/en/blog/keep-in-touch/` in the built-in browser
   (never Claude in Chrome). Expect: the "New feature" badge, the main screenshot, numbered steps with
   screenshots, the links block (documentation, pull request 8162, report a problem).
3. Click a screenshot: it opens full screen; the arrows move between screenshots; Escape closes it.
4. Check `/en/blog/`: the post is first, with its badge. Repeat at phone width and in dark mode.
5. Open `/de/blog/keep-in-touch/` and `/zh/blog/keep-in-touch/`: bold labels match R2, nothing overflows.
6. Look at `source/og/blog-keep-in-touch-*.jpg`, all eight.
7. `grep -nE '—|–| - |!' source/_posts_*/2026-12-08-keep-in-touch.md` returns nothing in prose.
8. `/changes` lists the new entry.
