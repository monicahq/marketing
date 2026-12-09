# Quickstart: checking the Resources menu

## Build

```sh
npm run build
```

Passes with no missing key, no new dead link and no new `#` placeholder (spec SC-003).

## Check the output

```sh
# Blog is a plain header link, after the resources menu and before docs
grep -o 'resources-menu\|href="/fr/blog/"\|docs-menu' build_production/fr/index.html | head

# Each locale's menu links every guide once (SC-002): expect 10 per locale
for l in en fr de es pt nl zh ru; do
  menu=$(sed -n '/group\/resources/,/<\/details>/p' build_production/$l/index.html)
  n=0; for f in source/_guides_en/*.md; do s=$(basename "$f" .md)
    echo "$menu" | grep -q "/$s/\"" && n=$((n+1)); done; echo "$l $n"
done

# No blog post links left inside the panel
sed -n '/group\/resources/,/<\/details>/p' build_production/en/index.html | grep -c '/en/blog/'   # expect 0
```

## Look at it

`npm run serve`, then on `/en/`, `/de/` and `/zh/`:

1. Blog sits between Resources and Docs; on `/en/blog/` it is the current entry.
2. Open Resources: five topics, their guides under them, comparisons on the right with chevrons.
3. Tab through every link, Escape closes; switch to dark mode; narrow to 375px in German.
4. Disable JavaScript: the panel still opens on click.
