# Monica — Press & Mentions

## 1. Objectif

Créer un catalogue public des publications externes qui parlent de Monica afin de renforcer la confiance des visiteurs, montrer le rayonnement international du projet et documenter son histoire depuis 2017.

La fonctionnalité comporte deux surfaces alimentées par les mêmes données :

- Une page exhaustive intitulée **Monica around the world**, accessible à `/press`.
- Une section courte et sélective de preuve sociale sur la homepage.

La page est un recensement de mentions, pas une liste de recommandations ou de partenariats. Elle doit pouvoir s'enrichir continuellement.

## 2. Périmètre V1

- Page Press avec sélection éditoriale, statistiques, catégories, recherche et filtres.
- Section de preuve sociale sur la homepage.
- Catalogue de données versionné dans le dépôt marketing.
- Import initial du recensement existant, après normalisation et vérification.
- Contribution de nouvelles références via GitHub.
- Processus de maintenance et de découverte de nouvelles publications.
- Section press kit.

Pas de base de données dédiée, de CMS, d'interface d'administration, de soumission publique avec modération intégrée, ni de publication automatique par un agent en V1.

## 3. Navigation et URL

- URL canonique : `/press`, déclinée selon les conventions de localisation existantes du site.
- Footer : lien **Press & mentions**.
- Homepage : lien vers la page Press.
- Ne pas ajouter de lien au menu principal en V1.

## 4. Page Press

### 4.1. Introduction

Copy de référence en anglais :

- H1 : **Monica around the world**
- Description : « Since 2017, people around the world have been writing about Monica, sharing their experiences and helping others discover it. »

Design cohérent avec le site marketing existant. En-tête léger, chaleureux, sans traitement visuel corporate. Une petite illustration originale peut accompagner l'introduction.

### 4.2. Statistiques

Afficher dans une présentation compacte :

- Nombre de mentions publiées.
- Nombre de sources distinctes.
- Nombre de langues identifiées.
- Nombre de pays identifiés.

Calculer ces statistiques à partir du catalogue publié. Ne pas les coder en dur.

Une mention correspond à un contenu distinct, dédoublonné. Une source correspond à un média, un blog, une chaîne, une plateforme ou une publication éditoriale distincte, identifié par son identifiant stable. Une même source peut avoir plusieurs domaines, sous-domaines ou URL. Une reprise ou une traduction du même contenu ne constitue pas une nouvelle mention indépendante.

Les langues et pays inconnus ne sont pas inclus dans leurs compteurs respectifs. Omettre une statistique si sa qualité n'est pas satisfaisante.

### 4.3. Selected coverage

Afficher 4 à 6 publications sélectionnées manuellement, indépendamment de leur date.

Privilégier la qualité éditoriale, la notoriété de la source, la pertinence pour le positionnement de Monica, la diversité des usages et la couverture internationale.

Chaque publication présente :

- Le nom de la source.
- Son logo, s'il est disponible et approprié.
- Le titre original.
- Une courte description.
- L'année, la langue et le type de contenu, si connus.
- Un lien direct vers la publication.

Utiliser des cartes compactes, sans grande miniature. Ne pas dupliquer ces cartes dans une deuxième sélection éditoriale. Les publications mises en avant restent disponibles dans le catalogue complet.

Ordre défini manuellement. Aucun classement automatique par popularité.

### 4.4. Explore all mentions

Le catalogue complet est organisé par catégories avec un titre et un compteur de résultats par catégorie. Afficher les références sous forme de listes compactes plutôt que de grandes cartes.

Pour chaque référence :

- Titre original cliquable.
- Nom de la source.
- Auteur, si connu.
- Description éditoriale courte.
- Date de publication, si connue.
- Langue et pays d'origine, si connus.
- Version de Monica concernée, si connue.
- Type de contenu ou indication historique lorsque cela aide à comprendre la référence.
- Indication d'accès payant ou restreint, si connue.

Les liens ouvrent directement la publication originale. Les accès alternatifs, comme la vidéo d'une conférence déjà référencée, peuvent être affichés en liens secondaires.

Ne pas afficher les champs absents, ni remplacer les informations inconnues par des valeurs inventées. Les drapeaux sont facultatifs et doivent être accompagnés d'un nom de pays.

### 4.5. Catégories

Chaque référence possède une catégorie principale et peut avoir plusieurs tags complémentaires.

