# Quickstart: checking the Resources menu

## Build

```sh
npm run build
```

Must exit 0. It fails on a missing `nav.resourcesMenu` key in any locale, an unknown glyph name or a dead link.

## Check the output

```sh
# Resources is in the header, Blog is not a top-level link any more
grep -c 'group/resources' build_production/en/index.html          # 1
grep -o 'nav[^>]*>.*</nav>' build_production/fr/tarifs/index.html  # no plain Blog link between Pricing and Docs

# Three latest posts, in the page's language, newest first
grep -o 'href="/de/blog/[^"]*/"' build_production/de/index.html | head

# No placeholder link inside the menu
grep -c 'href="#"' build_production/en/index.html                 # unchanged from main
```

Compare the three post links with the first three posts on `/<locale>/blog/` for at least English, German and Chinese.

## Check by hand

```sh
npm run dev     # in one terminal
npm run serve   # in another, then open http://localhost:8000/en/
```

- Rest the mouse on Resources: the panel pops open like Docs. Click elsewhere or press Escape: it closes.
- Tab through it: you reach the Blog heading, the three posts and the three comparisons, and nothing in Guides.
- Hover Guides entries: nothing changes. Hover the Blog heading and a post: subtle background or underline.
- Toggle dark mode: every tint and card follows.
- Narrow the window to phone width: the right column drops under Guides, topics stack in one column, long German titles wrap.
- Disable JavaScript: the menu still opens on click.
- Open `/en/blog/` and a post, then `/en/compare/monica-vs-dex/`: Resources reads as the current section.
