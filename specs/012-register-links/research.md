# Research: Send sign up buttons to the registration form

## Where the waitlist link lives

- **Decision**: change `getStarted` in `links` in `config.php` from `https://my.monicahq.com/preview` to `https://my.monicahq.com/register`.
- **Rationale**: commit 0b9ea6e (merged as #80) made exactly this one line the switch to the preview page. A search of `source/`, `lang/`, `config*.php`, `scripts/` and `cloudflare/` finds no other `my.monicahq.com/preview` address. Every button (header, footer, homepage, feature pages, pricing, blog, guides, tools, the sales page's "try the product" link) reads `getStarted`.
- **Alternatives considered**: per-template edits. Rejected: nothing in the templates holds the URL.

## The comparison sentence

- **Decision**: remove the final sentence of the "advertised entry price" / "hosting and price" row's Monica cell on `compareDex`, `compareFolk` and `compareMesh`, in all eight locales (owner's choice, option A).
- **Rationale**: with registration open, "the public signup led to a waitlist when checked" is no longer true. The sentences to remove, one per row, three rows per locale:

| Locale | Sentence |
| :--- | :--- |
| en | The public signup led to a waitlist when checked. |
| fr | L’inscription publique menait à une liste d’attente lors de notre vérification. |
| de | Die öffentliche Anmeldung führte bei unserer Prüfung auf eine Warteliste. |
| es | Cuando lo comprobamos, el registro público llevaba a una lista de espera. |
| pt | Na nossa verificação, o cadastro público levava a uma lista de espera. |
| nl | De openbare aanmelding leidde bij controle naar een wachtlijst. |
| zh | 核实时，公开注册会跳转到候补名单。 |
| ru | При проверке публичная регистрация вела в список ожидания. |

  Each is preceded by a space except in Chinese, which has none; the space goes with it.
- **Alternatives considered**: rewording (option C) and leaving it (option B), declined by the owner.

## Dates

- **Decision**: move `lastmod` for `compareDex`, `compareFolk`, `compareMesh` and `changes` to 2026-12-14. No other page's `lastmod` moves.
- **Rationale**: the comparison copy changes in a way a reader notices; a button's destination is not page copy.
