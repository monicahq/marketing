# Data model: Resources menu

Nothing is stored. The menu reads three things at build time.

## 1. `nav.resourcesMenu` (new copy block, every `lang/<locale>.php`)

Placed in the `nav` array after `docsMenu`. English shape, which every locale repeats key for key:

```php
'resourcesMenu' => [
    'label' => "Resources",
    'guides' => [
        'icon' => 'journal',
        'title' => "Guides",
        'body' => "Practical ways to organize your life, relationships and memories.",
        'explore' => "Explore our guides",
        'topics' => [
            ['icon' => 'people', 'title' => "Relationships & people"],
            ['icon' => 'place', 'title' => "Home & possessions"],
            ['icon' => 'text-lines', 'title' => "Personal knowledge"],
            ['icon' => 'memory', 'title' => "AI & personal memory"],
            ['icon' => 'lock', 'title' => "Privacy & data ownership"],
        ],
        'all' => "Browse all guides",
    ],
    'blog' => [
        'icon' => 'note',
        'title' => "Blog",
        'body' => "Notes on building Monica and what we learn along the way.",
        'latest' => "Latest posts",
    ],
    'comparisons' => [
        'icon' => 'layers',
        'title' => "Comparisons",
        'body' => "Find the right software for your needs.",
    ],
],
```

Rules:

- Glyph names (`icon`) are identical in every locale and must exist in `icon.blade.php`, or the build fails.
- The five topics stay in this order in every locale: the partial pairs topic `i` with tone `i`.
- No `:count` placeholder anywhere, so Russian needs no plural workaround.

## 2. Posts (existing collection `posts_<locale>`)

Read: `title`, `slug`, `date` (via `isoDate()`). Selection: newest three by `date`. Link: `postPath(slug)`. Fewer than three posts in a locale shows what exists.

## 3. Comparison pages (existing routes)

`compareDex`, `compareFolk`, `compareMesh`: label from `meta.breadcrumb.<key>`, link from `route(<key>)`.

## Defined in the partial, not in `lang/` (not copy)

- Tones: Guides `identity-5`, Blog `identity-6`, Comparisons `identity-3`; topic tones `identity-7, 2, 6, 1, 3`.
- Destinations: `route('blog')`, the posts, the three comparison routes.
- Current-section route keys: `blog`, `post`, `compareDex`, `compareFolk`, `compareMesh`.
