---
title: 'Vous pouvez désormais écrire un anniversaire dans le calendrier chinois, coréen, hébraïque, islamique ou persan'
slug: birthdays-in-other-calendars
date: 2026-12-18
author: 'Regis Freyd'
description: 'Gardez un anniversaire ou une commémoration dans le calendrier où on la célèbre. Monica calcule chaque année le jour grégorien où elle tombe, et vous le rappelle ce jour-là.'
category: feature
icon: calendar
screenshot:
  src: /assets/images/blog/2026-12-18-birthdays-in-other-calendars-preview.webp
  alt: 'La section Informations personnelles en mode édition, avec l’anniversaire réglé sur l’année 1969, troisième mois, jour 6, la liste Calendrier sur Calendrier chinois, et la ligne Next on 12/04/2027 sous la date'
  caption: 'Choisissez le calendrier, écrivez la date comme le fait votre famille, et Monica vous indique le prochain jour où elle tombe.'
pullRequest: 8321
docs: https://my.monicahq.com/docs/en/people/keep-a-date-in-another-calendar
related: [smart-lists]
---
Beaucoup de gens fêtent leur anniversaire un jour d’un autre calendrier. Disons que la famille de Monica Geller fête le sien à la chinoise : le sixième jour du troisième mois. Dans le calendrier grégorien, ce jour bouge chaque année. Il tombait en avril cette année, il tombera le 12 avril l’an prochain, et un autre jour l’année suivante.

Jusqu’ici, Monica ne pouvait garder qu’une date grégorienne. Vous aviez donc deux mauvaises options. Écrire le jour grégorien de sa naissance, et Monica vous rappelait le mauvais jour chaque année. Ou chercher chaque année le bon jour dans une table de conversion, modifier l’anniversaire à la main, et espérer ne pas l’oublier. Il en allait de même pour un anniversaire hébraïque, la commémoration d’un décès dans le calendrier hébraïque, un anniversaire hégirien ou un anniversaire persan.

## Pourquoi nous l’avons créé

C’est l’une des fonctionnalités les plus demandées depuis le plus longtemps. Les demandes revenaient sans cesse, de familles qui fêtent l’anniversaire lunaire d’une grand-mère, de personnes qui vivent avec le calendrier grégorien au travail et le calendrier hégirien ou hébraïque à la maison, et de personnes en Iran et en Afghanistan, où le calendrier persan est celui du quotidien.

Monica existe pour vous aider à vous souvenir de ce qui compte chez les gens que vous aimez. Un anniversaire retenu le mauvais jour n’est pas retenu. Si votre famille garde une date dans son propre calendrier, Monica doit la garder ainsi aussi.

## Comment écrire une date dans un autre calendrier

1. Ouvrez votre coffre. Sur son tableau de bord, choisissez **Personnes** dans la barre latérale.

2. Ouvrez la personne dont vous voulez modifier l’anniversaire, par exemple Monica Geller.

3. Dans **Informations personnelles**, choisissez **Éditer**.

4. Sous **Anniversaire**, choisissez **Utiliser un autre calendrier**, puis sélectionnez le calendrier dans la liste **Calendrier**, par exemple **Calendrier chinois**.

5. Saisissez l’année comme ce calendrier la numérote, puis choisissez le mois et le jour. Si vous ne connaissez pas l’année, cochez **Je ne connais pas l’année** : le mois et le jour suffisent. La ligne sous la date indique quand elle tombe la prochaine fois.

6. Choisissez **Enregistrer cette section**.

   ![L’en-tête de la page de Monica Geller, indiquant Birthday, Day 6 of the third month, 1969 (Chinese calendar), next on 12/04/2027, et 57 years old sous son nom](/assets/images/blog/2026-12-18-birthdays-in-other-calendars-header.webp "La page affiche la date telle que vous l’avez écrite, son calendrier, et le prochain jour où elle tombe.")

Cela fonctionne pour toute date qui revient chaque année : un anniversaire de mariage, ou tout champ de date récurrent de vos modèles. Pour revenir en arrière, choisissez **Calendrier grégorien** dans la même liste. Une date déjà saisie garde son jour quand vous changez son calendrier.

## Pourquoi cela fonctionne bien dans Monica

**Six calendriers, calculés par Monica elle-même.**

