---
title: 'You can now create smart lists that gather people for you'
slug: smart-lists
date: 2026-12-17
author: 'Regis Freyd'
description: 'Describe who belongs in a list, such as friends you have not seen in three months, and Monica keeps it up to date as your contacts change. No more adding people by hand.'
category: feature
icon: people
screenshot:
  src: /assets/images/blog/2026-12-17-smart-lists-preview.webp
  alt: 'A smart list opened as a table, reading 3 people match, with Chandler Bing, Ross Geller and Rachel Green, their email, phone number and when you last spoke, and the list under Smart lists in the vault sidebar'
  caption: 'A smart list is a table of the people who match right now, with the same columns and sorting as People.'
pullRequest: 8188
docs: https://my.monicahq.com/docs/en/people/smart-lists
related: [keep-in-touch, birthdays-in-other-calendars]
---
You want to call your favourite friends more often. The people list could show you everybody, your favourites or your partial contacts, and that was it. Any other list, such as the friends you have not talked to in a while, was yours to keep up to date by hand. You would build it on Sunday, have lunch with Joey on Monday, and by Tuesday the list was already wrong.

Now Monica can keep that list for you. You describe who belongs, and the list gathers them. Rachel and Joey are on **Friends to call** today because they are favourites and you have not been in touch for three months. Next week you have lunch with Joey and record it, and Joey leaves the list without you touching it. You never add or remove anybody, and you never wonder whether the list is stale.

## What you can do with it

A smart list is worth creating whenever who belongs follows from what you already record. A few ideas:

- **Friends to call.** Favourites you have not been in touch with for more than three months. The list that started all this.
- **Upcoming birthdays.** Everybody whose birthday comes up in the next 30 days, so the card is bought before the day, not after.
- **Family in Montreal or Laval.** People whose template is Friend or Family, and whose city is Montreal or Laval. Conditions can be nested, so one list can ask for “friends or family, who live in either city”.
- **Everyone from the book club.** The people who belong to a group, so a dinner invitation goes to the right dozen people without opening twelve pages.
- **People with a gap to fill.** Anybody with no known city, so you can finally complete the contacts you added in a hurry. A smart list can ask for a value that is missing, not only for one that matches.

A list can ask about a person's name, their template, whether they are a favourite, when you were last in touch, any field of their template, the groups they belong to, their relationships and their life events. If you have never made a list like this, Monica offers seven suggestions to start from, such as **Upcoming birthdays** and **People to reconnect with**, when a vault has none yet.

Smart lists sit alongside the rest of what you record. Keep in touch tells you when someone is due, and a smart list is how you look at a whole group of people at once, on your terms.

## How to create a smart list

1. Open your vault. In its sidebar, under **Smart lists**, choose **New smart list**.

   ![The sidebar of the Personal vault, with a Smart lists section holding one list and a New smart list entry below it, and the New smart list form opened with its Details panel](/assets/images/blog/2026-12-17-smart-lists-new.webp "New smart list is the last entry of the sidebar. The preview waits for a first condition.")

2. Under **Details**, give the list a name, and if you like a description, an icon and a colour. A name such as **Friends to call** is all it needs.

3. Under **Which contacts to look at**, keep **All templates** to read everybody in the vault, or choose **Only some templates**. With the second, the conditions only offer the fields of the templates you tick.

4. Choose **Add a condition**. Pick what it asks about, how to compare, and a value. To ask for two things at once, match **all** of the conditions. To accept either, match **any** of them. **Add a group** nests another set inside, up to five levels deep.

   ![The smart list editor, with the Details panel, the choice of templates with Basic contact and Essentials selected, the Conditions panel starting below, and on the right a Preview reading 3 people match with Chandler Bing, Ross Geller and Rachel Green](/assets/images/blog/2026-12-17-smart-lists-editor.webp "The preview on the right follows every change, so you see who matches before you save.")

5. Watch the **Preview** while you write. It lists who matches right now. When no condition is set yet, or nobody matches, it says so instead of staying blank.

6. Choose **Save the smart list**. A list cannot be saved until it holds at least one finished condition.

The list now sits in the sidebar of the vault. Open it to see who it gathers at this moment.

## Work with the people in a list

A smart list opens as the same table as People. You can search it, sort it, choose its columns with **Columns**, and select people to act on several at once. The columns and the order you choose are kept for that list only, so Friends to call can show when you last spoke while Upcoming birthdays shows the date.

From the menu on the list, you can reorder your smart lists or delete one. Choose **Edit conditions** whenever the question changes. Deleting a smart list removes only the list and its conditions. Nobody it gathered is touched.

## When the answer is not clear

A smart list prefers to say nothing rather than say something wrong.

- **A condition only matches what Monica knows.** City is Montreal does not match somebody with no city, and neither does City is not Montreal. To find the people with no city, use **has no known value**.
- **A list can be put on hold.** If something a condition names disappears, such as a deleted template, group or choice, the list cannot tell who belongs. It shows **This list is on hold** and tells you which condition to correct, instead of showing the wrong people. Choose **Review conditions**, fix or remove it, and save.
- **A field renamed later keeps working.** Your conditions follow the field, not its old label. If your Friend template says Birthday and your Colleague template says Date of birth, one condition can read both.

Smart lists are available to every account, with nothing to turn on, and they are in the API and in the MCP server too. Assistants and apps you connect to Monica can list, create, change, reorder, preview, count and delete them, exactly as you can in the interface.
