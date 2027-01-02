# Research: Press and mentions

## One page for the whole catalogue

**Decision**: one static page per language, no pagination, filters hiding rows in place. It is what the blog index does since December (#87).

Weight of the list, from the mockup's row and the census's own titles and addresses. Rows beyond 411 are generated, so the last two lines are rougher.

| Mentions | Compressed | HTML |
| --- | --- | --- |
| 390 | about 30 kB | 0.5 MB |
| 1,000 | about 100 kB | 1.4 MB |
| 3,000 | about 340 kB | 4.4 MB |

The footer's picture alone weighs 164 kB. The cost that grows is the size of the document on a phone, not the transfer, hence the limit near 1,000.

Measured on the built page with 1,000 generated mentions: 1.8 MB, 156 kB compressed. With the processor slowed four times, a search redraws in 60 to 160 ms, against up to 770 ms before the rows carried `content-visibility: auto`.

**Rejected**: numbered pages with a JSON search index (prototyped and workable: 3,000 entries did not slow the build, but page numbers reach canonical, hreflang, sitemap and eight languages for a size the catalogue does not have), one page per category (80 pages with a card each), a search library (a dependency, for a substring match).

If the list has to be cut one day, a Jigsaw collection whose `items` come from the class feeds the native paginator. The data files do not change.

## Census to categories

| Census section (entries) | Category |
| --- | --- |
| Retours d'expérience (15) | `personal-stories` |
| Presse consacrée à Monica (13), presse généraliste (15) | `press` |
| Vidéos (14) | `videos` |
| Conférences, balados et prix (8) | `podcasts-talks`, prizes in `press` |
| Docker et NAS (25), serveurs Linux (20) | `tutorials` |
| Plateformes et recettes (30) | `tutorials`, or `directories` for a bare listing |
| API et connecteurs (13), études du code (9), projets communautaires (22) | `open-source` |
| Avis commerciaux (24), comparatifs (53) | `reviews` |
| Hacker News (12), témoignages (22), entraide (27) | `community` |
| Sélections de logiciels (19), annuaires (35) | `directories` |
| Archives et bulletins (14) | `archives`, one mention per series |
| Autres éditions et reprises (21) | secondary link of the original |

This is the starting point: each entry is placed by what it contains once read.

## Reading the census

- 366 entries had readable text, 15 are videos not watched, 30 rest on an indexed extract. The last two groups start as `partial` at most.
- Titles are often translated into French, so every title is read again at its address.
- Countries come with evidence links, many of them personal profiles. The repository is public, so only evidence published by the source itself (about page, legal notice) is kept; without it the country is empty. The census file itself stays out of the repository.
- A site that refuses automated reading is not worked around: its entry stays a draft until a person opens it.