| Calendrier | Utilisé pour | Années couvertes par Monica |
| --- | --- | --- |
| Calendrier chinois | Nouvel An lunaire, anniversaires et fêtes chinoises | 1901 à 2099 |
| Calendrier coréen | Seollal, Chuseok, anniversaires coréens | 1900 à 2049 |
| Calendrier hébraïque | Anniversaires juifs, anniversaires de bar et bat mitzvah, yahrzeits | 5660 à 5861 |
| Calendrier islamique (civil) | Dates islamiques calculées selon une règle fixe | 1317 à 1524 |
| Calendrier islamique (Oumm al-Qura) | Le calendrier que publie l’Arabie saoudite | 1365 à 1500 |
| Calendrier persan | Anniversaires iraniens et afghans, Nowruz | 1278 à 1479 |

Monica calcule les jours à partir des tables que publient les autorités de chaque calendrier, comme le Hong Kong Observatory pour le calendrier chinois. Elle ne consulte jamais de service extérieur, si bien que personne d’autre n’apprend de qui vous gardez l’anniversaire.

**Les rappels arrivent le bon jour, chaque année.** Un rappel sur une date d’un autre calendrier arrive le jour grégorien où la date tombe cette année-là, et son e-mail donne la date dans les deux calendriers. Il peut arriver une seule fois, ou chaque année.

**Les jours qui n’existent pas chaque année sont traités comme le fait chaque calendrier.** Un anniversaire chinois ou coréen tombant dans un mois intercalaire revient, les années sans mois intercalaire, dans le mois ordinaire du même nom. Une date hébraïque en Adar suit Adar I ou Adar II lors d’une année bissextile. Un 30e jour tombe le 29 dans un mois qui n’a que 29 jours.

**L’âge reste juste.** L’âge affiché sous un nom compte toujours des années grégoriennes, pour correspondre aux papiers d’identité. La ligne qui annonce un anniversaire compte les années dans le calendrier propre à la date, et le précise, car une année lunaire est plus courte : une personne née le 1er ramadan 1414 a 32 ans, et aura 34 années hégiriennes à son prochain anniversaire.

**Les listes intelligentes trouvent aussi ces dates.** Une liste intelligente des personnes dont l’anniversaire est aujourd’hui, ce mois-ci ou dans les prochains jours inclut celles dont la date est écrite dans un autre calendrier.

**Le calendrier va partout où vont vos données.** Le calendrier de votre téléphone affiche l’anniversaire le bon jour chaque année. Le carnet d’adresses de votre téléphone reçoit la date grégorienne qu’il comprend, tandis que Monica garde l’original, si bien qu’un téléphone ne peut pas transformer un anniversaire lunaire en anniversaire grégorien en le renvoyant. Les exports et imports de compte, l’API et les assistants connectés par MCP conservent aussi le calendrier, et trois nouveaux points d’accès permettent aux applications de lister les calendriers, les mois d’une année et les jours où revient une date.

**Cela se lit naturellement dans votre langue.** Les noms des calendriers et des mois sont traduits, et le contrôle s’affiche de droite à gauche en arabe et dans les autres langues écrites de droite à gauche.

![La même section Informations personnelles en arabe, affichée de droite à gauche, avec le calendrier chinois choisi](/assets/images/blog/2026-12-18-birthdays-in-other-calendars-rtl.webp "Le même contrôle en arabe, affiché de droite à gauche.")

## Ce qu’il faut garder en tête

- **Un jour hébraïque ou islamique commence au coucher du soleil.** Monica donne le jour grégorien que la date couvre en plein jour, si bien qu’une célébration qui commence la veille au soir débute la veille au soir.
- **Les mois islamiques commencent souvent à l’observation de la nouvelle lune**, ce qui dépend de l’endroit où vous êtes. Les deux calendriers islamiques de Monica sont calculés à l’avance, si bien qu’une communauté qui attend la lune peut avoir un ou deux jours d’écart. Choisissez celui que suit votre famille. Dans le doute, Umm al-Qura est le plus largement publié.
- **Les dates qui n’arrivent qu’une fois restent grégoriennes**, comme la date d’un événement de vie.
- **Les rappels sur ces dates arrivent une fois ou chaque année.** Les rappels hebdomadaires et mensuels ne sont pas proposés pour elles.
- **Une personne qui fête dans deux calendriers** peut avoir la seconde date dans un autre champ de date, chacun avec son propre rappel.
