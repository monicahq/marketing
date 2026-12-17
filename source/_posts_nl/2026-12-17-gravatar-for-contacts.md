---
title: 'Je kunt nu de Gravatar tonen van contacten zonder foto'
slug: gravatar-for-contacts
date: 2026-12-17
author: 'Regis Freyd'
description: 'Zet één instelling aan, en iemand zonder foto toont de afbeelding die diegene op gravatar.com koos in plaats van de initialen. De instelling staat uit tot je haar aanzet, en Gravatar komt nooit te weten wie er kijkt.'
category: feature
icon: profile
screenshot:
  src: /assets/images/blog/2026-12-17-gravatar-for-contacts-preview.webp
  alt: 'Het scherm Voorkeuren, met Links ingesteld op Leesbare namen, daaronder Gravatar gebruiken voor contacten zonder foto, met de beschrijving, de hulpknop en de schakelaar aangezet'
  caption: 'Eén schakelaar in Voorkeuren, vlak onder Links.'
pullRequest: 8308
docs: https://my.monicahq.com/docs/en/your-account-and-security/preferences
---
Tot nu toe verscheen een persoon aan wie je geen foto had gegeven altijd met de initialen. Rachel Green was een RG in een grijze cirkel, in de lijst, op haar pagina, in het zoekscherm en op het dashboard, ook al had Rachel allang een afbeelding van zichzelf gekozen voor haar e-mailadres.

Veel mensen hebben die afbeelding al. Ze staat op [Gravatar](https://gravatar.com), een gratis dienst waar iemand een afbeelding aan een e-mailadres koppelt, en veel websites gebruiken die om een gezicht naast een naam te tonen. Monica kan dat nu ook. Zet één instelling aan, en een contact zonder foto toont de afbeelding die diegene op Gravatar koos, overal waar Monica die persoon tekent. Iemand zonder Gravatar houdt de initialen.

Drie dingen blijven zoals ze waren:

- **Een foto die je uploadt gaat altijd voor.** De instelling aanzetten vervangt nooit een afbeelding die jij hebt gekozen.
- **De instelling staat uit tot je haar aanzet.** Er verandert niets voor je, tenzij je erom vraagt.
- **Gravatar komt nooit te weten wie er kijkt.** Monica vraagt het aan Gravatar zelf, vanaf haar eigen server, en niet vanuit je browser. Gravatar ontvangt een onleesbare vorm van het e-mailadres, die het niet kan terugzetten naar het adres. Het ontvangt nooit het adres zelf, de naam van de persoon, jouw naam of je IP-adres.

## Zo toon je de Gravatar van je contacten

1. Open je kluis. Open op het dashboard je accountmenu, dat met je initialen rechtsboven.

   ![De bovenbalk van het dashboard, met de bel, de themaknop en het accountmenu met de initialen MG](/assets/images/blog/2026-12-17-gravatar-for-contacts-topbar.webp "Je accountmenu staat aan het eind van de bovenbalk.")

2. Kies **Accountinstellingen**.

3. Kies in de zijbalk onder **Jij** de optie **Voorkeuren**.

   ![De zijbalk van de instellingen, met Voorkeuren geselecteerd tussen Beveiliging en toegang en Meldingen](/assets/images/blog/2026-12-17-gravatar-for-contacts-sidebar.webp "Voorkeuren staat in de eerste groep van de zijbalk met instellingen.")

4. Zet in het gedeelte **Links** de optie **Gravatar gebruiken voor contacten zonder foto** aan. De instelling wordt opgeslagen zodra je de schakelaar omzet, en volgt je naar elk apparaat waarmee je inlogt. De **?** naast de schakelaar legt uit wat Gravatar is.

Ga terug naar je kluis. Iedereen met een afbeelding op Gravatar toont die nu in plaats van de initialen, in lijsten, op de eigen pagina, in het zoekscherm en op het dashboard.

## Wat de instelling doet

- **Monica probeert elk adres.** Heeft Rachel meerdere e-mailadressen, dan probeert Monica ze in de volgorde waarin haar pagina ze toont, en gebruikt het eerste adres met een afbeelding.
- **Een gevoelig adres wordt nooit verstuurd.** Een e-mailadres dat je als gevoelig hebt gemarkeerd gaat niet naar Gravatar, wat de instelling ook zegt.
- **Pagina’s wachten nooit op Gravatar.** Een pagina tekent meteen de initialen, en de afbeelding neemt hun plaats in zodra ze er is, zodat een lange lijst even snel laadt als voorheen.
- **Monica onthoudt het antwoord tot een week**, zodat Gravatar zelden wordt gevraagd.
- **De afbeelding wordt alleen getoond.** Ze wordt niet bewaard als foto van de persoon en maakt geen deel uit van een export of van wat je telefoon synchroniseert.

## Voor de tools die je met Monica verbindt

De instelling kan worden gelezen en gewijzigd via de API, en door een assistent via twee nieuwe tools van de MCP-server, een om je account te lezen en een om je voorkeuren bij te werken.

Eén wijziging in de API vraagt om een waarschuwing. De afbeelding van een contact opvragen geeft nu altijd een afbeelding terug: hun foto, anders hun Gravatar, anders hun initialen getekend als SVG. Voor een contact zonder foto komt er geen 404 meer terug, en een header `X-Avatar-Source` zegt welke van de drie je kreeg. Elk contact dat de API teruggeeft heeft ook `avatar_url`, het adres van die afbeelding. Als je integratie een 404 opvatte als “geen foto”, moet die een kleine aanpassing krijgen.
