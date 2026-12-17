---
title: 'You can now show the Gravatar of contacts who have no photo'
slug: gravatar-for-contacts
date: 2026-12-17
author: 'Regis Freyd'
description: 'Turn on one setting, and a person without a photo shows the picture they chose on gravatar.com instead of their initials. It is off until you turn it on, and Gravatar never learns who is looking.'
category: feature
icon: profile
screenshot:
  src: /assets/images/blog/2026-12-17-gravatar-for-contacts-preview.webp
  alt: 'The Preferences screen, with Links set to Readable names, then Use Gravatar for contacts without a photo with its description, its help button and its switch turned on'
  caption: 'One switch in Preferences, right under Links.'
pullRequest: 8308
docs: https://my.monicahq.com/docs/en/your-account-and-security/preferences
---
Until now, a person you had not given a photo always appeared as their initials. Rachel Green was an RG in a grey circle, in the list, on her page, in search and on the dashboard, even though Rachel had long ago chosen a picture of herself for her email address.

Many people already have that picture. It lives on [Gravatar](https://gravatar.com), a free service where somebody attaches a picture to an email address, and a lot of websites use it to show a face next to a name. Monica can now do the same. Turn on one setting, and a contact without a photo shows the picture they chose on Gravatar, everywhere Monica draws them. A person with no Gravatar keeps their initials.

Three things stay as they were:

- **A photo you upload always comes first.** Turning the setting on never replaces a picture you chose.
- **It is off until you turn it on.** Nothing changes for you unless you ask for it.
- **Gravatar never learns who is looking.** Monica asks Gravatar itself, from its own server, and not from your browser. Gravatar receives a scrambled form of the email address, which it cannot turn back into the address. It never receives the address itself, the person's name, your name or your IP address.

## How to show the Gravatar of your contacts

1. Open your vault. On its dashboard, open your account menu, the one with your initials in the top right corner.

   ![The top bar of the dashboard, with the bell, the theme button and the account menu showing the initials MG](/assets/images/blog/2026-12-17-gravatar-for-contacts-topbar.webp "Your account menu is at the end of the top bar.")

2. Choose **Account settings**.

3. In the sidebar, under **You**, choose **Preferences**.

   ![The settings sidebar, with Preferences selected between Security and access and Notifications](/assets/images/blog/2026-12-17-gravatar-for-contacts-sidebar.webp "Preferences is in the first group of the settings sidebar.")

4. Under **Links**, turn on **Use Gravatar for contacts without a photo**. The setting saves as soon as you switch it, and follows you to every device you sign in from. The **?** beside the switch explains what Gravatar is.

Go back to your vault. Anybody with a picture on Gravatar now shows it instead of their initials, in lists, on their page, in search and on the dashboard.

## What the setting does

- **Monica tries every address.** If Rachel has several email addresses, Monica tries them in the order her page shows them, and uses the first one that has a picture.
- **A sensitive address is never sent.** An email address you marked as sensitive does not go to Gravatar, whatever the setting says.
- **Pages never wait for Gravatar.** A page draws the initials straight away, and the picture takes their place once it arrives, so a long list loads as fast as it did.
- **Monica remembers the answer for up to a week**, so Gravatar is asked rarely.
- **The picture is only shown.** It is not saved as the person's photo, and it is not part of an export or of what your phone synchronises.

## For the tools you connect to Monica

The setting can be read and changed through the API, and by an assistant through two new tools of the MCP server, one to read your account and one to update your preferences.

One change to the API needs a warning. Getting the picture of a contact now always answers an image: their photo, else their Gravatar, else their initials drawn as an SVG. It no longer answers 404 for a contact without a photo, and an `X-Avatar-Source` header says which of the three you received. Every contact the API returns also carries `avatar_url`, the address of that picture. If your integration treated a 404 as "no photo", it needs a small change.
