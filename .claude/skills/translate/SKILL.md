---
name: translate
description: Use whenever copy in lang/en.php is added or changed and has to reach the other locales (fr, de, es, pt, nl, zh, ru), or when a translation in lang/ or a blog post in source/_posts_<locale>/ needs writing or fixing. Trigger on translate, translation, locale, lang file, or "in every language".
---

# Translate

English (`lang/en.php`, `source/_posts_en/`) is the source. **Every translation is written by subagents launched with `model: "sonnet"`**, in the background, never by the main session. Two or three agents sent in one message, each with its own locales (fr, de, es, pt / nl, zh, ru). Start them once the English is final.

## `scripts/lang/localize.php`

**Nobody opens a whole `lang/*.php` file**: each holds 150k tokens. This script does it instead.

- `php scripts/lang/localize.php --check`: per locale, the strings missing and the keys en.php no longer has. Writes nothing.
- `php scripts/lang/localize.php --missing=fr [--since=main]`: prints `{"path": {"en": "…", "fr": ""}}` for each string fr lacks. With `--since`, also each string whose English changed since that ref, with its current translation to correct.
- `php scripts/lang/localize.php --merge=fr --from=<file>`: writes the filled file back. A missing key goes where en.php has it, comments included; nothing else in the file moves. Refuses a path en.php does not have.

## Brief for each subagent

For each of its locales:

1. `php scripts/lang/localize.php --missing=<locale> --since=main > <scratch>/<locale>.json` (a scratch directory under the home directory: PHP cannot see `/tmp`).
2. Fill in the `<locale>` values of that file, and nothing else.
3. `php scripts/lang/localize.php --merge=<locale> --from=<scratch>/<locale>.json`, until it reports 0 left.
4. Report one line per locale.

Rules to paste into the brief:

- Keep unchanged: `:placeholders`, HTML, Monica, Régis, Alexis, GitHub, AGPL, Docker, CRM, MCP, API, product names, numbers, prices, URLs, and identifiers (icon names, keys). A value kept as the English is written back as it was.
- Sentence case. No emoji, no exclamation marks, never a dash as punctuation (the ` — Monica` suffix on meta titles is the exception). Typographic apostrophes (’).
- Plain and calm like the English. Reuse the locale's existing terms: `grep` the locale file for a word, never read it whole.
- Chinese: 你, full-width punctuation, a space between Chinese and Latin words or numbers.
- Russian: «вы», «ёлочки», ё. Monica in Latin script, undeclined, feminine. A `:count` string is a label and a number (`Полей: :count`).
- German runs 30% longer: never cut meaning to fit.

A blog post or guide is a Markdown file per locale: the agent reads the English file and writes the translated one. Slug, date, author and every non-text front matter field stay identical; `title`, `description`, alt text, captions and body are translated.

## Check

`php scripts/lang/localize.php --check` reports 0 missing, `npm run build` passes, and a sample of each language has no dash as punctuation, emoji or English left behind. Translate only what changed: never reword existing translations on the side.
