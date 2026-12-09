---
title: 'Du kannst jetzt alle in einem Tresor nach Rhythmus sortieren, auf einem Board'
slug: keep-in-touch-board
date: 2026-12-09
author: 'Regis Freyd'
description: 'Ein Board „In Kontakt bleiben“ in jedem Tresor, mit einer Spalte für jeden Rhythmus und einer für die Personen, bei denen du dich noch nicht entschieden hast. Zieh eine Karte, und Monica weiß, wie oft du dich wieder melden möchtest.'
category: feature
icon: grip
screenshot:
  src: /assets/images/blog/2026-12-09-keep-in-touch-board-preview.webp
  alt: 'Das Board In Kontakt bleiben des Tresors Persönlich: zuerst Noch nicht festgelegt, mit den Personen ohne Rhythmus, dann Mike Hannigan unter Jede Woche, noch niemand unter Alle zwei Wochen, Joey Tribbiani um 7 Tage überfällig und Rachel Green unter Jeden Monat sowie Phoebe Buffay unter Alle drei Monate'
  caption: 'Alle in deinem Tresor, danach sortiert, wie oft du dich wieder melden möchtest.'
pullRequest: 8171
docs: https://my.monicahq.com/docs/en/relationships-and-life-events/keep-in-touch
related: [keep-in-touch]
---
Monica kann seit Kurzem [vorschlagen, wann du dich bei jemandem wieder melden könntest](/de/blog/keep-in-touch/). Du wählst, wie oft du eine Person sehen möchtest, und Monica zählt ab dem letzten Kontakt.

Es gab nur einen Haken. Diesen Rhythmus hast du auf der Seite jeder Person gewählt, eine Person nach der anderen. Für die drei Freunde, an die du zuerst denkst, ist das in Ordnung. Für einen ganzen Tresor bedeutet es, zwanzig Seiten zu öffnen, und nichts zeigte dir, bei wem du dich noch nicht entschieden hattest. Ursula, Richard und Frank Jr. kamen schlicht nicht vor.

Jetzt hat jeder Tresor ein Board **In Kontakt bleiben**. Es hat eine Spalte für jeden Rhythmus, von jeder Woche bis zu jedem Jahr, und eine Spalte namens **Noch nicht festgelegt**, in der alle anderen warten. Verschiebe eine Karte von einer Spalte in eine andere, und diese Person hat einen Rhythmus. So kannst du einen ganzen Tresor in einem Zug sortieren und auf einen Blick sehen, mit wem du in Kontakt bleibst und wie oft.

Das Board verlangt nicht, dass du jedem einen Rhythmus gibst. Jemanden in **Noch nicht festgelegt** zu lassen, ist eine völlig gute Antwort: Monica schlägt dann nichts für diese Person vor. Eine Karte ist ein Mensch, keine Aufgabe, die du abhaken musst.

## So sortierst du alle nach Rhythmus

1. Öffne deinen Tresor. Wähle in der Seitenleiste **In Kontakt bleiben**, direkt über **Personen**. Wenn du dich in der Ansicht „In Kontakt bleiben“ des Dashboards befindest, führt **Nach Rhythmus ansehen** an dieselbe Stelle.

   ![Die Seitenleiste des Tresors Persönlich, mit ausgewähltem In Kontakt bleiben direkt über Personen, unter der Überschrift Personen](/assets/images/blog/2026-12-09-keep-in-touch-board-sidebar.webp "In Kontakt bleiben steht direkt über Personen.")

2. Finde die Person, der du einen Rhythmus geben möchtest. Alle ohne Rhythmus stehen in **Noch nicht festgelegt**, der ersten Spalte. Um jemanden schnell zu finden, gib unter **Personen filtern** einen Teil des Namens oder Spitznamens ein.

3. Zieh ihre Karte in die gewünschte Spalte, zum Beispiel **Alle zwei Wochen**. Ohne Maus oder auf einem Telefon wähle stattdessen den Pfeil auf ihrer Karte und dann unter **Verschieben nach** den Rhythmus.

   ![Die Karte von Ross Geller in Noch nicht festgelegt, letzter Kontakt vor 11 Tagen, mit geöffnetem Menü auf einem Telefon unter Verschieben nach, das Noch nicht festgelegt, Jede Woche, Alle zwei Wochen, Jeden Monat, Alle drei Monate, Alle sechs Monate, Jedes Jahr und Ein anderer Rhythmus, auf der Seite der Person auflistet](/assets/images/blog/2026-12-09-keep-in-touch-board-move.webp "Keine Maus nötig: Jede Karte hat ihr eigenes Menü.")

4. Die Zeile über dem Board sagt, was sich geändert hat und wann die Person als Nächstes vorgeschlagen wird. Wenn du die falsche Karte verschoben hast, wähle **Rückgängig**, und alles ist wieder wie vorher.

   ![Das Board, nachdem Ross Geller verschoben wurde, mit der Zeile darüber, die Ross Geller: Alle zwei Wochen. Nächster Vorschlag in 3 Tagen lautet, daneben die Schaltfläche Rückgängig, und seiner Karte jetzt unter Alle zwei Wochen](/assets/images/blog/2026-12-09-keep-in-touch-board-moved.webp "Monica sagt, was sich geändert hat, und Rückgängig ist gleich daneben.")

Mehr ist es nicht. Von nun an wird Ross vorgeschlagen wie alle, für die du den Rhythmus auf ihrer Seite gewählt hast: im Dashboard, in der E-Mail, wenn du sie angefordert hast, und auf seiner Seite.

## Was ein Verschieben bewirkt

- **Ein Verschieben behält, was du schon festgehalten hast.** Der Tag des letzten Kontakts bleibt gleich, und der nächste Zeitpunkt wird von ihm aus mit dem neuen Rhythmus neu berechnet.
- **Ein Verschieben beendet ein Zurückstellen.** Wenn du Rachel zurückgestellt hattest, wird sie nach dem Verschieben in einen anderen Rhythmus wieder nach dem neuen Zeitplan vorgeschlagen.
- **Wenn du jemanden nach Noch nicht festgelegt verschiebst, wird In Kontakt bleiben für diese Person ausgeschaltet.** Monica fragt vorher nach. Ihre Lebensereignisse und der letzte Kontakt bleiben, wie sie sind.
- **Ein anderer Rhythmus** nimmt die Personen auf, mit denen du in einer eigenen Anzahl von Tagen in Kontakt bleibst, zum Beispiel alle 10 Tage. Er nimmt keine Karten an: Eine Anzahl von Tagen wählst du auf der Seite der Person, und das Menü der Karte führt dorthin.
- **Auf einem Telefon** zeigen die Schaltflächen über dem Board jeweils eine Spalte, und der Filter schränkt alle Spalten gleichzeitig ein.

Dein eigener Kontakt steht nicht auf dem Board, ebenso wenig archivierte oder unvollständige Kontakte, aus denselben Gründen, aus denen sie keinen Rhythmus haben können.

Die Werkzeuge, die du über die API oder den MCP-Server mit Monica verbindest, können das Board ebenfalls lesen: Sie können die Personen in einer Spalte auflisten und sagen, wie viele Personen jede Spalte enthält.
