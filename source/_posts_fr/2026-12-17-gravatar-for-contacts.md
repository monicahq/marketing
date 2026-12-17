---
title: 'Vous pouvez désormais afficher le Gravatar des contacts qui n’ont pas de photo'
slug: gravatar-for-contacts
date: 2026-12-17
author: 'Regis Freyd'
description: 'Activez un seul réglage, et une personne sans photo affiche l’image qu’elle a choisie sur gravatar.com à la place de ses initiales. Il est désactivé tant que vous ne l’activez pas, et Gravatar ne sait jamais qui regarde.'
category: feature
icon: profile
screenshot:
  src: /assets/images/blog/2026-12-17-gravatar-for-contacts-preview.webp
  alt: 'L’écran Préférences, avec Liens réglé sur Noms lisibles, puis Utiliser Gravatar pour les contacts sans photo avec sa description, son bouton d’aide et son interrupteur activé'
  caption: 'Un interrupteur dans Préférences, juste sous Liens.'
pullRequest: 8308
docs: https://my.monicahq.com/docs/en/your-account-and-security/preferences
---
Jusqu’ici, une personne à qui vous n’aviez pas donné de photo apparaissait toujours avec ses initiales. Rachel Green était un RG dans un cercle gris, dans la liste, sur sa page, dans la recherche et sur le tableau de bord, alors que Rachel avait choisi depuis longtemps une image d’elle pour son adresse e-mail.

Beaucoup de gens ont déjà cette image. Elle vit sur [Gravatar](https://gravatar.com), un service gratuit où l’on associe une image à une adresse e-mail, et de nombreux sites s’en servent pour afficher un visage à côté d’un nom. Monica peut désormais faire de même. Activez un seul réglage, et un contact sans photo affiche l’image qu’il a choisie sur Gravatar, partout où Monica le dessine. Une personne sans Gravatar garde ses initiales.

Trois choses restent comme avant :

- **Une photo que vous importez passe toujours en premier.** Activer le réglage ne remplace jamais une image que vous avez choisie.
- **Il est désactivé tant que vous ne l’activez pas.** Rien ne change pour vous si vous ne le demandez pas.
- **Gravatar ne sait jamais qui regarde.** Monica interroge Gravatar elle-même, depuis son propre serveur, et non depuis votre navigateur. Gravatar reçoit une forme brouillée de l’adresse e-mail, qu’il ne peut pas retransformer en adresse. Il ne reçoit jamais l’adresse elle-même, ni le nom de la personne, ni le vôtre, ni votre adresse IP.

## Comment afficher le Gravatar de vos contacts

1. Ouvrez votre coffre. Sur son tableau de bord, ouvrez le menu de votre compte, celui avec vos initiales en haut à droite.

   ![La barre du haut du tableau de bord, avec la cloche, le bouton de thème et le menu du compte affichant les initiales MG](/assets/images/blog/2026-12-17-gravatar-for-contacts-topbar.webp "Le menu de votre compte se trouve au bout de la barre du haut.")

2. Choisissez **Paramètres du compte**.

3. Dans la barre latérale, sous **Vous**, choisissez **Préférences**.

   ![La barre latérale des paramètres, avec Préférences sélectionné entre Sécurité et accès et Notifications](/assets/images/blog/2026-12-17-gravatar-for-contacts-sidebar.webp "Préférences se trouve dans le premier groupe de la barre latérale des paramètres.")

4. Sous **Liens**, activez **Utiliser Gravatar pour les contacts sans photo**. Le réglage s’enregistre dès que vous actionnez l’interrupteur, et vous suit sur chaque appareil depuis lequel vous vous connectez. Le **?** à côté de l’interrupteur explique ce qu’est Gravatar.

Retournez dans votre coffre. Toute personne qui a une image sur Gravatar l’affiche désormais à la place de ses initiales, dans les listes, sur sa page, dans la recherche et sur le tableau de bord.

## Ce que fait le réglage

- **Monica essaie chaque adresse.** Si Rachel a plusieurs adresses e-mail, Monica les essaie dans l’ordre où sa page les montre, et utilise la première qui a une image.
- **Une adresse sensible n’est jamais envoyée.** Une adresse e-mail que vous avez marquée comme sensible ne va pas chez Gravatar, quel que soit le réglage.
- **Les pages n’attendent jamais Gravatar.** Une page dessine tout de suite les initiales, et l’image prend leur place dès qu’elle arrive, si bien qu’une longue liste se charge aussi vite qu’avant.
- **Monica retient la réponse jusqu’à une semaine**, si bien que Gravatar est rarement sollicité.
- **L’image est seulement affichée.** Elle n’est pas enregistrée comme photo de la personne, et elle ne fait partie ni d’un export ni de ce que votre téléphone synchronise.

## Pour les outils que vous connectez à Monica

Le réglage peut être lu et modifié par l’API, et par un assistant grâce à deux nouveaux outils du serveur MCP, l’un pour lire votre compte et l’autre pour mettre à jour vos préférences.

Un changement de l’API demande un avertissement. Récupérer l’image d’un contact répond désormais toujours par une image : sa photo, sinon son Gravatar, sinon ses initiales dessinées en SVG. Elle ne répond plus 404 pour un contact sans photo, et un en-tête `X-Avatar-Source` indique laquelle des trois vous avez reçue. Chaque contact renvoyé par l’API porte aussi `avatar_url`, l’adresse de cette image. Si votre intégration traitait un 404 comme « pas de photo », elle a besoin d’une petite modification.