| Clé | Libellé anglais | Contenu |
| --- | --- | --- |
| `press` | Press & media | Articles de presse, articles éditoriaux et newsletters |
| `reviews` | Reviews & comparisons | Tests, avis, comparatifs et alternatives |
| `personal-stories` | Personal stories | Retours d'expérience et usages réels |
| `tutorials` | Tutorials & guides | Tutoriels d'utilisation, installation, auto-hébergement et automatisation |
| `videos` | Videos | Vidéos et démonstrations |
| `podcasts-talks` | Podcasts & talks | Podcasts, conférences et interviews |
| `community` | Community discussions | Forums, Hacker News, Reddit et discussions publiques |
| `directories` | Directories & listings | Annuaires, sélections et fiches produit |
| `open-source` | Open-source ecosystem | Intégrations, projets communautaires et analyses techniques |
| `archives` | Archives | Références historiques dont le statut ou la nature justifie un classement à part |

En cas de recoupement, choisir la catégorie décrivant le mieux le contenu principal. Un tutoriel ancien reste un tutoriel, sauf s'il n'est plus pertinent hors contexte historique.

Ne pas créer une catégorie pour quelques publications seulement si un tag suffit.

### 4.6. Recherche et filtres

- Champ de recherche couvrant le titre original, le nom de la source, l'auteur, les descriptions et les tags.
- Filtres : catégorie, langue de publication, pays d'origine, année et version de Monica.
- Les filtres se combinent entre eux.
- Prévoir une option de réinitialisation de tous les filtres.
- Recherche insensible à la casse et aux accents.
- Affichage du nombre de résultats.
- Masquer les catégories sans résultat lorsque des filtres sont actifs.
- Afficher un état vide clair et une action pour réinitialiser la recherche.
- Ordre des catégories stable, défini éditorialement.
- Ordre des publications : date décroissante par défaut, dates inconnues en dernier, puis titre en cas d'égalité.
- Répercuter la recherche et les filtres dans l'URL afin qu'une sélection puisse être partagée et restaurée.

Le catalogue doit rester performant avec plusieurs centaines, puis plusieurs milliers de références. Utiliser une pagination ou un chargement progressif avec des URL navigables. Les références ne doivent pas dépendre exclusivement de JavaScript pour être découvertes par les moteurs de recherche.

### 4.7. Contribuer

En bas de page :

> **Have you written about Monica?**
>
> Let us know and we'll add your publication to this page.

Ajouter un lien vers un formulaire d'issue GitHub prérempli dans le dépôt approprié, demandant au minimum l'URL et, si disponibles, la source, la langue et le titre. L'équipe conserve la validation éditoriale.

### 4.8. Press kit

Sur la page Press, proposer une petite section destinée aux journalistes et créateurs de contenu :

- Description courte et longue du projet, fondées sur le positionnement marketing existant.
- Histoire du projet et présentation des fondateurs.
- Logos et illustrations officielles autorisés à la réutilisation, avec les éventuelles conditions d'usage.
- Captures d'écran récentes, sans données personnelles.
- Contact presse ou canal de contact officiel existant.

Réutiliser les ressources existantes. Ne pas inventer d'adresse de contact. Les assets doivent être téléchargeables et maintenus à jour.

## 5. Section homepage

### 5.1. Objectif

Créer une petite section de réassurance, immédiatement compréhensible, qui montre que Monica est un projet établi dont on parle spontanément dans différents pays.

Elle ne doit pas devenir un annuaire ni occuper autant de place qu'une présentation des fonctionnalités principales.

### 5.2. Contenu

Copy de référence en anglais :

- Titre : **People talk about us.**
- Texte : « Since 2017, people all over the world have been writing about Monica and sharing their stories. »
- Compteur : « 400+ mentions across the web » (exemple de format uniquement ; utiliser la valeur réelle calculée à partir des données).
- Lien : **Explore all mentions** vers `/press`.

Afficher 4 à 6 logos maximum de publications ou médias réellement référencés dans le catalogue et sélectionnés manuellement. Si un logo ne peut pas être utilisé, afficher le nom de la publication sous forme de wordmark textuel ou choisir une autre source vérifiée.

Si des logos sont cliquables, leurs liens doivent mener vers la publication correspondante. Le lien principal mène à la page Press.

### 5.3. Design

- Ton chaleureux, humain et un peu ludique, en cohérence avec Monica.
- Petite illustration originale : par exemple, le panda de Monica avec un globe et des bulles de conversation.
- Disposition compacte, aérée, sans badges superflus.
- Illustrations et logos discrets ; le contenu reste prioritaire.
- Micro-interactions légères au survol et à l'apparition de la section, respectant les préférences de réduction des animations.
- Aucun carrousel automatique, marquee, animation permanente ou pop-up.
- Responsive : logos répartis sur plusieurs lignes sur mobile, texte et lien lisibles, sans débordement horizontal.
- Placement recommandé après la présentation des fonctionnalités principales et avant une invitation à s'inscrire ; adapter à la composition existante.

