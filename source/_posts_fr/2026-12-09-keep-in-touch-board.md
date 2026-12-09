---
title: 'Vous pouvez désormais classer tout le monde dans un coffre par rythme, sur un seul tableau'
slug: keep-in-touch-board
date: 2026-12-09
author: 'Regis Freyd'
description: 'Un tableau Garder le contact dans chaque coffre, avec une colonne par rythme et une pour les personnes sur lesquelles vous n’avez pas encore décidé. Glissez une carte, et Monica sait à quelle fréquence vous voulez reprendre contact.'
category: feature
icon: grip
screenshot:
  src: /assets/images/blog/2026-12-09-keep-in-touch-board-preview.webp
  alt: 'Le tableau Garder le contact du coffre Personnel : Pas encore décidé en premier, avec les personnes sans rythme, puis Mike Hannigan sous Chaque semaine, personne pour l’instant sous Toutes les deux semaines, Joey Tribbiani en retard de 7 jours et Rachel Green sous Chaque mois, et Phoebe Buffay sous Tous les trois mois'
  caption: 'Tout le monde dans le coffre, classé selon la fréquence à laquelle vous voulez reprendre contact.'
pullRequest: 8171
docs: https://my.monicahq.com/docs/en/relationships-and-life-events/keep-in-touch
related: [keep-in-touch]
---
Monica a récemment appris à [suggérer quand reprendre contact avec quelqu’un](/fr/blog/keep-in-touch/). Vous choisissez à quelle fréquence vous aimeriez voir une personne, et Monica compte à partir de la dernière fois que vous avez été en contact.

Il y avait un hic. Vous choisissiez ce rythme depuis la page de chaque personne, une personne à la fois. Pour les trois amis auxquels vous pensez en premier, ce n’est pas un problème. Pour un coffre entier, cela veut dire ouvrir vingt pages, et rien ne vous disait pour qui vous n’aviez pas encore décidé. Ursula, Richard et Frank Jr. n’apparaissaient tout simplement pas.

Désormais, chaque coffre a un tableau **Garder le contact**. Il comporte une colonne par rythme, de chaque semaine à chaque année, et une colonne nommée **Pas encore décidé**, où tous les autres attendent. Déplacez une carte d’une colonne à l’autre, et cette personne a un rythme. Vous pouvez classer tout un coffre en une seule séance, et voir d’un coup d’œil avec qui vous gardez le contact, et à quelle fréquence.

Le tableau ne vous demande pas de donner un rythme à tout le monde. Laisser quelqu’un dans **Pas encore décidé** est une réponse tout à fait valable : Monica ne suggère rien pour cette personne. Une carte est une personne, pas une tâche à solder.

## Comment classer tout le monde par rythme

1. Ouvrez votre coffre. Dans la barre latérale, choisissez **Garder le contact**, juste au-dessus de **Personnes**. Si vous êtes dans la vue Garder le contact du tableau de bord, **Les voir par rythme** mène au même endroit.

   ![La barre latérale du coffre Personnel, avec Garder le contact sélectionné juste au-dessus de Personnes, sous le titre Personnes](/assets/images/blog/2026-12-09-keep-in-touch-board-sidebar.webp "Garder le contact se trouve juste au-dessus de Personnes.")

2. Trouvez la personne à qui vous voulez donner un rythme. Tous ceux qui n’en ont pas sont dans **Pas encore décidé**, la première colonne. Pour trouver quelqu’un rapidement, saisissez une partie de son nom ou de son surnom sous **Filtrer les personnes**.

3. Glissez sa carte vers la colonne souhaitée, par exemple **Toutes les deux semaines**. Sans souris, ou sur un téléphone, choisissez plutôt la flèche sur sa carte, puis le rythme sous **Déplacer vers**.

   ![La carte de Ross Geller dans Pas encore décidé, dernier contact il y a 11 jours, avec son menu ouvert sur un téléphone sous Déplacer vers, qui liste Pas encore décidé, Chaque semaine, Toutes les deux semaines, Chaque mois, Tous les trois mois, Tous les six mois, Chaque année et Un autre rythme, sur sa page](/assets/images/blog/2026-12-09-keep-in-touch-board-move.webp "Pas besoin de souris : chaque carte a son propre menu.")

4. La ligne au-dessus du tableau indique ce qui a changé, et quand la personne sera suggérée la prochaine fois. Si vous avez déplacé la mauvaise carte, choisissez **Rétablir**, et tout revient comme avant.

   ![Le tableau après le déplacement de Ross Geller, avec la ligne au-dessus qui indique Ross Geller : Toutes les deux semaines. Prochain moment dans 3 jours, le bouton Rétablir à côté, et sa carte désormais sous Toutes les deux semaines](/assets/images/blog/2026-12-09-keep-in-touch-board-moved.webp "Monica dit ce qui a changé, et Rétablir est juste là.")

C’est tout. Dès lors, Ross est suggéré comme n’importe qui pour qui vous avez choisi un rythme depuis sa page : sur le tableau de bord, dans l’e-mail si vous l’avez demandé, et sur sa page.

## Ce que fait un déplacement

- **Un déplacement conserve ce que vous avez déjà enregistré.** Le jour de votre dernier contact reste le même, et le prochain moment est recalculé à partir de lui avec le nouveau rythme.
- **Un déplacement met fin à un report.** Si vous aviez reporté Rachel, la déplacer vers un autre rythme la suggère de nouveau selon le nouveau calendrier.
- **Déplacer quelqu’un vers Pas encore décidé désactive Garder le contact pour cette personne.** Monica demande d’abord confirmation. Ses événements de vie et son Dernier contact restent tels quels.
- **Un autre rythme** regroupe les personnes avec qui vous gardez le contact selon un nombre de jours de votre choix, par exemple tous les 10 jours. Il n’accepte aucune carte : un nombre de jours se choisit sur la page de la personne, et le menu de la carte y mène.
- **Sur un téléphone**, les boutons au-dessus du tableau affichent une colonne à la fois, et le filtre réduit toutes les colonnes en même temps.

Votre propre contact n’est pas sur le tableau, pas plus que les contacts archivés ou partiels, pour les mêmes raisons qu’ils ne peuvent pas avoir de rythme.

Les outils que vous connectez à Monica, par l’API ou le serveur MCP, peuvent aussi lire le tableau : ils peuvent lister les personnes d’une colonne, et le nombre de personnes que contient chaque colonne.
