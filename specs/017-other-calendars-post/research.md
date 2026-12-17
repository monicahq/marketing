# Research: Feature post, dates in another calendar

| Question | Decision | Rationale | Rejected |
| --- | --- | --- | --- |
| Screenshots | Reuse the 3 PR screenshots, cropped, as WebP | #8321 is not merged: the local app runs `main`, and switching `~/code/monica` to the PR branch would touch the owner's checkout | New Iris captures from the PR branch |
| Example person | Monica Geller, birthday 6th day of the third month, 1969, Chinese calendar, next 12 April 2027 | It is what the screenshots show; checked: 2027's third lunar month starts 7 April, day 6 is 12 April | A fictional relative |
| Step labels | From `lang/*.json` on the PR branch: Use another calendar, Calendar, I do not know the year, Personal details, Edit, Save this section, Gregorian calendar | The app's own wording per locale (pt uses pt_BR, zh uses zh_CN) | The help guide's "Personal information", which the app does not show |
| Docs URL | `https://my.monicahq.com/docs/en/people/keep-a-date-in-another-calendar` | Guide slug and section `people` | |
| Icon | `calendar` | Exists in `icon.blade.php` | `calendar-repeat` (used for recurring reminders) |
| Related | `smart-lists` | Smart lists now find these dates; keep in touch is unrelated | `keep-in-touch` |
| Publish timing | Open the PR now, note in it that it merges after #8321 | The owner asked for the PR | Waiting |
