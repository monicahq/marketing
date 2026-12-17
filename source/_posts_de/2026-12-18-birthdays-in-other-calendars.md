---
title: 'Du kannst jetzt Geburtstage im chinesischen, koreanischen, hebräischen, islamischen oder persischen Kalender eintragen'
slug: birthdays-in-other-calendars
date: 2026-12-18
author: 'Regis Freyd'
card:
  title: 'Geburtstage in anderen Kalendern eintragen'
description: 'Halte einen Geburtstag oder Jahrestag in dem Kalender fest, in dem er gefeiert wird. Monica rechnet jedes Jahr den gregorianischen Tag aus, auf den er fällt, und erinnert dich an diesem Tag.'
category: feature
icon: calendar
screenshot:
  src: /assets/images/blog/2026-12-18-birthdays-in-other-calendars-preview.webp
  alt: 'Der Bereich Persönliche Angaben im Bearbeitungsmodus, mit dem Geburtstag auf Jahr 1969, dritter Monat, Tag 6, der Liste Kalender auf Chinesischer Kalender und der Zeile Next on 12/04/2027 unter dem Datum'
  caption: 'Wähle den Kalender, schreibe das Datum so, wie deine Familie es tut, und Monica sagt dir, auf welchen Tag es als Nächstes fällt.'
pullRequest: 8321
docs: https://my.monicahq.com/docs/en/people/keep-a-date-in-another-calendar
related: [smart-lists]
---
Viele Menschen feiern ihren Geburtstag an einem Tag eines anderen Kalenders. Nehmen wir an, Monica Gellers Familie feiert ihren Geburtstag nach chinesischer Art: am sechsten Tag des dritten Monats. Im gregorianischen Kalender wandert dieser Tag jedes Jahr. Dieses Jahr lag er im April, nächstes Jahr fällt er auf den 12. April, und im Jahr darauf auf einen anderen Tag.

Bisher konnte Monica nur ein gregorianisches Datum festhalten. Du hattest also zwei schlechte Möglichkeiten. Du trugst den gregorianischen Tag ihrer Geburt ein, und Monica erinnerte dich jedes Jahr am falschen Tag. Oder du suchtest jedes Jahr den richtigen Tag in einer Umrechnungstabelle, änderte den Geburtstag von Hand und hofftest, es nicht zu vergessen. Dasselbe galt für einen hebräischen Geburtstag, den Todestag im hebräischen Kalender, einen Hidschri-Geburtstag oder einen persischen.

## Warum wir es gebaut haben

Das ist eine der Funktionen, nach denen am längsten gefragt wurde. Die Anfragen kamen immer wieder, von Familien, die den Mondgeburtstag einer Großmutter feiern, von Menschen, die bei der Arbeit mit dem gregorianischen Kalender leben und zu Hause mit dem Hidschri- oder dem hebräischen Kalender, und von Menschen im Iran und in Afghanistan, wo der persische Kalender der alltägliche ist.

Monica gibt es, damit du dich an das erinnerst, was bei den Menschen, die du liebst, zählt. Ein Geburtstag, an den am falschen Tag gedacht wird, ist nicht erinnert. Wenn deine Familie ein Datum in ihrem eigenen Kalender hält, sollte Monica es ebenso halten.

## So schreibst du ein Datum in einem anderen Kalender

1. Öffne deinen Tresor. Wähle auf seinem Dashboard in der Seitenleiste **Personen**.

2. Öffne die Person, deren Geburtstag du ändern möchtest, zum Beispiel Monica Geller.

3. Wähle unter **Persönliche Angaben** die Option **Bearbeiten**.

4. Wähle unter **Geburtstag** die Option **Anderen Kalender verwenden** und dann in der Liste **Kalender** den Kalender, zum Beispiel **Chinesischer Kalender**.

5. Gib das Jahr so ein, wie dieser Kalender es zählt, und wähle dann den Monat und den Tag. Wenn du das Jahr nicht kennst, setze ein Häkchen bei **Ich kenne das Jahr nicht**: Monat und Tag genügen. Die Zeile unter dem Datum sagt, wann es als Nächstes eintritt.

6. Wähle **Diesen Abschnitt speichern**.

   ![Der Kopf der Seite von Monica Geller, mit Birthday, Day 6 of the third month, 1969 (Chinese calendar), next on 12/04/2027 und 57 years old unter ihrem Namen](/assets/images/blog/2026-12-18-birthdays-in-other-calendars-header.webp "Die Seite zeigt das Datum so, wie du es geschrieben hast, mit seinem Kalender und dem nächsten Tag, auf den es fällt.")

Dasselbe funktioniert für jedes Datum, das jedes Jahr wiederkehrt: einen Hochzeitstag oder jedes wiederkehrende Datumsfeld deiner Vorlagen. Um zurückzugehen, wähle in derselben Liste **Gregorianischer Kalender**. Ein bereits eingegebenes Datum behält seinen Tag, wenn du seinen Kalender wechselst.

## Warum es in Monica gut funktioniert

**Sechs Kalender, von Monica selbst berechnet.**

