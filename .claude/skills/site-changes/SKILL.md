---
name: site-changes
description: Use on every change to the marketing site a reader could notice (a page, a post, copy, a translation, a style, the header or footer, a redirect), and on "changes page", "log this change". The change is not done until /changes lists it.
---

# Site changes

`changes.php` feeds `/changes`. Every change a reader could notice gets one entry; refactors, tests, CI and repository docs do not, nor do changes to the application.

```php
['at' => '2026-11-26 15:35', 'summary' => 'Added the changes page.', 'pages' => ['changes']],
```

- `at`: UTC, from `date -u '+%Y-%m-%d %H:%M'`.
- `summary`: one English sentence, past tense, what a reader sees. Sentence case, no dash as punctuation, no emoji, no exclamation mark. Never translated.
- `pages`: route keys from `routes` in `config.php`; `'all'` for the header, the footer or a style; `'blog'` for a post.
- One entry per change, not per file or commit.

Then set `changes` in `lastmod` in `config.php` to the same day. `npm run build` throws on an unknown route key.
