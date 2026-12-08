# Data model: guide

## Guide (one Markdown file per locale, `source/_guides_<locale>/<slug>.md`)

| Front matter | Required | Same in every locale | Notes |
| --- | --- | --- | --- |
| `title` | yes | no | The headline |
| `slug` | yes | yes | `how-to-keep-in-touch-with-friends` |
| `description` | yes | no | Meta description and the line under the headline |
| `topic` | yes | yes | A key of `guideTopics` in `config.php`; this guide is `relationships` |
| `author` | yes | yes | A key `authorAvatar()` knows |
| `date` | yes | yes | Publication day |
| `updated` | no | no | Falls back to `date`; feeds `lastmod`, moved only for a change a reader notices |
| `card` | no | no | Overrides the social card's fields, as on posts and handbook articles |

The body is Markdown (MarkdownExtra): `##` for each numbered section, the FAQ and the closing
section; `###` inside them. No HTML comments.

Validation (build fails): a missing required field, a `topic` not in `guideTopics`, or a slug present
in one locale's directory and missing in another (through the sitemap and the dead link check).

## Guide topic (`guideTopics` in `config.php`)

The five keys the Resources menu already lists, in its order: `relationships`, `home`, `knowledge`,
`ai`, `privacy`. Their labels stay in `nav.resourcesMenu.guides.topics` in `lang/`.
