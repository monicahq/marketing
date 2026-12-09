# Quickstart: checking the footer

1. `npm run build` passes: no missing translation, no dead link, SEO check green.
2. In `build_production/`, for each locale, the footer of the home page and of one guide:

   ```sh
   for l in en fr de es pt nl zh ru; do grep -o 'href="/'"$l"'/[^"]*"' build_production/$l/index.html | sort -u | wc -l; done
   ```

   Then open `build_production/en/index.html` and `build_production/de/index.html` and confirm the
   order in [research.md](research.md) R3: Features above Developers, Guides between Blog and Handbook,
   Log in last in Product.
3. `npm run serve`, then at `localhost:8000/en/` and `/de/`, in the built-in browser (not Claude in Chrome):
   - light and dark mode;
   - 375px, 768px and 1440px wide: no horizontal scrolling, no clipped label;
   - Tab through the footer: the Monica mark is the first stop, then every link in reading order, each
     with a visible focus ring;
   - `/zh/`: labels in Chinese, spacing intact.
4. The Monica mark opens `/<locale>/`; People, Possessions, Knowledge and Guides open the page in the
   same locale at its translated slug (`/de/ratgeber/`).
5. `/changes` shows the new entry at the top.
