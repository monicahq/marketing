# Contract: the vCard file

One file, `contacts.vcf`, served as `text/vcard;charset=utf-8`, UTF-8 without a BOM, CRLF after every line, one complete card per eligible row in file and row order. Golden files in `tests/contact-engine/golden-vcard/<fixture>.<version>.vcf` pin it.

## Properties, in this order

`BEGIN:VCARD`, `VERSION`, `N`, `FN`, `NICKNAME`, `ORG`, `TITLE`, `ROLE`, `EMAIL`*, `TEL`*, `ADR`*, `URL`*, `BDAY`, `ANNIVERSARY`, `NOTE`*, `CATEGORIES`, `UID`, `END:VCARD`. Repeated ones follow group number, then column order. A property with no value is not written. `N` is always written, with five components, empty where unknown: a full name is never split.

| | 2.1 | 3.0 | 4.0 |
| :--- | :--- | :--- | :--- |
| Standard | vCard 2.1 (versit) | RFC 2426 | RFC 6350 |
| Text escaping | `\;` in structured values only | `\\` `\,` `\n`, plus `\;` in structured values (N, ADR, ORG) only | same as 3.0 |
| Non-ASCII or line break | `CHARSET=UTF-8;ENCODING=QUOTED-PRINTABLE`, soft breaks `=` | plain UTF-8 | plain UTF-8 |
| Types | bare: `TEL;CELL;HOME` | `TYPE=CELL,HOME` | `TYPE=cell,home` |
| Preferred | `PREF` | `TYPE=PREF` | `PREF=1` |
| Email | `EMAIL;INTERNET` | `TYPE=INTERNET` plus kind | kind only |
| Full date | `BDAY:19900314` | `BDAY:1990-03-14` | `BDAY:19900314` |
| Partial date | left out, `date-partial-unsupported` | same | `--0314`, `1990-03`, `1990` |
| `NICKNAME`, `CATEGORIES` | not in 2.1: warning, left out | yes | yes |
| `ANNIVERSARY` | not in 2.1: warning, left out | not in 3.0: warning, left out | yes |
| `UID` | text | text | `UID;VALUE=text:` unless it is a URI |

The warning for a property a version lacks is `property-unsupported`, with the column.

## Types

| Read from the type cell or fixed type | 2.1 | 3.0 | 4.0 |
| :--- | :--- | :--- | :--- |
| home, work | `HOME`, `WORK` | `HOME`, `WORK` | `home`, `work` |
| cell, mobile, portable | `CELL` | `CELL` | `cell` |
| fax, pager, voice | `FAX`, `PAGER`, `VOICE` | same | lower case |
| other, unknown words | none, `label-dropped` | same | same |

On `ADR` and `URL` only home and work are written; on `EMAIL` home, work and pref.

## Lines

A line is folded before it passes 75 bytes of UTF-8, never inside a code point; the continuation starts with one space. A 2.1 quoted-printable line ends in `=` and continues without a space, at most 76 bytes. Property names and parameters come from the registry only; every value is escaped by its profile, so a cell holding `\r\nEND:VCARD` stays inside its property.

## Example (3.0)

```
BEGIN:VCARD
VERSION:3.0
N:Martin;Alice;;;
FN:Alice Martin
ORG:Example Company
EMAIL;TYPE=INTERNET,HOME:alice@example.com
TEL;TYPE=CELL:+15145550101
END:VCARD
```

`;` is escaped only inside structured values, in every version, as RFC 6350 and ical.js read it: ical.js keeps a `\;` in a plain text value as two characters. A 4.0 date that is words ("circa 1800") is written `BDAY;VALUE=text:`; digits that make no date are reported instead.
