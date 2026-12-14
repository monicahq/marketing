# Quickstart: validate the change

1. `npm run build`. It must finish with the dead link and SEO checks passing.
2. No preview link remains, and the registration link is there:

   ```sh
   grep -rl "my.monicahq.com/preview" build_production/ | wc -l    # 0
   grep -rl "my.monicahq.com/register" build_production/ | wc -l   # many pages, every locale
   ```

3. The waitlist sentence is gone in every locale:

   ```sh
   grep -rlE "waitlist|liste d’attente|Warteliste|lista de espera|wachtlijst|候补名单|список ожидания" build_production/ | wc -l   # 0
   ```

4. Spot check: `build_production/en/index.html` and `build_production/fr/tarifs/index.html` link their sign up buttons to `https://my.monicahq.com/register`; `/en/compare/monica-vs-dex/` still shows the hosting prices in its price row.
5. `/en/changes/` lists the new entry at the top.
