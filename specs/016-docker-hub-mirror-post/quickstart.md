# Quickstart: checking the post and the highlighting

1. `npm run build` passes (build, dead links, SEO).
2. The post is first on every locale's index: run the loop in step 6 of `.claude/skills/blog-post/SKILL.md`.
3. Highlighting reached the page and nothing else changed:

   ```bash
   grep -c 'hljs-' build_production/en/blog/docker-hub-rate-limit/index.html   # > 0
   grep -c 'hljs-' build_production/en/blog/docker-hub-rate-limit.md            # 0
   grep -c 'hljs-' build_production/en/blog/laradb/index.html                   # > 0, an older post
   ```

4. `npm run serve`, open `/en/blog/docker-hub-rate-limit/` and `/zh/…`: light and dark mode (theme button), a 375px wide window (no block widens the page), keyboard scroll into a block.
5. Look at the eight cards in `source/og/blog-docker-hub-rate-limit-*.jpg`.
