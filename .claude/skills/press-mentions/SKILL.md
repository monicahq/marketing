---
name: press-mentions
description: "Adds, corrects and archives publications about Monica in the press catalogue (source/_press/), picks the selections of the press page and the homepage, and holds the weekly check for new mentions. Use when somebody wrote, filmed or said something about Monica, for a press page suggestion issue, a dead link on /press, or the census import. Trigger on press page, mention, press kit, selected coverage."
---

# Press mentions

The press page and the homepage section read `source/_press/`. Adding a mention is a change to that directory alone: no template, no `lang/` file. Every change goes through a pull request that a person approves.

| File | Holds |
| :--- | :--- |
| `sources.json` | each publication, blog or channel, by id |
| `publications/<year>.json` | the mentions of that year, `undated.json` for the others |
| `selections.json` | `press` and `homepage`, 4 to 6 mention ids in order, and `hiddenFigures` |
| `descriptions/<locale>.json` | `{"<mention id>": "translated description"}`, optional |

`scripts/press/catalogue.php` lists the fields and their values, and stops the build on an entry that breaks a rule, naming it.

## Add a mention

1. **Search the address and the title** in `source/_press/`. A reprint, a translation or a recording of something listed goes in that mention's `alternate_urls` (`url`, `kind`, `language`), never in a new one.
2. **Open the publication and read it.** The census, a search result or an index often translates the title. A page that refuses automated reading is not worked around: enter it as a draft, and say in the pull request that a person has to open it.
3. Add its source if it is new. One source per publication, whatever its domains. A YouTube channel or a newsletter is a source, YouTube is not.
4. Add the mention:

```json
{
    "id": "laravel-news-2017-monica",
    "source_id": "laravel-news",
    "title": "Monica is a Laravel Powered Personal Relationship Manager",
    "url": "https://laravel-news.com/monica/",
    "authors": ["Eric L. Barnes"],
    "description": "A short introduction to Monica in the month of its public launch.",
    "category": "press",
    "language": "en",
    "published_at": "2017-06-22",
    "tags": ["laravel"],
    "status": "published",
    "verification_status": "verified",
    "last_verified_at": "2027-01-01"
}
```

5. `npm run build`, then look at the row on `/en/press/`.

A language or a country seen for the first time also needs its name in `press.languages` or `press.countries` in the eight `lang/` files, and a country its flag in `_partials/flag.blade.php`. The build says so.

## What goes in a field

- **Leave out what the publication does not state.** An absent field means unknown. Never infer a date, an author or a country.
- **Title**: as published, in its own language.
- **Description**: one or two sentences in English, in our own words, neutral, no dash as punctuation. Say what the piece is, criticism included. Never quote a price or a feature of an old version as today's.
- **Country**: where the publication is edited, with the source's own page that says so in `country_source`. Not the domain, the language, the author's nationality or a third party's profile page.
- **`published_year`** alone when the day is unknown.
- **`monica_version`**: only when the piece says which one.
- **`relation`**: `team` for a talk or a post of ours, `competitor`, `partner` or `sponsored`. It shows as a label, and `sponsored` marks the link.
- **`uncertain: true`** on a source of doubtful reliability marks its links `nofollow`. Every other link is followed.
- **`verification_status`**: `verified` when the whole piece was read, `partial` when only a part was (a video nobody watched). A partial description says only what is known, and a partial mention cannot be selected. Anything less is a `draft`.

## What is listed

Articles, reviews, stories, tutorials, videos, talks, discussions, listings and integrations about Monica, critical or old ones included. Not our own pages, namesakes, spam, search results, copies of the GitHub repository, or pages that no longer say anything about Monica. A series of automatic bulletins is one mention, under `archives`.

Nothing on the site calls a source a partner, a customer or somebody who recommends us. A logo needs `logo_attribution`, the permission to use it.

## Correct or archive

A link that fails once is tried again another day. When a person confirms it is gone, set `status` to `archived`: the entry stays in the file and leaves the page. An archived mention still in `selections.json` stops the build. Move `last_verified_at` only when the piece was opened again.

## Every week

1. Search the web for new mentions of Monica in several languages ("Monica personal CRM", "monicahq"), plus Hacker News, Reddit and YouTube, and read the [suggestion issues](https://github.com/monicahq/marketing/issues).
2. Leave out namesakes and our own pages, then add what is left as above.
3. Open again the entries whose `last_verified_at` is oldest, about twenty, and report dead links, odd redirects and content that changed.
4. Open one pull request with the additions, the corrections, and what a person has to open or decide. Changes to the selections are proposed there, never made alone.

Follow each site's rules on automated access, and never copy a publication's text.

The addition of a few mentions is one entry in `changes.php` for the pull request (`site-changes` skill).
