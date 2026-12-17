---
title: 'You can now write birthdays in the Chinese, Korean, Hebrew, Islamic or Persian calendar'
slug: birthdays-in-other-calendars
date: 2026-12-18
author: 'Regis Freyd'
description: 'Keep a birthday or an anniversary in the calendar it is celebrated in. Monica works out the Gregorian day it falls on every year, and reminds you on that day.'
category: feature
icon: calendar
screenshot:
  src: /assets/images/blog/2026-12-18-birthdays-in-other-calendars-preview.webp
  alt: 'The Personal details section in edit mode, with the birthday set to year 1969, third month, day 6, the Calendar list on Chinese calendar, and the line Next on 12/04/2027 under the date'
  caption: 'Pick the calendar, write the date as your family does, and Monica tells you the next day it falls on.'
pullRequest: 8321
docs: https://my.monicahq.com/docs/en/people/keep-a-date-in-another-calendar
related: [smart-lists]
---
Many people celebrate their birthday on a day of another calendar. Say Monica Geller's family keeps her birthday the Chinese way: the sixth day of the third month. In the Gregorian calendar, that day moves every year. It was in April this year, it will be on 12 April next year, and on another day the year after.

Until now, Monica could only keep a Gregorian date. So you had two bad options. Write the Gregorian day she was born, and Monica reminded you on the wrong day every year. Or look up the right day each year in a conversion table, change the birthday by hand, and hope you did not forget. The same went for a Hebrew birthday, the anniversary of a death in the Hebrew calendar, a Hijri birthday or a Persian one.

## Why we built it

This is one of the features people have asked for the longest. Requests came in again and again, from families who celebrate the lunar birthday of a grandmother, from people who live with the Gregorian calendar at work and the Hijri or Hebrew calendar at home, and from people in Iran and Afghanistan, where the Persian calendar is the everyday one.

Monica exists to help you remember what matters about the people you love. A birthday remembered on the wrong day is not remembered. If your family keeps a date in its own calendar, Monica should keep it that way too.

## How to write a date in another calendar

1. Open your vault. On its dashboard, choose **People** in the sidebar.

2. Open the person whose birthday you want to change, for example Monica Geller.

3. In **Personal details**, choose **Edit**.

4. Under **Birthday**, choose **Use another calendar**, then pick the calendar in the **Calendar** list, for example **Chinese calendar**.

5. Type the year as that calendar numbers it, then pick the month and the day. If you do not know the year, tick **I do not know the year**: the month and the day are enough. The line under the date says when it next falls.

6. Choose **Save this section**.

   ![The header of Monica Geller's page, reading Birthday, Day 6 of the third month, 1969 (Chinese calendar), next on 12/04/2027, and 57 years old under her name](/assets/images/blog/2026-12-18-birthdays-in-other-calendars-header.webp "The page shows the date as you wrote it, its calendar, and the next day it falls on.")

The same works for any date that comes back every year: a wedding anniversary, or any recurring date field of your templates. To go back, pick **Gregorian calendar** in the same list. A date you already entered keeps its day when you change its calendar.

## Why it works well in Monica

**Six calendars, worked out by Monica itself.**

| Calendar | Used for | Years Monica covers |
| --- | --- | --- |
| Chinese calendar | Lunar New Year, Chinese birthdays and festivals | 1901 to 2099 |
| Korean calendar | Seollal, Chuseok, Korean birthdays | 1900 to 2049 |
| Hebrew calendar | Jewish birthdays, bar and bat mitzvah anniversaries, yahrzeits | 5660 to 5861 |
| Islamic calendar (civil) | Islamic dates worked out by a fixed rule | 1317 to 1524 |
| Islamic calendar (Umm al-Qura) | The calendar Saudi Arabia publishes | 1365 to 1500 |
| Persian calendar | Iranian and Afghan birthdays, Nowruz | 1278 to 1479 |

Monica works the days out from the tables each calendar's authorities publish, such as the Hong Kong Observatory for the Chinese calendar. It never asks an outside service, so nobody else learns whose birthday you keep.

**Reminders arrive on the right day, every year.** A reminder on a date in another calendar comes on the Gregorian day the date falls on that year, and its email gives the date in both calendars. It can come once, or every year.

**Days that do not exist every year are handled the way each calendar does.** A Chinese or Korean birthday in a leap month comes round in the ordinary month of the same name in the years without one. A Hebrew date in Adar follows Adar I or Adar II in a leap year. A 30th day falls on the 29th in a month that has only 29 days.

**Age stays honest.** The age under a name always counts Gregorian years, so it matches identity papers. The line announcing a birthday counts years in the date's own calendar, and says so, because a lunar year is shorter: somebody born on 1 Ramadan 1414 is 32, and turns 34 in Hijri years on their next birthday.

**Smart lists find these dates too.** A smart list of people whose birthday is today, this month or in the next few days includes the ones written in another calendar.

**The calendar goes everywhere your data goes.** Your phone's calendar shows the birthday on the right day each year. Your phone's address book gets the Gregorian date it understands, while Monica keeps the original, so a phone cannot turn a lunar birthday into a Gregorian one by sending it back. Account exports and imports, the API and the assistants connected through MCP keep the calendar as well, and three new endpoints let apps list the calendars, the months of a year and the days a date comes round.

**It reads naturally in your language.** The calendar names and months are translated, and the control is laid out right to left in Arabic and other right to left languages.

![The same Personal details section in Arabic, laid out right to left, with the Chinese calendar chosen](/assets/images/blog/2026-12-18-birthdays-in-other-calendars-rtl.webp "The same control in Arabic, laid out right to left.")

## What to keep in mind

- **A Hebrew or Islamic day starts at sunset.** Monica gives the Gregorian day the date covers in daylight, so a celebration that starts the evening before begins on the previous evening.
- **Islamic months often start when the new moon is seen**, which depends on where you are. The two Islamic calendars in Monica are calculated in advance, so a community that waits for the moon can be a day or two apart. Pick the one your family follows. When unsure, Umm al-Qura is the most widely published.
- **Dates that happen once stay Gregorian**, such as the date of a life event.
- **Reminders on these dates come once or every year.** Weekly and monthly reminders are not offered for them.
- **Somebody who celebrates in two calendars** can have the second date in another date field, each with its own reminder.
