# Contract: the Resources menu

What every built page must contain, checkable in `build_production/<locale>/…/index.html`.

## Header nav order

Features (details) → Pricing (a) → **Resources (details)** → Docs (details) → Contact sales (a). There is no top-level Blog link.

## Markup

```text
details[data-menu][data-menu-hover].group/resources
└── summary                    text = nav.resourcesMenu.label, chevron-down glyph
                               aria-current="page" on blog, post, compareDex, compareFolk, compareMesh
└── div (panel wrapper, absolute, z-50)
    └── div (panel: rounded-lg border bg-canvas shadow-pop, flex-wrap, pop transition)
        ├── section  Guides           NO <a> anywhere inside
        │   ├── tile (journal, identity-5) + title + arrow-right
        │   ├── body
        │   ├── rule
        │   ├── label (uppercase utility) = guides.explore
        │   ├── ul > li × 5 (glyph in its identity tone + title)
        │   └── span = guides.all + arrow-right
        └── aside (bg-surface-subtle)
            ├── div card (bg-canvas border shadow-panel rounded-lg)
            │   ├── a[href=route('blog')]  tile (note, identity-6) + title + arrow-right + body
            │   └── div  label = blog.latest
            │       └── a[href=postPath(slug)] × min(3, posts)  title + time[datetime=iso]
            └── div card
                ├── tile (layers, identity-3) + title (no arrow, not a link) + body
                └── a[href=route(compareX)] × 3  meta.breadcrumb.compareX
```

## Guarantees

- Every `<a>` in the panel resolves (the dead-link check passes on a production build).
- No `href="#"` in the panel.
- Every visible string comes from `lang/`; none is hard-coded.
- Only token utilities: no arbitrary colour, no new shadow, radius 6 (`rounded-md`) on tiles and links, 8 (`rounded-lg`) on the panel and cards.
- Without JavaScript the summary still opens and closes the panel.
