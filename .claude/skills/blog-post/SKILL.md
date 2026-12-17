---
name: blog-post
description: Use whenever a blog post is added to the marketing site (news, an announcement, a feature post), and whenever a post's title or date changes or a post is removed. Covers the file in every locale, the social cards, the change log and the checks. Trigger on new blog post, publish a post, write a post, latest posts.
---

# Blog post

A post about a shipped feature also follows `feature-post`.

1. **Branch** `YYYY-MM-DD-<name>` off an up to date `main`.
2. **One file per locale**, same name, in every `source/_posts_<locale>/`. Front matter `title`, `slug`, `date` (the real publication date: it orders the post everywhere), `author`, `description`. Slug, date and author identical everywhere; the rest translated (`translate` skill). A locale missing the post fails the dead link check. Nothing to register: index, feeds, sitemap and `/llms.txt` read the collections.
3. **Cards**: `npm run og -- blog-<slug>`, look at the eight JPEGs, commit them. A title too long for the card: `card: {title: …}` in that locale's front matter.
4. **Change log** (`site-changes`), `'pages' => ['blog']`.
5. **Check**: `npm run build` passes, then the post is first on every index:

   ```bash
   for l in en fr de es pt nl zh ru; do
     echo "$l: $(grep -ao "href=\"/$l/blog/[^\"/]*/\"" build_production/$l/blog/index.html | head -1)"
   done
   ```

   Otherwise check its `date` in that locale. Look at it in another language, dark mode and a phone width.
6. **Commit**, for example `feat(blog): publish the post about keep in touch`.
