---
title: 'Open source moet opener worden in het tijdperk van AI'
slug: open-source-should-be-more-open
date: 2027-01-01
author: 'Regis Freyd'
description: 'Sommige projecten sluiten externe pull requests of beperken ze, vanwege door AI gegenereerde code. Wij vinden dat indruisen tegen de filosofie van open source, en dit is wat we bij Monica in plaats daarvan gaan doen.'
card:
  description: 'Externe pull requests sluiten gaat tegen de filosofie van open source in. Dit doen wij in plaats daarvan.'
---
Nu bijdragen aan open source makkelijker is dan ooit, maken sommige projecten het juist moeilijker dan ooit om bij te dragen.

In de open-sourcewereld is op dit moment een trend gaande: externe pull requests sluiten of sterk beperken wie ze mag indienen. In 2026 hebben we daar flink wat voorbeelden van gezien:

- [tldraw](https://github.com/tldraw/tldraw/issues/7695) begon in januari 2026 externe pull requests automatisch te sluiten om de toestroom van door AI gegenereerde code aan te kunnen, terwijl issues en discussies open bleven.
- [Ladybird](https://github.com/LadybirdBrowser/ladybird/blob/master/CONTRIBUTING.md) stopte helemaal met het accepteren van externe pull requests en beperkte alle codewijzigingen tot de maintainers van het project.
- [Ghostty](https://github.com/ghostty-org/ghostty/blob/main/CONTRIBUTING.md) voerde een borgstellingssysteem in, waarbij nieuwe bijdragers door een maintainer goedgekeurd moeten worden voordat ze pull requests mogen indienen.
- [OpenAI's Codex](https://github.com/openai/codex/blob/main/docs/contributing.md) stopte, enigszins ironisch, ook met het accepteren van externe codebijdragen en moedigt de gemeenschap aan om in plaats daarvan via issues bij te dragen.
- [Godot](https://godotengine.org/article/contribution-policy-2026/) kondigde in juni 2026 aan dat het substantiële door AI gegenereerde code zou verbieden en dat nieuwe bijdragers met drie of minder gemergede PR's geen nieuwe functies of grote refactorings meer mogen indienen zonder voorafgaande goedkeuring van een maintainer.
- [curl](https://daniel.haxx.se/blog/2026/01/26/the-end-of-the-curl-bug-bounty/) sloot externe PR's weliswaar niet, maar beëindigde in januari 2026 het betaalde bug bounty-programma en verbant mensen die content van lage kwaliteit indienen die door AI is gegenereerd.

Ik begrijp waarom maintainers van projecten dit doen. In deze nieuwe wereld van agents is het makkelijker dan ooit om code in te dienen bij een project waar je van houdt. We hebben het gezien in [onze eigen repository](https://github.com/monicahq/monica/pulls): in de afgelopen weken zijn we van een paar PR's per week naar tientallen per dag gegaan.

Persoonlijk vind ik dat geweldig. Het laat zien hoe gepassioneerd de gemeenschap is over het project. Het is tenslotte hun project.

Natuurlijk zijn niet alle bijdragen goed. Sommige mensen dienen code in die ze zelf niet eens begrijpen. Het kost iemand een paar minuten om met een agent een PR te genereren, maar een maintainer kan er uren aan kwijt zijn om die te beoordelen. En zodra de code gemerged is, moet de maintainer haar nog jarenlang onderhouden. Voor mensen die in hun vrije tijd open source-projecten onderhouden is dit een zeer reëel probleem.

Ik weet dat het maintainers zwaar belast. Bij elke PR moeten we controleren dat er geen onnodige complexiteit, beveiligingsproblemen, bugs enzovoort in sluipen. Maar er is ook goed nieuws: je kunt je agents ook op dit probleem zetten.

We zitten in een situatie waarin we een soort software factory moeten inrichten om dit proces te automatiseren. Op dit moment kost het Alexis en mij veel tijd om alles te beoordelen. Maar het is zo'n fijn probleem om te hebben. De meeste open source-projecten zouden er alles voor geven om zo'n gepassioneerd publiek te hebben.

Ik geloof dat het sluiten van externe pull requests indruist tegen de hele filosofie van open source. Sommige puristen zouden zeggen dat open source draait om de mogelijkheid om de broncode te lezen. Dat is natuurlijk zo. Maar het is niet alleen dat. De hele OSS-wereld is gebouwd rond mensen die bijdragen. Dat is het mooie van je code publiceren voor de hele wereld.

Het geeft zoveel trots om te weten dat je hebt bijgedragen aan een klein onderdeel van software die je mooi vindt. Een issue schrijven geeft niet datzelfde gevoel van eigenaarschap. Het sluiten van externe PR's neemt dat gevoel van eigenaarschap weg. Als je alleen issues accepteert, wordt je project een kerkhof van ideeën.

Bovendien betekent het accepteren van externe pull requests niet dat je ze ook moet mergen. Je kunt nog steeds uiterst veeleisend zijn over de kwaliteit van de code die in je project terechtkomt. Je kunt een PR weigeren omdat hij niet past bij je project. Dat is volkomen prima. Bijdragen open houden betekent niet dat je je standaarden verlaagt.

Ik denk dat het beter is om de gemeenschap duidelijk uit te leggen waar het project over gaat, wat de filosofie is, wat de regels zijn en wat je nooit zult doen, zodat de gemeenschap begrijpt welke kant het project op gaat. Dat helpt de gemeenschap te begrijpen hoe ze kan bijdragen.

Daarna kun je ook duidelijk je roadmap communiceren en vooraf een aantal belangrijke issues klaarzetten (issues = specs in dit geval). Als je project goede genoeg skills heeft en een degelijk genoeg designsysteem, kunnen bijdragers zelf aan die grote issues werken.

Ik denk ook dat de rol van een open source-maintainer de komende jaren flink gaat veranderen. Tot voor kort was een van de grootste problemen van een open source-project het vinden van mensen die de tijd en de technische kennis hadden om code te schrijven. Morgen zal code schrijven waarschijnlijk het makkelijkste onderdeel van het onderhouden van een project zijn.

Als maintainers zullen we meer tijd moeten besteden aan nadenken over wat we willen bouwen, waarom we het willen bouwen, hoe we willen dat dingen samenwerken en wat we niet in ons project willen. We zullen ook meer tijd moeten besteden aan het bouwen van de tools waarmee de gemeenschap kan bijdragen zonder dat de kwaliteit van het project eronder lijdt.

En ik denk dat dat een veel interessanter probleem is om op te lossen dan uitzoeken hoe we al die code zelf schrijven.

Bij [Monica](/nl/) willen we dit in januari gaan doen. Het kost wat tijd om deze ideeën om te zetten in een concrete roadmap en concrete issues, maar zo zien wij de wereld van morgen voor open source-projecten.

Het hele idee is om mensen over de hele wereld in staat te stellen mee te bouwen aan software die waarde toevoegt aan de wereld. Mensen willen helpen. Laat ze hun tokens, tijd en aandacht aan jouw ideeën besteden.