Ne jamais présenter les logos comme des partenaires ou comme des recommandations officielles. La homepage ne doit afficher que des sources vérifiées et pertinentes comme preuve sociale.

## 6. Modèle de données

### 6.1. Stockage

Conserver le catalogue dans des fichiers structurés versionnés dans le dépôt marketing, en suivant les conventions existantes du projet. JSON, YAML ou autre format déjà utilisé par le site.

Structure indicative :

~~~text
resources/press/
  categories.json
  sources.json
  publications/
    2017.json
    2018.json
    ...
    undated.json
~~~

Les chemins et l'extension doivent être adaptés à l'architecture réelle. La catégorie et la source sont référencées par identifiant stable. Les fichiers peuvent être divisés par année pour limiter les conflits Git. Les contenus traduits suivent le système de localisation existant.

### 6.2. Source

| Champ | Type | Règle |
| --- | --- | --- |
| `id` | string | Obligatoire, unique et stable |
| `name` | string | Nom public du média, blog, chaîne ou plateforme |
| `website_url` | URL ou null | Site officiel de la source |
| `country` | code ISO 3166-1 alpha-2 ou null | Pays d'origine vérifié de la source, lorsque pertinent |
| `logo` | chemin local ou null | Asset autorisé |
| `logo_attribution` | string ou null | Attribution ou conditions d'usage si nécessaires |

Ne pas créer une nouvelle source pour chaque sous-domaine ou variante d'URL. Une plateforme hébergeant des publications indépendantes peut avoir des sources distinctes lorsque leurs éditeurs sont identifiables (ex. chaînes YouTube ou newsletters).

### 6.3. Publication

| Champ | Type | Règle |
| --- | --- | --- |
| `id` | string | Obligatoire, unique et stable |
| `source_id` | string | Référence obligatoire à une source existante |
| `title` | string | Titre original vérifié |
| `url` | URL | URL canonique du contenu original |
| `alternate_urls` | array | Reprises, traductions ou formats alternatifs du même contenu, avec leur langue/type si connus |
| `authors` | array de strings | Vide lorsque non identifiés |
| `description` | string | Description originale, factuelle et concise dans la langue de référence du site |
| `category` | string | Clé d'une catégorie existante |
| `language` | code BCP 47 ou null | Langue réelle de la publication |
| `country` | code ISO 3166-1 alpha-2 ou null | Pays de l'édition concernée si vérifié ; sinon utiliser le pays vérifié de la source, le cas échéant |
| `published_at` | date ISO 8601 ou null | Date de publication vérifiée ; ne jamais inventer jour ou mois |
| `published_year` | integer ou null | Année connue, y compris si la date exacte est inconnue ; cohérente avec published_at |
| `monica_version` | string ou null | Version ou génération concernée, si identifiable |
| `tags` | array de strings | Liste facultative de tags normalisés |
| `access` | enum | `public`, `paywalled`, `restricted`, `unknown` |
| `status` | enum | `draft`, `published`, `archived` |
| `verification_status` | enum | `verified`, `partial`, `unreachable`, `unverified` |
| `last_verified_at` | date ISO 8601 ou null | Dernière vérification réelle du contenu ou de son accessibilité |
| `first_discovered_at` | date ISO 8601 ou null | Date de découverte, distincte de la publication |

Les sélections `featured` et `homepage_featured` peuvent être stockées sous forme de listes ordonnées d'identifiants dans un fichier de configuration distinct. La sélection homepage est indépendante de la sélection Press, mais peut la réutiliser.

### 6.4. Exemple

~~~json
{
  "id": "laravel-news-2017-monica",
  "source_id": "laravel-news",
  "title": "Monica is a Laravel Powered Personal Relationship Manager",
  "url": "https://laravel-news.com/monica/",
  "alternate_urls": [],
  "authors": ["Eric L. Barnes"],
  "description": "An introduction to Monica shortly after its public launch.",
  "category": "press",
  "language": "en",
  "country": null,
  "published_at": "2017-06-22",
  "published_year": 2017,
  "monica_version": null,
  "tags": ["open-source", "laravel"],
  "access": "unknown",
  "status": "draft",
  "verification_status": "unverified",
  "last_verified_at": null,
  "first_discovered_at": null
}
~~~

