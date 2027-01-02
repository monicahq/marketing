---
title: 'L’open source devrait être plus ouvert à l’ère de l’IA'
slug: open-source-should-be-more-open
date: 2027-01-01
author: 'Regis Freyd'
description: 'Certains projets ferment ou restreignent désormais les pull requests externes à cause du code généré par l’IA. Nous pensons que cela va à l’encontre de la philosophie de l’open source, et voici ce que nous ferons plutôt chez Monica.'
card:
  description: 'Fermer les pull requests externes va à l’encontre de l’esprit de l’open source. Voici ce que nous ferons.'
---
Alors que contribuer à l’open source n’a jamais été aussi facile, certains projets rendent la contribution plus difficile que jamais.

Il existe actuellement une tendance dans le monde de l’open source : fermer les pull requests externes ou restreindre fortement qui peut en soumettre. Nous en avons vu plusieurs exemples en 2026 :

- [tldraw](https://github.com/tldraw/tldraw/issues/7695) a commencé à fermer automatiquement les pull requests externes en janvier 2026 pour faire face à l’afflux de code généré par l’IA, tout en gardant les issues et les discussions ouvertes.
- [Ladybird](https://github.com/LadybirdBrowser/ladybird/blob/master/CONTRIBUTING.md) a complètement cessé d’accepter les pull requests externes et réserve toutes les modifications de code aux mainteneurs du projet.
- [Ghostty](https://github.com/ghostty-org/ghostty/blob/main/CONTRIBUTING.md) a instauré un système de parrainage : les nouveaux contributeurs doivent être approuvés par un mainteneur avant de pouvoir soumettre des pull requests.
- [OpenAI's Codex](https://github.com/openai/codex/blob/main/docs/contributing.md), non sans ironie, a lui aussi cessé d’accepter les contributions de code externes et encourage la communauté à contribuer par les issues.
- [Godot](https://godotengine.org/article/contribution-policy-2026/) a annoncé en juin 2026 qu’il interdirait le code généré par l’IA en quantité substantielle, et que les nouveaux contributeurs ayant trois PR fusionnées ou moins ne pourraient plus soumettre de nouvelles fonctionnalités ni de grosses refontes sans l’accord préalable d’un mainteneur.
- [curl](https://daniel.haxx.se/blog/2026/01/26/the-end-of-the-curl-bug-bounty/), sans fermer les PR externes, a mis fin en janvier 2026 à son programme de bug bounty rémunéré et bannit les personnes qui soumettent du contenu généré par l’IA de mauvaise qualité.

Je comprends pourquoi les mainteneurs de ces projets agissent ainsi. Dans ce nouveau monde d’agents, il n’a jamais été aussi facile de soumettre du code à un projet qu’on aime. Nous l’avons vu dans [notre propre dépôt](https://github.com/monicahq/monica/pulls) : nous sommes passés de quelques PR par semaine à des dizaines par jour ces dernières semaines.

Personnellement, je trouve cela formidable. Cela montre à quel point la communauté est passionnée par le projet. De toute façon, c’est leur projet.

Bien sûr, toutes les contributions ne sont pas bonnes. Certaines personnes soumettent du code qu’elles ne comprennent même pas elles-mêmes. Il suffit de quelques minutes pour générer une PR avec un agent, mais un mainteneur peut y passer des heures pour la relire. Et une fois le code fusionné, c’est le mainteneur qui devra le maintenir pendant des années. Pour les personnes qui maintiennent des projets open source sur leur temps libre, c’est un problème bien réel.

Je sais que cela fait peser une lourde charge sur les mainteneurs. Pour chaque PR, nous devons nous assurer qu’elle n’introduit ni complexité inutile, ni failles de sécurité, ni bugs, etc. Mais il y a une bonne nouvelle : vous pouvez aussi mettre vos agents sur ce problème.

Nous sommes dans une situation où nous devons mettre en place une sorte de software factory pour automatiser ce processus. Pour l’instant, Alexis et moi passons beaucoup de temps à tout relire. Mais c’est un si beau problème à avoir. La plupart des projets open source feraient n’importe quoi pour avoir un public aussi passionné.

Je crois que fermer les pull requests externes va à l’encontre de toute la philosophie de l’open source. Certains puristes diraient que l’open source, c’est la possibilité de lire le code source. Bien sûr que oui. Mais ce n’est pas que cela. Tout le monde du logiciel open source s’est construit autour de personnes qui contribuent. C’est la beauté de publier son code pour que le monde entier le voie.

Il y a une telle fierté à savoir qu’on a contribué à une petite partie d’un logiciel qu’on aime. Écrire une issue ne procure pas le même sentiment d’appartenance. Fermer les PR externes supprime ce sentiment d’appartenance. Si vous n’acceptez que des issues, votre projet deviendra un cimetière d’idées.

Par ailleurs, accepter les pull requests externes ne signifie pas que vous devez toutes les fusionner. Vous pouvez rester extrêmement exigeant sur la qualité du code qui entre dans votre projet. Vous pouvez refuser une PR parce qu’elle n’a pas de sens pour votre projet. C’est parfaitement normal. Garder les contributions ouvertes ne veut pas dire baisser ses exigences.

Je pense qu’une meilleure façon de faire est d’expliquer clairement à la communauté ce qu’est le projet, quelle est sa philosophie, quelles sont les règles et ce que vous ne ferez jamais, afin que la communauté comprenne où va le projet. Cela l’aide à comprendre comment elle peut contribuer.

Vous pouvez ensuite communiquer clairement votre feuille de route et préparer à l’avance quelques issues importantes (ici, issues = spécifications). Si votre projet dispose de skills suffisamment bons et d’un design system correct, les contributeurs peuvent travailler eux-mêmes sur ces grosses issues.

Je pense aussi que le rôle de mainteneur open source va beaucoup changer dans les années à venir. Jusqu’à récemment, l’un des plus gros problèmes d’un projet open source était de trouver des personnes qui avaient le temps et les connaissances techniques pour écrire du code. Demain, écrire du code sera probablement la partie la plus facile de la maintenance d’un projet.

En tant que mainteneurs, nous devrons passer plus de temps à réfléchir à ce que nous voulons construire, pourquoi nous voulons le construire, comment nous voulons que les choses fonctionnent ensemble, et ce que nous ne voulons pas dans notre projet. Nous devrons aussi passer plus de temps à construire les outils qui permettront à la communauté de contribuer tout en préservant la qualité du projet.

Et je pense que c’est un problème bien plus intéressant à résoudre que de chercher comment écrire tout le code nous-mêmes.

Chez [Monica](/fr/), c’est ce que nous voulons faire en janvier. Il faudra un peu de temps pour transformer ces idées en une feuille de route et des issues concrètes, mais c’est ainsi que nous voyons le monde de demain pour les projets open source.

Toute l’idée est de donner à des personnes du monde entier les moyens de contribuer à créer des logiciels qui apporteront de la valeur au monde. Les gens veulent aider. Laissez-les dépenser leurs tokens, leur temps et leur attention pour vos idées.
