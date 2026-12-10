# Quickstart: validating the vCard merger

```sh
npm test && npm run typecheck      # engine: merger/*.test.ts, transcode, unchanged golden files
npm run build                      # dead links, SEO check, eight locales
npm run test:e2e                   # tests/e2e/merger-*.spec.ts in three browsers
npm run serve                      # http://localhost:8000/en/tools/vcard-merger/
```

Fixtures are synthetic, in `tests/fixtures/merger/`.

| # | Do | Expect |
| :--- | :--- | :--- |
| 1 | Add `a.vcf` (2 cards) then `b.vcf` (3 cards), merge | 5 records, a's then b's, each byte equal to its source slice |
| 2 | Same person and UID in both files | both records in the output; summary says duplicates are kept |
| 3 | Move b up with the keyboard | b's records first; announced; contents unchanged |
| 4 | Only one readable file | preview works, merge disabled with "Add at least one more file to combine" |
| 5 | Second file starts with a UTF-8 BOM, first ends without a line break | no BOM inside the output, records separated by CRLF |
| 6 | UTF-8 file plus windows-1252 file, preserve | merge blocked naming both encodings; Convert enables it |
| 7 | 2.1 + 3.0 + 4.0 files, convert to 3.0 | `KIND`, `GENDER`, `ANNIVERSARY` listed by file and record; merge waits for the tick; output reparses with ical.js to the same count, all `VERSION:3.0`, photos and `X-` properties present |
| 8 | Tick the loss, then move a file | tick cleared, merge disabled again |
| 9 | File with an unterminated card and a card without VERSION | "Cannot be included: 2", merge waits for "Continue with … and leave out 2 incomplete records" |
| 10 | Search "martin" in the preview, then a word with no match | filtered count beside the full one; "Clear search"; download count unchanged |
| 11 | File name `../a`, empty, `CON`, `List.VCF` | the first three refused inline; the last saves `List.vcf` |
| 12 | Rename after a merge, Download again | new name, same bytes, no rebuild |
| 13 | Merge, then Start over | workspace empty, focus on Browse files |
| 14 | Full session with canary values in names and files | zero requests carrying them (request interception) |
| 15 | 50,000 simple records over three files | read and built without freezing; timings recorded for the pull request |
| 16 | JavaScript off | hero, explanations, versions, privacy, tools, FAQ and invitation readable; the note says the merger needs JavaScript |

Then by hand: light and dark, 390, 768 and 1440 px, keyboard only, German and Chinese, zoom 200%. The other three tools' e2e suites and golden files pass unchanged.
