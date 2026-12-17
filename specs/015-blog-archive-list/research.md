# Research: Blog archive list

No unknown remained in the technical context. Three choices were weighed.

| Choice | Decision | Rejected |
| --- | --- | --- |
| Drop the paginator | Remove `pagination` front matter, read the collection directly | Keep the paginator with `perPage` set to 1000 (still builds `page/` machinery and a pager nobody sees) |
| Month names | Arrays in `lang/` | PHP `intl` (not guaranteed on the build machine or CI), `strftime` (removed in PHP 8.1) |
| Old numbered URLs | Wildcard 301 to the index | Keep them live with `noindex` (still thin pages in the build, still to be maintained), 410 (loses the links' value) |

**SEO reading**: a crawler reaches every post in two hops (home, blog index) instead of up to five, and the index stops repeating each post's opening paragraph on several URLs. The posts' own pages, canonicals and hreflang do not change.

**Date at build**: Jigsaw runs PHP at build only, so `date()` in the helper is the deploy date. The sitemap's `lastmod` for the index is the newest post's date, never the build date, as `.claude/CLAUDE.md` requires.
