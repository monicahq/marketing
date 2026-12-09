---
title: 'You can now sort everybody in a vault by rhythm, on one board'
slug: keep-in-touch-board
date: 2026-12-09
author: 'Regis Freyd'
description: 'A Keep in touch board in every vault, with a column for each rhythm and one for the people you have not decided about yet. Drag a card, and Monica knows how often you want to reconnect.'
category: feature
icon: grip
screenshot:
  src: /assets/images/blog/2026-12-09-keep-in-touch-board-preview.webp
  alt: 'The Keep in touch board of the Personal vault: Not decided yet first, with the people who have no rhythm, then Mike Hannigan under Every week, nobody yet under Every two weeks, Joey Tribbiani overdue by 7 days and Rachel Green under Every month, and Phoebe Buffay under Every three months'
  caption: 'Everybody in the vault, sorted by how often you want to reconnect.'
pullRequest: 8171
docs: https://my.monicahq.com/docs/en/relationships-and-life-events/keep-in-touch
related: [keep-in-touch]
---
Monica recently learned to [suggest when to reconnect with someone](/en/blog/keep-in-touch/). You choose how often you would like to see a person, and Monica counts from the last time you were in touch.

There was one catch. You chose that rhythm from each person's page, one person at a time. For the three friends you think of first, that is fine. For a whole vault, it means opening twenty pages, and nothing told you who you had not decided about yet. Ursula, Richard and Frank Jr. were simply not there.

Now every vault has a **Keep in touch** board. It has a column for each rhythm, from every week to every year, and a column called **Not decided yet**, where everybody else waits. Move a card from one column to another, and that person has a rhythm. You can sort a whole vault in one sitting, and see at a glance who you keep in touch with, and how often.

The board does not ask you to give everybody a rhythm. Leaving someone in **Not decided yet** is a perfectly good answer: Monica suggests nothing for them. A card is a person, not a task to clear.

## How to sort everybody by rhythm

1. Open your vault. In the sidebar, choose **Keep in touch**, just above **People**. If you are on the Keep in touch view of the dashboard, **See them by rhythm** leads to the same place.

   ![The sidebar of the Personal vault, with Keep in touch selected just above People, under the People heading](/assets/images/blog/2026-12-09-keep-in-touch-board-sidebar.webp "Keep in touch sits just above People.")

2. Find the person you want to give a rhythm to. Everybody without one is in **Not decided yet**, the first column. To find someone quickly, type part of their name or nickname under **Filter people**.

3. Drag their card to the column you want, such as **Every two weeks**. Without a mouse, or on a phone, choose the arrow on their card instead, then the rhythm under **Move to**.

   ![The card of Ross Geller in Not decided yet, last in touch 11 days ago, with its menu open on a phone under Move to, listing Not decided yet, Every week, Every two weeks, Every month, Every three months, Every six months, Every year, and Another rhythm, on their page](/assets/images/blog/2026-12-09-keep-in-touch-board-move.webp "No mouse needed: every card has its own menu.")

4. The line above the board says what changed, and when the person is suggested next. If you moved the wrong card, choose **Undo**, and everything goes back as it was.

   ![The board after Ross Geller was moved, with the line above it reading Ross Geller: Every two weeks. Next in 3 days, the Undo button beside it, and his card now under Every two weeks](/assets/images/blog/2026-12-09-keep-in-touch-board-moved.webp "Monica says what changed, and Undo is right there.")

That is all. From then on, Ross is suggested like anybody you chose a rhythm for from their page: on the dashboard, in the email if you asked for it, and on his page.

## What a move does

- **A move keeps what you already recorded.** The day you were last in touch stays the same, and the next moment is counted again from it with the new rhythm.
- **A move ends a snooze.** If you had snoozed Rachel, moving her to another rhythm suggests her again on the new schedule.
- **Moving someone to Not decided yet turns Keep in touch off for them.** Monica asks first. Their life events and Last in touch stay as they are.
- **Another rhythm** holds the people you keep in touch with every number of days of your own, such as every 10 days. It takes no cards: a number of days is chosen on the person's page, and the card's menu leads there.
- **On a phone**, the buttons above the board show one column at a time, and the filter narrows every column at once.

Your own contact is not on the board, and neither are archived or partial contacts, for the same reasons they cannot have a rhythm.

The tools you connect to Monica, through the API or the MCP server, can read the board too: they can list the people in a column, and how many people each column holds.