Cet exemple illustre le schéma à partir du recensement existant ; il reste à vérifier avant publication.

### 6.5. Règles de validation

- Vérifier l'unicité des identifiants, les références aux sources et les catégories.
- Accepter uniquement des URL HTTP(S) valides et sûres.
- Normaliser les URL de suivi sans supprimer les paramètres nécessaires au contenu.
- Détecter les doublons d'URL et signaler les doublons éditoriaux potentiels.
- Vérifier les codes de pays, langues, statuts et dates.
- Vérifier que les sélections ne référencent que des publications publiées, accessibles ou partiellement accessibles et suffisamment vérifiées pour leur mise en avant.
- Refuser les références dupliquées dans une même sélection.
- Échapper le texte lors du rendu ; ne pas accepter de HTML actif provenant des métadonnées.

Les brouillons et références non vérifiées ne sont pas publics. Les références partiellement vérifiées peuvent être publiées après validation humaine avec une description limitée à ce qui est connu ; ne pas les mettre en avant comme preuve sociale si le contenu substantiel reste inaccessible. Les références archivées sont conservées dans le dépôt et exclues des statistiques et du catalogue public actif, sauf décision éditoriale explicite de publier une référence historique avec une indication claire.

## 7. Règles éditoriales

### 7.1. Inclusion

Recenser les publications externes publiques et substantiellement liées à Monica, y compris :

- Articles indépendants, critiques, expériences positives et négatives.
- Tutoriels, vidéos, podcasts, conférences.
- Discussions communautaires significatives.
- Comparatifs, annuaires et intégrations pertinents.
- Mentions historiques et références aux anciennes générations de Monica.

Distinguer les interventions de l'équipe hébergées par des tiers, contenus de partenaires, contenus sponsorisés et articles indépendants. Les qualifier lorsque cette distinction est connue.

Ne pas exclure une publication simplement parce qu'elle est critique ou ancienne.

### 7.2. Exclusion et dédoublonnage

Exclure les pages officielles de Monica, homonymes, spam, pages de résultats, agrégations sans contenu pertinent, copies génériques de dépôts et liens ne contenant plus aucun contenu identifiable sur Monica.

Regrouper sous une référence unique les traductions, reprises identiques et différents accès au même contenu. Conserver les liens alternatifs utiles. Des publications réellement distinctes sur le même sujet restent séparées.

Un lien mort est signalé, puis vérifié avant archivage. Ne pas retirer automatiquement une publication à la suite d'une erreur réseau temporaire.

### 7.3. Métadonnées et descriptions

- Conserver le titre original, même sur une page localisée.
- Identifier la langue du contenu, pas celle supposée du site.
- Le pays correspond à l'origine éditoriale de la publication, pas à la nationalité supposée de l'auteur, au pays d'hébergement du serveur ou à la langue.
- Ne jamais déduire le pays uniquement du domaine ou du nom d'une personne.
- En l'absence de preuve suffisante, conserver une valeur nulle.
- Rédiger des descriptions originales de une à deux phrases, neutres et sans langage promotionnel.
- Ne pas reproduire les articles, leurs textes complets ou leurs captures sans autorisation.
- Ne pas transformer un extrait indexé ou une fiche vidéo en affirmation sur un contenu qui n'a pas été consulté.
- Ne pas attribuer à la version actuelle des fonctionnalités, tarifs ou qualités mentionnés dans des articles anciens.
- Ne pas inventer de citations, de témoignages, de notes, de chiffres ou de dates.

### 7.4. Preuve sociale

Une mention ne constitue pas nécessairement un avis positif ni un soutien officiel.

Éviter « Trusted by », « Recommended by » ou « Our partners » pour qualifier les sources. Utiliser uniquement des logos dont l'usage est approprié et autorisé ; sinon privilégier le nom de la publication.

Les sélections éditoriales mettent en avant des références authentiques et pertinentes, sans dénaturer ce qu'elles disent.

## 8. Localisation

- Traduire les textes de l'interface, les catégories, les noms de langues/pays et les descriptions conformément au mécanisme de traduction du site.
- Conserver les titres originaux, auteurs, noms de publications et URL.
- Ne pas dupliquer les entrées pour chaque langue du site.
- Utiliser la langue de référence du site comme fallback si une description traduite manque.
- Les filtres doivent utiliser des identifiants et codes stables, indépendants du libellé traduit.

## 9. SEO, accessibilité et performance

