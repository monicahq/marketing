---
paths:
  - "cloudflare/**"
  - "scripts/cloudflare/**"
  - "source/index.blade.php"
---

# The root redirect

`/` has no page of its own. Two Cloudflare redirect rules read `Accept-Language` (`http.request.accepted_languages`, parsed and sorted by weight) and 302 to that reader's language, or `defaultLocale`. They match both hostnames (`www.monicahq.com` and the apex) and carry `http.host` into the target: sending the apex to `www` is a separate decision about the whole domain. [`cloudflare/redirect-rules.json`](../../cloudflare/redirect-rules.json) is those rules; [`redirect-rules.md`](../../cloudflare/redirect-rules.md) explains every clause.

- **Nothing runs server-side, on purpose.** A Pages Function would spend a Workers request on every hit on `/`, and bots hit `/` hardest. Hence no `functions/` and no `_routes.json`.
- **The deploy applies them** through `scripts/cloudflare/apply-redirect-rules.sh`, which sends the JSON and then curls the live root to prove it. Never edit them in the dashboard: the next deploy puts the file back. It touches only its two rules and needs `CLOUDFLARE_RULES_API_TOKEN` (`Zone > Single Redirect > Edit`) and `CLOUDFLARE_ZONE_ID`; missing either fails the deploy.
- **The rules do not list the languages.** A `{$languages}` marker is filled from `lang/`, so `lang/` is load-bearing: an `afterBuild` listener in `bootstrap.php` checks it against `$locales` both ways (a stray `lang/it.php` would send readers to a page that does not exist).
- **Neither rule runs locally or on a preview** (`*.pages.dev` is outside the zone). `/` falls through to the stub from `source/index.blade.php`, which only reaches English; a mistyped expression therefore still lands on a real page. Check the real behaviour on the live domain:

  ```sh
  curl -sI -H 'Accept-Language: fr-CA,fr;q=0.9' https://www.monicahq.com/ | grep -i location
  ```

If the domain changes: `baseUrl` in `config.production.php`, the line in `source/robots.txt`, and both hostnames in both expressions here. A production build fails until the last one is done.
