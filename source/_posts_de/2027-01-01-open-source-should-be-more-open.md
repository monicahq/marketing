---
title: 'Open Source sollte im Zeitalter der KI offener sein'
slug: open-source-should-be-more-open
date: 2027-01-01
author: 'Regis Freyd'
description: 'Einige Projekte schließen oder beschränken externe Pull Requests mittlerweile wegen KI-generiertem Code. Wir glauben, dass das der Philosophie von Open Source widerspricht, und hier steht, was wir bei Monica stattdessen tun werden.'
card:
  description: 'Externe Pull Requests zu schließen widerspricht dem Geist von Open Source. Das tun wir stattdessen.'
---
In einer Zeit, in der es noch nie so einfach war, zu Open Source beizutragen, machen einige Projekte es schwerer denn je.

Derzeit gibt es in der Open-Source-Welt einen Trend: externe Pull Requests zu schließen oder stark einzuschränken, wer sie einreichen darf. Wir haben 2026 einige Beispiele dafür gesehen:

- [tldraw](https://github.com/tldraw/tldraw/issues/7695) hat im Januar 2026 begonnen, externe Pull Requests automatisch zu schließen, um mit dem Zustrom von KI-generiertem Code fertigzuwerden, hält Issues und Diskussionen aber weiterhin offen.
- [Ladybird](https://github.com/LadybirdBrowser/ladybird/blob/master/CONTRIBUTING.md) nimmt überhaupt keine externen Pull Requests mehr an und beschränkt alle Codeänderungen auf die Maintainer des Projekts.
- [Ghostty](https://github.com/ghostty-org/ghostty/blob/main/CONTRIBUTING.md) hat ein Fürsprache-System eingeführt: Neue Contributor müssen von einem Maintainer freigegeben werden, bevor sie Pull Requests einreichen können.
- [OpenAI's Codex](https://github.com/openai/codex/blob/main/docs/contributing.md) nimmt, durchaus ironisch, ebenfalls keine externen Code-Beiträge mehr an und ermutigt die Community stattdessen, über Issues beizutragen.
- [Godot](https://godotengine.org/article/contribution-policy-2026/) hat im Juni 2026 angekündigt, umfangreichen KI-generierten Code zu verbieten und neuen Contributorn mit höchstens drei gemergten PRs das Einreichen neuer Features oder großer Refactorings ohne vorherige Zustimmung eines Maintainers zu untersagen.
- [curl](https://daniel.haxx.se/blog/2026/01/26/the-end-of-the-curl-bug-bounty/) hat zwar externe PRs nicht geschlossen, aber im Januar 2026 sein bezahltes Bug-Bounty-Programm beendet und sperrt Personen, die minderwertige KI-generierte Inhalte einreichen.

Ich verstehe, warum die Maintainer dieser Projekte so handeln. In dieser neuen Welt der Agenten war es noch nie so einfach, Code zu einem Projekt beizusteuern, das man liebt. Wir haben das in [unserem eigenen Repository](https://github.com/monicahq/monica/pulls) erlebt: In den letzten Wochen sind wir von ein paar PRs pro Woche auf Dutzende pro Tag gekommen.

Ich persönlich finde das großartig. Es zeigt, wie leidenschaftlich die Community für das Projekt brennt. Es ist ohnehin ihr Projekt.

Natürlich sind nicht alle Beiträge gut. Manche Leute reichen Code ein, den sie selbst nicht einmal verstehen. Es dauert nur ein paar Minuten, mit einem Agenten einen PR zu erzeugen, aber ein Maintainer kann Stunden brauchen, ihn zu prüfen. Und sobald der Code gemergt ist, muss der Maintainer ihn noch jahrelang pflegen. Für Menschen, die Open-Source-Projekte in ihrer Freizeit betreuen, ist das ein ganz reales Problem.

Ich weiß, dass das den Maintainern eine große Last aufbürdet. Bei jedem PR müssen wir sicherstellen, dass er keine unnötige Komplexität, keine Sicherheitslücken, keine Bugs und so weiter einführt. Aber es gibt gute Nachrichten: Sie können Ihre Agenten ebenfalls auf dieses Problem ansetzen.

Wir befinden uns in einer Situation, in der wir eine Art Software Factory aufbauen müssen, um diesen Prozess zu automatisieren. Im Moment kostet es Alexis und mich viel Zeit, alles zu prüfen. Aber es ist ein so schönes Problem. Die meisten Open-Source-Projekte würden viel dafür geben, ein so leidenschaftliches Publikum zu haben.

Ich glaube, dass das Schließen externer Pull Requests der gesamten Philosophie von Open Source widerspricht. Manche Puristen würden sagen, bei Open Source gehe es darum, den Quellcode lesen zu können. Natürlich tut es das. Aber nicht nur. Die gesamte Open-Source-Welt wurde um Menschen herum aufgebaut, die beitragen. Das ist das Schöne daran, seinen Code für alle sichtbar zu veröffentlichen.

Es ist ein großer Stolz, zu wissen, dass man einen kleinen Teil einer Software mitgestaltet hat, die man mag. Ein Issue zu schreiben vermittelt nicht dasselbe Gefühl von Mitverantwortung. Das Schließen externer PRs nimmt dieses Gefühl. Wenn Sie nur Issues annehmen, wird Ihr Projekt zu einem Friedhof der Ideen.

Außerdem bedeutet die Annahme externer Pull Requests nicht, dass Sie sie auch mergen müssen. Sie können weiterhin extrem hohe Ansprüche an die Qualität des Codes stellen, der in Ihr Projekt gelangt. Sie können einen PR ablehnen, weil er für Ihr Projekt keinen Sinn ergibt. Das ist völlig in Ordnung. Beiträge offen zu halten bedeutet nicht, die eigenen Standards zu senken.

Ich halte es für besser, der Community klar zu erklären, worum es im Projekt geht, was seine Philosophie ist, welche Regeln gelten und was Sie niemals tun werden, damit die Community versteht, wohin sich das Projekt entwickelt. Das hilft ihr zu verstehen, wie sie beitragen kann.

Außerdem können Sie Ihre Roadmap klar kommunizieren und einige wichtige Issues im Voraus vorbereiten (Issues = Spezifikationen). Wenn Ihr Projekt über gute Skills und ein ordentliches Design-System verfügt, können Contributor diese großen Issues selbst bearbeiten.

Ich glaube auch, dass sich die Rolle eines Open-Source-Maintainers in den kommenden Jahren stark verändern wird. Bis vor Kurzem war eines der größten Probleme eines Open-Source-Projekts, Menschen zu finden, die die Zeit und das technische Wissen hatten, Code zu schreiben. Morgen wird das Schreiben von Code wahrscheinlich der einfachste Teil der Pflege eines Projekts sein.

Als Maintainer werden wir mehr Zeit darauf verwenden müssen, darüber nachzudenken, was wir bauen wollen, warum wir es bauen wollen, wie die Dinge zusammenspielen sollen und was wir in unserem Projekt nicht wollen. Wir werden auch mehr Zeit darauf verwenden müssen, die Werkzeuge zu bauen, mit denen die Community beitragen kann, ohne dass die Qualität des Projekts leidet.

Und ich denke, das ist ein viel interessanteres Problem als die Frage, wie wir den gesamten Code selbst schreiben.

Bei [Monica](/de/) wollen wir genau das im Januar tun. Es wird etwas Zeit brauchen, diese Ideen in eine konkrete Roadmap und konkrete Issues zu überführen, aber so sehen wir die Welt von morgen für Open-Source-Projekte.

Die ganze Idee ist, Menschen auf der ganzen Welt zu befähigen, Software mitzubauen, die der Welt einen Mehrwert bringt. Die Leute wollen helfen. Lassen Sie sie ihre Tokens, ihre Zeit und ihre Aufmerksamkeit in Ihre Ideen investieren.
