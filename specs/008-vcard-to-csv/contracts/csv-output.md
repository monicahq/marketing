# Contract: the CSV files

Bytes are golden-tested (`tests/contact-engine/golden/`). Writing rules in [research.md](../research.md) R5 and R6; preset mappings in R3 and R4.

## Standard CSV headers (English in every locale)

In field-key order ([data-model.md](../data-model.md)), only for selected keys. `N` is 1 to the batch's maximum for that property, and a group is left out when no contact has one.

| Key | Columns |
| :--- | :--- |
| firstName, lastName, additionalNames, prefix, suffix | `First Name`, `Last Name`, `Middle Name`, `Name Prefix`, `Name Suffix` |
| fullName, nickname | `Full Name`, `Nickname` (several joined with `, `) |
| emails | `Email N`, `Email N Type` |
| phones | `Phone N`, `Phone N Type` |
| urls | `Website N`, `Website N Type` |
| company, department, title, role | `Company`, `Department` (units joined with `, `), `Job Title`, `Role` |
| birthday, anniversary | `Birthday`, `Anniversary` |
| addresses | `Address N Type`, `Address N PO Box`, `Address N Extended`, `Address N Street`, `Address N City`, `Address N Region`, `Address N Postal Code`, `Address N Country` |
| notes, categories, uid | `Notes` (several joined with a blank line), `Categories` (joined with `, `), `UID` |

- **Type cell**: the label if there is one, else the types joined with `, ` (`cell`, `work, voice`), and a preferred value adds `pref`.
- **Dates**: `YYYY-MM-DD`, `--MM-DD` with no year, `YYYY-MM` or `YYYY` when only that is known, and the raw text otherwise.
- **Values**: phone numbers exactly as written (a `tel:` URI loses its scheme only). Notes keep their line breaks.

## File

| Profile | Filename | Encoding | Delimiter |
| :--- | :--- | :--- | :--- |
| Standard | `contacts.csv` | UTF-8, BOM on by default | `,` or `;` |
| Google | `contacts-google.csv` | UTF-8, no BOM | `,` |
| Outlook | `contacts-outlook.csv` | UTF-8 with BOM | `,` |

Every file ends with CRLF after its last row. Contacts appear in file order, then card order. Duplicates are kept.
