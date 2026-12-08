---
name: blog-post
description: >
  Use whenever a blog post is added to the marketing site, of any kind (news,
  an announcement, a feature post), and whenever a post's title or date
  changes or a post is removed. Covers what every post needs besides its text:
  a file in every locale, the social cards, the change log, and checking that
  the post reached the Resources menu in the header, which lists the three
  newest posts. Trigger on new blog post, publish a post, write a post, add an
  article to the blog, latest posts, Resources menu.
---

# Adding a blog post

A post about a feature that shipped follows the `feature-post` skill, which
covers the research, the screenshots and the body. This skill is what every
post needs whatever it is about, that one included. Work through the steps in
order.

## 1. Branch

A new branch off an up to date `main`, named `YYYY-MM-DD-<name>`.

## 2. One file per locale

A Markdown file in **every** `source/_posts_<locale>/` (en, fr, de, es, pt,
nl, zh, ru), with the same file name. Front matter: `title`, `slug`, `date`,
`author` and `description`, plus `category: feature` and its fields for a
feature post. The slug, the date and the author are identical in every locale;
the title, the description and the body are translated (the `translate`
skill). A post missing from one locale fails the dead link check, because the
sitemap lists every post in every locale.

`date` decides the post's place everywhere it is listed, so give it the real
publication date. Two posts on the same day keep the order the collection
gives them.

## 3. Nothing to register

There is no list of posts to edit. These all read the `posts_<locale>`
collections when the site is built, so a new post reaches them on its own:

- the blog index and its pages, and the previous and next links on a post;
- the RSS feed of each locale;
- the sitemap and `/llms.txt`;
- **the Resources menu in the header** (`source/_partials/resources-menu.blade.php`),
  whose Blog card lists the three newest posts of the page's language, on every
  page of the site.

Do not add a post to the menu by hand, and do not hard-code a title or a slug
in it. If the menu ever needs a different selection (more posts, only feature
posts), change the one line that picks them, `$latestPosts`, and keep it
reading the collection.

## 4. Social cards

```bash
npm run og -- blog-<slug>
```

Look at the eight JPEGs and commit them. A title too long for the card can be
shortened for the card alone with `card: {title: …}` in that locale's front
matter.

## 5. Change log

An entry in `changes.php` (the `site-changes` skill), for example
`'Published the post about …'` with `'pages' => ['blog']`.

## 6. Check

1. `npm run build` passes.
2. The post is in the Resources menu, first, in every locale. This prints the
   three post links of each locale's menu, newest first:

   ```bash
   for l in en fr de es pt nl zh ru; do
     echo "$l: $(grep -o 'group/resources.*</details>' -z build_production/$l/index.html \
       | grep -ao "href=\"/$l/blog/[^\"]*/\"" | head -3 | tr '\n' ' ')"
   done
   ```

   The first link of each line must be the new post. If it is not, check its
   `date` in that locale's file.
3. The post on the blog index, its page in one other language, dark mode and a
   phone width.

## 7. Commit

Conventional commits, no AI attribution anywhere, for example
`feat(blog): publish the post about keep in touch`.
