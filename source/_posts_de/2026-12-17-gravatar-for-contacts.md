---
title: 'Du kannst jetzt das Gravatar von Kontakten ohne Foto anzeigen'
slug: gravatar-for-contacts
date: 2026-12-17
author: 'Regis Freyd'
description: 'Schalte eine einzige Einstellung ein, und eine Person ohne Foto zeigt das Bild, das sie auf gravatar.com gewählt hat, statt ihrer Initialen. Sie ist aus, bis du sie einschaltest, und Gravatar erfährt nie, wer hinsieht.'
category: feature
icon: profile
screenshot:
  src: /assets/images/blog/2026-12-17-gravatar-for-contacts-preview.webp
  alt: 'Der Bildschirm Einstellungen, mit Links auf Lesbare Namen gestellt, darunter Gravatar für Kontakte ohne Foto verwenden mit Beschreibung, Hilfe-Schaltfläche und eingeschaltetem Schalter'
  caption: 'Ein Schalter in Einstellungen, direkt unter Links.'
pullRequest: 8308
docs: https://my.monicahq.com/docs/en/your-account-and-security/preferences
---
Bisher erschien eine Person, der du kein Foto gegeben hattest, immer mit ihren Initialen. Rachel Green war ein RG in einem grauen Kreis, in der Liste, auf ihrer Seite, in der Suche und auf dem Dashboard, obwohl Rachel schon vor langer Zeit ein Bild von sich für ihre E-Mail-Adresse gewählt hatte.

Viele Menschen haben dieses Bild bereits. Es liegt bei [Gravatar](https://gravatar.com), einem kostenlosen Dienst, bei dem man einer E-Mail-Adresse ein Bild zuordnet, und viele Websites nutzen es, um neben einem Namen ein Gesicht zu zeigen. Monica kann das jetzt auch. Schalte eine einzige Einstellung ein, und ein Kontakt ohne Foto zeigt das Bild, das er auf Gravatar gewählt hat, überall dort, wo Monica ihn darstellt. Eine Person ohne Gravatar behält ihre Initialen.

Drei Dinge bleiben, wie sie waren:

- **Ein Foto, das du hochlädst, hat immer Vorrang.** Das Einschalten der Einstellung ersetzt nie ein Bild, das du gewählt hast.
- **Sie ist aus, bis du sie einschaltest.** Für dich ändert sich nichts, solange du es nicht willst.
- **Gravatar erfährt nie, wer hinsieht.** Monica fragt Gravatar selbst, von ihrem eigenen Server aus und nicht von deinem Browser. Gravatar erhält eine verschlüsselte Form der E-Mail-Adresse, die es nicht in die Adresse zurückverwandeln kann. Die Adresse selbst, der Name der Person, dein Name und deine IP-Adresse gelangen nie zu Gravatar.

## So zeigst du das Gravatar deiner Kontakte an

1. Öffne deinen Tresor. Öffne auf seinem Dashboard dein Kontomenü, das mit deinen Initialen oben rechts.

   ![Die obere Leiste des Dashboards, mit der Glocke, der Schaltfläche für das Design und dem Kontomenü mit den Initialen MG](/assets/images/blog/2026-12-17-gravatar-for-contacts-topbar.webp "Dein Kontomenü steht am Ende der oberen Leiste.")

2. Wähle **Kontoeinstellungen**.

3. Wähle in der Seitenleiste unter **Sie** den Eintrag **Einstellungen**.

   ![Die Seitenleiste der Einstellungen, mit Einstellungen ausgewählt zwischen Sicherheit und Zugriff und Benachrichtigungen](/assets/images/blog/2026-12-17-gravatar-for-contacts-sidebar.webp "Einstellungen steht in der ersten Gruppe der Seitenleiste.")

4. Schalte unter **Links** die Option **Gravatar für Kontakte ohne Foto verwenden** ein. Die Einstellung wird gespeichert, sobald du den Schalter umlegst, und folgt dir auf jedes Gerät, auf dem du dich anmeldest. Das **?** neben dem Schalter erklärt, was Gravatar ist.

Gehe zurück zu deinem Tresor. Alle, die ein Bild bei Gravatar haben, zeigen es jetzt statt ihrer Initialen, in Listen, auf ihrer Seite, in der Suche und auf dem Dashboard.

## Was die Einstellung bewirkt

- **Monica probiert jede Adresse aus.** Hat Rachel mehrere E-Mail-Adressen, probiert Monica sie in der Reihenfolge, in der ihre Seite sie zeigt, und nimmt die erste, die ein Bild hat.
- **Eine sensible Adresse wird nie gesendet.** Eine E-Mail-Adresse, die du als sensibel markiert hast, geht nicht an Gravatar, was auch immer die Einstellung sagt.
- **Seiten warten nie auf Gravatar.** Eine Seite zeigt sofort die Initialen, und das Bild tritt an ihre Stelle, sobald es eintrifft, sodass eine lange Liste so schnell lädt wie zuvor.
- **Monica merkt sich die Antwort bis zu einer Woche**, sodass Gravatar nur selten gefragt wird.
- **Das Bild wird nur angezeigt.** Es wird nicht als Foto der Person gespeichert und ist weder Teil eines Exports noch dessen, was dein Telefon synchronisiert.

## Für die Werkzeuge, die du mit Monica verbindest

Die Einstellung kann über die API gelesen und geändert werden, und von einem Assistenten über zwei neue Werkzeuge des MCP-Servers, eines zum Lesen deines Kontos und eines zum Aktualisieren deiner Einstellungen.

Eine Änderung an der API braucht eine Warnung. Das Abrufen des Bildes eines Kontakts antwortet jetzt immer mit einem Bild: seinem Foto, sonst seinem Gravatar, sonst seinen als SVG gezeichneten Initialen. Es antwortet nicht mehr mit 404 bei einem Kontakt ohne Foto, und ein Header `X-Avatar-Source` sagt, welches der drei du erhalten hast. Jeder Kontakt, den die API zurückgibt, trägt außerdem `avatar_url`, die Adresse dieses Bildes. Wenn deine Integration ein 404 als „kein Foto“ behandelt hat, braucht sie eine kleine Anpassung.