| Kalender | Verwendet für | Jahre, die Monica abdeckt |
| --- | --- | --- |
| Chinesischer Kalender | Mondneujahr, chinesische Geburtstage und Feste | 1901 bis 2099 |
| Koreanischer Kalender | Seollal, Chuseok, koreanische Geburtstage | 1900 bis 2049 |
| Hebräischer Kalender | Jüdische Geburtstage, Jahrestage von Bar und Bat Mizwa, Jahrzeiten | 5660 bis 5861 |
| Islamischer Kalender (bürgerlich) | Islamische Daten, nach einer festen Regel berechnet | 1317 bis 1524 |
| Islamischer Kalender (Umm al-Qura) | Der Kalender, den Saudi-Arabien veröffentlicht | 1365 bis 1500 |
| Persischer Kalender | Iranische und afghanische Geburtstage, Nowruz | 1278 bis 1479 |

Monica rechnet die Tage aus den Tabellen, die die Stellen des jeweiligen Kalenders veröffentlichen, etwa dem Hong Kong Observatory für den chinesischen Kalender. Sie fragt nie einen externen Dienst, sodass niemand sonst erfährt, wessen Geburtstag du festhältst.

**Erinnerungen kommen jedes Jahr am richtigen Tag.** Eine Erinnerung zu einem Datum in einem anderen Kalender kommt an dem gregorianischen Tag, auf den das Datum in diesem Jahr fällt, und ihre E-Mail nennt das Datum in beiden Kalendern. Sie kann einmal kommen oder jedes Jahr.

**Tage, die nicht jedes Jahr existieren, werden so behandelt, wie es der jeweilige Kalender tut.** Ein chinesischer oder koreanischer Geburtstag in einem Schaltmonat kehrt in den Jahren ohne Schaltmonat im gewöhnlichen Monat desselben Namens wieder. Ein hebräisches Datum im Adar folgt in einem Schaltjahr dem Adar I oder dem Adar II. Ein 30. Tag fällt in einem Monat, der nur 29 Tage hat, auf den 29.

**Das Alter bleibt ehrlich.** Das Alter unter einem Namen zählt immer gregorianische Jahre, damit es zu den Ausweispapieren passt. Die Zeile, die einen Geburtstag ankündigt, zählt Jahre im eigenen Kalender des Datums und sagt das auch, denn ein Mondjahr ist kürzer: Wer am 1. Ramadan 1414 geboren wurde, ist 32 und wird am nächsten Geburtstag 34 in Hidschri-Jahren.

**Intelligente Listen finden diese Daten ebenfalls.** Eine intelligente Liste der Personen, die heute, in diesem Monat oder in den nächsten Tagen Geburtstag haben, schließt auch die ein, deren Datum in einem anderen Kalender geschrieben ist.

**Der Kalender geht überallhin, wohin deine Daten gehen.** Der Kalender deines Telefons zeigt den Geburtstag jedes Jahr am richtigen Tag. Das Adressbuch deines Telefons bekommt das gregorianische Datum, das es versteht, während Monica das Original behält, sodass ein Telefon einen Mondgeburtstag nicht durch Zurücksenden in einen gregorianischen verwandeln kann. Kontoexporte und Importe, die API und die über MCP verbundenen Assistenten behalten den Kalender ebenfalls, und drei neue Endpunkte lassen Apps die Kalender, die Monate eines Jahres und die Tage auflisten, auf die ein Datum fällt.

**Es liest sich in deiner Sprache natürlich.** Die Kalendernamen und Monate sind übersetzt, und das Bedienelement wird auf Arabisch und in anderen Sprachen, die von rechts nach links geschrieben werden, von rechts nach links angeordnet.

![Derselbe Bereich Persönliche Angaben auf Arabisch, von rechts nach links angeordnet, mit gewähltem chinesischem Kalender](/assets/images/blog/2026-12-18-birthdays-in-other-calendars-rtl.webp "Dasselbe Bedienelement auf Arabisch, von rechts nach links angeordnet.")

## Was du im Kopf behalten solltest

- **Ein hebräischer oder islamischer Tag beginnt bei Sonnenuntergang.** Monica nennt den gregorianischen Tag, den das Datum bei Tageslicht abdeckt, sodass eine Feier, die am Vorabend beginnt, am Abend davor anfängt.
- **Islamische Monate beginnen oft, wenn der Neumond gesichtet wird**, was davon abhängt, wo du bist. Die beiden islamischen Kalender in Monica sind im Voraus berechnet, sodass eine Gemeinschaft, die auf den Mond wartet, ein bis zwei Tage abweichen kann. Wähle den, dem deine Familie folgt. Im Zweifel ist Umm al-Qura der am weitesten verbreitete.
- **Daten, die nur einmal vorkommen, bleiben gregorianisch**, etwa das Datum eines Lebensereignisses.
- **Erinnerungen zu diesen Daten kommen einmal oder jedes Jahr.** Wöchentliche und monatliche Erinnerungen werden dafür nicht angeboten.
- **Wer in zwei Kalendern feiert**, kann das zweite Datum in einem anderen Datumsfeld festhalten, jedes mit seiner eigenen Erinnerung.
