# Data model: Press and mentions

Fields are those of §6.2 and §6.3 of [product-spec.md](product-spec.md). Only the additions, the changes and the rules are written here. An absent field means unknown, so files stay short.

```text
source/_press/
  sources.json              { "<id>": { source } }
  publications/<year>.json  [ { mention } ], plus undated.json
  selections.json           { "press": [ids], "homepage": [ids], "hiddenFigures": [] }
  descriptions/<locale>.json { "<mention id>": "translated description" }, seven files
```

The ten categories are a fixed ordered list in the class; their labels are in `lang/`.

## Source, additions

| Field | Values | Use |
| --- | --- | --- |
| `country_source` | address | Required with `country`: the source's own page that proves it |
| `uncertain` | `true` | Links to it carry `nofollow` |
| `logo_attribution` | text | Required with `logo`: the permission or the conditions |

## Mention, additions

| Field | Values | Use |
| --- | --- | --- |
| `relation` | `team`, `partner`, `competitor`, `sponsored` | Shown as a label (FR-011). `sponsored` also sets `rel="sponsored"` |
| `country_source` | address | Required with a `country` that differs from the source's |
| `alternate_urls` | list of `url`, `kind` (`reprint`, `translation`, `recording`, `page`), `language` | Secondary links; never counted |

`rel` is worked out, never stored: `sponsored` from the mention, `nofollow` from the source, both when both apply, otherwise none (FR-022).

## Who is public

| `status` | `verification_status` | Public | May be selected |
| --- | --- | --- | --- |
| `published` | `verified` | yes | yes |
| `published` | `partial` | yes | no |
| `published` | `unverified`, `unreachable` | build fails | no |
| `draft`, `archived` | any | no | no |

`draft` becomes `published` in a pull request a person approves. `published` becomes `archived` after a dead link is confirmed by a person.

## Rules that fail the build

1. An id is unique, in lowercase letters, digits and hyphens; a mention's source and category exist.
2. An address is `http` or `https`, without credentials, and appears once in the whole catalogue, alternates included, once the `www.`, the trailing slash and the tracking parameters (`utm_*`, `fbclid`, `gclid`) are set aside.
3. Language, country, date and enumerated values are well formed; the year agrees with the date and with the file's name.
4. A published mention has a title, a description and a `last_verified_at`.
5. A selection names 4 to 6 distinct mentions, all selectable. The homepage list may be empty, which hides the section.
6. A translated description names an existing mention.
7. An unknown field is refused, so that a misspelling is not ignored.
8. A public country has a drawing in `_partials/flag.blade.php`.

The same folded title from the same source under two ids prints a warning and does not fail.

## Figures

Mentions, sources, languages and countries are counted over public mentions, leaving out empty values. A mention's country is its own, or else its source's. The homepage rounds down to the ten and adds "+".
