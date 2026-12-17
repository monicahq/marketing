# Quickstart: validating the archive list

Prerequisites: dependencies installed (`npm ci`, `composer install`).

```sh
npm run build          # fails on a dead link, a missing key or a bad SEO sheet
```

Then check `build_production/`:

| Check | Command | Expected |
| --- | --- | --- |
| Row count | `grep -o 'data-archive-row' build_production/en/blog/index.html \| wc -l` | the number of files in `source/_posts_en/` |
| Same in every locale | repeat for `fr`, `de`, `es`, `pt`, `nl`, `zh`, `ru` | each matches its `_posts_<locale>/` |
| No pagination | `ls build_production/en/blog/page 2>&1` | no such directory |
| Redirect | `grep 'blog/page' build_production/_redirects` | eight lines, one per locale |
| Sitemap | `grep -c 'blog/page' build_production/sitemap.xml` | `0` |
| Older year | open `/en/blog/`, read the "Older posts" rows | each date carries its year |
| Headings | open `/en/blog/` | month headings newest first, none for an empty month |

By eye, in `npm run serve`: a phone width (long title wraps, reading time stays visible), dark mode, keyboard Tab through the rows, and the German, Russian and Chinese pages.

The row marker `data-archive-row` is an attribute on each row's `<li>`, used by the build check as well.