- Rendu serveur ou génération statique selon l'architecture existante.
- HTML sémantique, un H1, titres de catégories et liens accessibles.
- Titre et description SEO localisés, URL canonique et hreflang conformes au site.
- Inclure la page Press dans le sitemap.
- Éviter l'indexation de toutes les permutations de filtres et recherches ; suivre la stratégie canonique existante et conserver les URL de pagination utiles.
- Pas de pages individuelles générées pour chaque mention en V1.
- Ne pas utiliser de données structurées de notation, d'avis ou de recommandation qui ne correspondent pas au contenu réel.
- Liens externes directs, sans redirection marketing intermédiaire ; si une nouvelle fenêtre est utilisée, appliquer les protections appropriées.
- Navigation clavier, focus visible, contrastes suffisants et libellés accessibles.
- Illustrations décoratives ignorées par les lecteurs d'écran ; texte alternatif pertinent pour les autres images.
- Les données doivent être consultables sans charger de ressources externes pour chaque publication.
- Logos et illustrations optimisés et hébergés localement ; chargement différé hors écran lorsque pertinent.
- Aucun embed vidéo, script tiers, image distante ou appel réseau par publication lors du rendu de la liste.
- Préserver les performances de la homepage : ne pas charger le catalogue complet côté client pour afficher une poignée de logos.

## 10. Mesure d'usage

Réutiliser l'outil d'analytics du site, s'il existe, sans introduire de nouveau tracker.

Mesurer au minimum :

- Visites de la page Press.
- Clics de la homepage vers la page Press.
- Clics sortants vers les publications, avec identifiant de publication et catégorie.
- Clics sur l'action de contribution et sur les ressources presse.

Ne pas collecter le texte libre saisi dans la recherche. Respecter les règles de consentement et de confidentialité déjà en place.

## 11. Import initial et maintenance

### 11.1. Import initial

Utiliser le fichier de recensement `monica-revue-du-web-2027-01-01.md` comme source de départ.

Il contient 411 URL externes réparties dans 20 catégories et 237 domaines/sous-domaines. Ces chiffres ne représentent pas 411 articles indépendants ni 237 éditeurs distincts.

- Extraire les références et métadonnées disponibles.
- Faire correspondre les 20 catégories historiques aux catégories V1.
- Normaliser les titres originaux, auteurs, sources et langues.
- Identifier les pays d'origine à partir d'éléments vérifiables.
- Regrouper les URL correspondant au même contenu.
- Vérifier l'accessibilité et l'identité des publications ; signaler les informations partielles et les vidéos non visionnées.
- Conserver les références non vérifiées en brouillon pour traitement ultérieur.
- Sélectionner les publications mises en avant et les logos utilisables.
- Calculer les statistiques finales à partir du catalogue effectivement publié.

L'import initial doit viser la couverture de toutes les références admissibles, sans dégrader la qualité des données pour atteindre un chiffre arbitraire.

### 11.2. Maintenance

Prévoir une tâche hebdomadaire pour un agent marketing ou un processus équivalent :

1. Rechercher de nouvelles mentions de Monica, dans plusieurs langues.
2. Exclure les homonymes et les sources officielles.
3. Vérifier les références découvertes et compléter les métadonnées.
4. Détecter les doublons et identifier les liens existants à revérifier.
5. Mettre à jour le catalogue par pull request.
6. Signaler les liens morts répétés, les redirections douteuses et les changements de contenu.

Respecter les restrictions d'accès des sites consultés. Ne pas aspirer les textes intégralement.

Les modifications éditoriales, nouvelles publications et sélections homepage restent soumises à validation humaine par le processus Git existant. Les liens ne sont pas vérifiés à chaque visite de la page.

## 12. Ordre d'implémentation

1. Examiner les conventions et composants existants du site marketing.
2. Créer le schéma, les catégories et le catalogue versionné.
3. Transformer, enrichir et vérifier le recensement initial.
4. Construire la page Press, ses listes, statistiques, recherches et filtres.
5. Ajouter les sélections éditoriales et la section homepage.
6. Ajouter les liens de navigation, la contribution GitHub et le press kit.
7. Adapter la localisation, le SEO, l'accessibilité et les performances.
8. Brancher les événements analytics existants, le cas échéant.
9. Mettre en place le processus de maintenance par pull request.

La V1 privilégie la qualité des références et la simplicité de maintenance. Toute extension future (CMS, soumissions directement sur le site, surveillance automatique ou nouvelles statistiques) doit réutiliser ce modèle de données.
