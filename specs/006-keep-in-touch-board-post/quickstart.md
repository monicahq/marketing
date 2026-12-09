# Quickstart: validating the Keep in touch board post

1. `npm run build` exits 0 (front matter complete, `related` slugs resolve, no dead link, cards present for all eight locales).
2. `npm run serve`, then open `http://localhost:8000/en/blog/keep-in-touch-board/` in the built-in browser
   (never Claude in Chrome). Expect: the "New feature" badge, the main screenshot of the board, numbered steps
   with screenshots, the links block (documentation, pull request 8171, report a problem), and
   `keep-in-touch` under Similar features.
3. Click the link in the opening: it lands on `/en/blog/keep-in-touch/`, which lists the board post under Similar features.
4. Repeat 3 on `/fr/` and `/zh/`: both links stay in the same locale.
5. Click a screenshot: it opens full screen; the arrows move between screenshots; Escape closes it.
6. `/en/blog/`: the post is first, with its badge. Repeat at phone width and in dark mode.
7. `/de/blog/keep-in-touch-board/`: bold labels match research R2, nothing overflows.
8. Look at `source/og/blog-keep-in-touch-board-*.jpg`, all eight.
9. `grep -nE '—|–| - |!' source/_posts_*/2026-12-09-keep-in-touch-board.md` returns nothing in prose.
10. `git diff main -- source/_posts_*/2026-12-08-keep-in-touch.md` shows only the `related` line in each file.
11. `/changes` lists the new entry.
