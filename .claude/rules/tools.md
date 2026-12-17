---
paths:
  - "source/_assets/js/tools/**"
  - "source/_partials/vcard-*/**"
  - "source/_partials/csv-to-vcard/**"
  - "source/assets/tools/**"
  - "tests/**"
---

# The free tools

Four, under the `pageless` route key `tools` (each locale's prefix 302s to the vCard to CSV converter; no index, by the owner's decision). Breadcrumb: Home, then the tool. All are linked from the Resources menu's aside and the footer, and from each other.

| Tool | Route key | Markup | Code | Copy |
| :--- | :--- | :--- | :--- | :--- |
| vCard to CSV | `vcardToCsv` | `_partials/vcard-to-csv/` | `_assets/js/tools/` | `vcardToCsv` |
| CSV to vCard | `csvToVcard` | `_partials/csv-to-vcard/` | `tools/csv-to-vcard/` | `csvToVcard` |
| vCard viewer | `vcardViewer` | `_partials/vcard-viewer/` | `tools/vcard-viewer/`, `contact-engine/viewer/` | `vcardViewer` |
| vCard merger | `vcardMerger` | `_partials/vcard-merger/` | `tools/vcard-merger/`, `contact-engine/merger/` | `vcardMerger` |

They share `source/_assets/js/tools/contact-engine/`; `source/_assets/js/tools/README.md` explains it. Samples are `source/assets/tools/viewer-*.vcf` and `merger-*.vcf`. Tests are in `tests/` (Vitest byte for byte against golden files, Playwright against `build_production/`).

Each section is `x-ignore` with its `data-*` marker until `app.js` imports its controller on `turbo:load` and calls `Alpine.initTree` once, which keeps the code off every other page.
