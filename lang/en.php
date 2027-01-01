<?php

/**
 * English copy. This file is the canonical shape: `php scripts/lang/localize.php --check`
 * compares every other locale against it and fails on a missing key.
 *
 * House voice: sentence case, direct and calm, the reader is "you", Monica
 * refers to itself in the third person. No exclamation marks, no emoji, no
 * artificial enthusiasm.
 *
 * Placeholders are :colon style and are filled by the `t` helper in config.php.
 */

return [
    /**
     * Title and description are per page, keyed by the route name in config.php.
     * The social card is per locale rather than per page, so its alt text sits
     * beside them rather than inside them.
     */
    'meta' => [

        /**
         * The page names in a breadcrumb trail: one per route key, plus the
         * root, the label a page of the blog index gets, and `label`, which names
         * the trail under the header to a screen reader.
         *
         * Kept apart from `nav` on purpose. A nav label is written to be
         * scanned in a bar four items wide; a breadcrumb is read out in a
         * search result and can afford to say what the page is.
         */
        'breadcrumb' => [
            'home' => "Home",
            'pricing' => "Pricing",
            'blog' => "Blog",
            'terms' => "Terms of use",
            'team' => "Team",
            'press' => "Press & mentions",
            'support' => "Support",
            'sales' => "Sales",
            'compareDex' => "Monica vs Dex",
            'compareFolk' => "Monica vs folk",
            'compareMesh' => "Monica vs Mesh",
            'changes' => "Changes",
            'signIn' => "Sign in",
            'about' => "About Monica",
            'privacy' => "Privacy policy",
            'personalCrm' => "Personal CRM guide",
            'templates' => "Contact templates",
            'details' => "Contact details",
            'reminders' => "Reminders",
            'timeline' => "Timeline",
            'people' => "People",
            'timelineReminders' => "Timeline & reminders",
            'possessions' => "Possessions",
            'inventory' => "Inventory & tags",
            'locations' => "Locations",
            'maintenanceLoans' => "Maintenance & loans",
            'knowledge' => "Knowledge",
            'notes' => "Notes",
            'lists' => "Lists",
            'folders' => "Folders & organisation",
            'relationships' => "Relationships",
            'vaults' => "Vaults",
            'sharing' => "Sharing",
            'api' => "API and MCP",
            'privacyFeatures' => "Privacy and security",
            'languages' => "Languages and formats",
            'aiMemory' => "AI memory",
            'personalData' => "Personal data management",
            'mcpServer' => "MCP server",
            'vcardToCsv' => "vCard to CSV converter",
            'csvToVcard' => "CSV to vCard converter",
            'vcardViewer' => "vCard viewer",
            'vcardMerger' => "vCard merger",
            'handbook' => "Handbook",
            'guides' => "Guides",
            'contribute' => "Contribute",
            'label' => "Breadcrumb",
        ],

        /**
         * What each of the three offers is called in the SoftwareApplication
         * structured data. The prices themselves are numbers in config.php,
         * because a crawler wants 9.00 and USD, not "$9".
         */
        'software' => [
            'monthly' => "Hosted Monica, billed monthly",
            'yearly' => "Hosted Monica, billed yearly",
            'selfHosted' => "Self-hosted Monica",
            'lifetime' => "Hosted Monica, lifetime",
        ],

        'home' => [
            'title' => "Open-source personal CRM and personal database — Monica",
            'description' => "Monica is your personal database: document your contacts, everything you own, and everything you need to remember. Private, open source, self-hostable.",
            'ogTitle' => "Your people. Your things. Your memories — Monica",
            'ogDescription' => "Keep your contacts, belongings and everyday details together in Monica. A personal database you can use yourself or connect to your AI assistants.",

            /**
             * The page's own social card, drawn by `npm run og` into
             * source/og/home-<locale>.jpg. `accent` is the italic second line,
             * `background` a file in scripts/og/backgrounds/ (the filing
             * cabinet when left out), and `alt` describes the finished image.
             */
            'ogImage' => [
                'eyebrow' => "Personal CRM + AI memory",
                'title' => "Your people. Your things.",
                'accent' => "Your memories.",
                'description' => "Contacts, belongings and everyday details, kept together for you and your AI assistants.",
                'alt' => "Monica: your people, your things, your memories. A panda files photos in a wooden cabinet, beside cards for contacts, notes and memories.",
            ],
        ],

        'pricing' => [
            'title' => "Monica pricing: hosted plans and free self-hosting",
            'description' => "Self-host Monica for free, or choose hosting for \$9 USD/month, \$90/year or \$250 once. Every plan includes all features, with no per-contact fees.",
            'ogTitle' => "Your server or ours. Your choice — Monica",
            'ogDescription' => "Host Monica yourself for free, or choose monthly, yearly or lifetime hosting. All plans include every feature, with no per-contact fees.",

            'ogImage' => [
                'eyebrow' => "Pricing",
                'title' => "Your server or ours.",
                'accent' => "Your choice.",
                'description' => "Host Monica yourself for free, or choose monthly, yearly or lifetime hosting. Every feature in every plan.",
            ],
        ],

        'privacy' => [
            'title' => "Privacy policy — Monica",
            'description' => "How Monica handles your data: what we collect, where it is stored, who can see it, and what happens when you close your account. No ads, no trackers, no data resale.",
            'ogTitle' => "Privacy policy — Monica",
            'ogDescription' => "How Monica handles your data: what we collect, where it is stored, who can see it, and what happens when you close your account. No ads, no trackers, no data resale.",

            'ogImage' => [
                'eyebrow' => "Legal",
                'title' => "Privacy policy",
                'description' => "What we collect, where it is stored and who can see it. No ads, no trackers, no data resale.",
            ],
        ],

        'about' => [
            'title' => "About Monica: an independent open-source project",
            'description' => "Meet Régis and Alexis, the people behind Monica. Learn how this independent, open-source personal database started and what guides its development.",
            'ogTitle' => "Two people, one personal database — Monica",
            'ogDescription' => "Meet the people behind Monica, see how the project started and learn why it stays open source, independent and free of advertising.",

            'ogImage' => [
                'eyebrow' => "About Monica",
                'title' => "Two people,",
                'accent' => "one personal database.",
                'description' => "How the project started, and why it stays open source, independent and free of advertising.",
            ],
        ],

        'press' => [
            'title' => "Press and mentions: what people write about Monica",
            'description' => "Articles, reviews, tutorials, videos and talks about Monica since 2017, in several languages, with a press kit for journalists.",
            'ogTitle' => "Monica around the world",
            'ogDescription' => "What people have written and filmed about Monica since 2017, and a press kit.",

            'ogImage' => [
                'eyebrow' => "Press & mentions",
                'title' => "Monica around",
                'accent' => "the world.",
                'description' => "What people have written and filmed about Monica since 2017, and a press kit.",
            ],
        ],

        'team' => [
            'title' => "Team — Monica",
            'description' => "Monica is built by two people in Montreal, with hundreds of open-source contributors. Why we build a personal CRM that does not harm human relationships.",
            'ogTitle' => "Monica is a team of 2. With hundreds of contributors.",
            'ogDescription' => "Monica is built by two people in Montreal, with hundreds of open-source contributors. Why we build a personal CRM that does not harm human relationships.",

            'ogImage' => [
                'eyebrow' => "The team",
                'title' => "A team of two.",
                'accent' => "With hundreds of contributors.",
                'description' => "Built in Montreal, as a personal CRM that does not harm human relationships.",
            ],
        ],

        'contribute' => [
            'title' => "Contribute to Monica: code, docs and translations",
            'description' => "Help build Monica with code, documentation, translations or fixes. Find practical ways to contribute to an independent, open-source personal database.",
            'ogTitle' => "Help us keep Monica going.",
            'ogDescription' => "Good documentation, thoughtful translations and useful fixes all help. Find a way to contribute to Monica, whether or not you write code.",

            'ogImage' => [
                'eyebrow' => "Contribute",
                'title' => "Help us keep",
                'accent' => "Monica going.",
                'description' => "Documentation, translations and fixes all help, whether or not you write code.",
            ],
        ],

        'signIn' => [
            'title' => "Sign in to Monica",
            'description' => "Monica has two versions for now, each with its own accounts. Sign in to the new Monica or to Monica classic, wherever you first signed up.",
            'ogTitle' => "Sign in to Monica",
            'ogDescription' => "Two versions of Monica, each with its own accounts. Sign in where you first signed up.",

            'ogImage' => [
                'eyebrow' => "Sign in",
                'title' => "Two versions of Monica,",
                'accent' => "one account in each.",
                'description' => "Sign in where you first signed up.",
            ],
        ],

        'support' => [
            'title' => "Monica support and documentation",
            'description' => "Write to the people who build Monica, Monday to Friday, or start with the documentation: using Monica, the API, MCP, and CardDAV and CalDAV.",
            'ogTitle' => "Help with Monica, from the people who build it",
            'ogDescription' => "Write to us about anything that does not work the way you expect, or start with the documentation that ships inside the app.",

            'ogImage' => [
                'eyebrow' => "Support",
                'title' => "Help with Monica,",
                'accent' => "from the people who build it.",
                'description' => "Write to us about anything that does not work the way you expect.",
            ],
        ],

        'sales' => [
            'title' => "Sales — Monica",
            'description' => "Monica has no sales team, no demos and no follow-ups. Explore the product yourself, read the public prices, or host it on your own server.",
            'ogTitle' => "Meet the sales team Monica does not have",
            'ogDescription' => "No calls. No meetings. No follow-ups. Just software.",

            'ogImage' => [
                'eyebrow' => "Sales",
                'title' => "Our sales team will",
                'accent' => "never contact you.",
                'description' => "No calls. No meetings. No follow-ups. Just software.",
            ],
        ],

        'compareDex' => [
            'title' => "Monica vs Dex for personal relationship management — Monica",
            'description' => "Compare Monica and Dex on LinkedIn, keep-in-touch reminders, contact history, mobile apps, exports and self-hosting.",
            'ogTitle' => "Monica vs Dex for personal relationship management",
            'ogDescription' => "Compare Monica and Dex on LinkedIn, keep-in-touch reminders, contact history, mobile apps, exports and self-hosting.",

            'ogImage' => [
                'eyebrow' => "Compare",
                'title' => "Monica vs Dex",
                'accent' => "for personal relationships.",
                'description' => "LinkedIn, reminders, contact history, exports and self-hosting, side by side.",
            ],
        ],

        'compareFolk' => [
            'title' => "Monica vs folk for personal and team relationship management — Monica",
            'description' => "Compare Monica and folk on shared pipelines, assigned follow-ups, LinkedIn, personal records, pricing and data exports.",
            'ogTitle' => "Monica vs folk for personal and team relationship management",
            'ogDescription' => "Compare Monica and folk on shared pipelines, assigned follow-ups, LinkedIn, personal records, pricing and data exports.",

            'ogImage' => [
                'eyebrow' => "Compare",
                'title' => "Monica vs folk",
                'accent' => "for people and teams.",
                'description' => "Shared pipelines, follow-ups, LinkedIn, pricing and exports, side by side.",
            ],
        ],

        'compareMesh' => [
            'title' => "Monica vs Mesh (formerly Clay) — Monica",
            'description' => "Compare Monica and Mesh, formerly Clay.earth, on contact sync, the free plan, mobile apps, data exports and self-hosting.",
            'ogTitle' => "Monica vs Mesh (formerly Clay)",
            'ogDescription' => "Compare Monica and Mesh, formerly Clay.earth, on contact sync, the free plan, mobile apps, data exports and self-hosting.",

            'ogImage' => [
                'eyebrow' => "Compare",
                'title' => "Monica vs Mesh",
                'accent' => "formerly Clay.",
                'description' => "Contact sync, the free plan, apps, exports and self-hosting, side by side.",
            ],
        ],

        'changes' => [
            'title' => "Changes to the Monica website",
            'description' => "Every change made to monicahq.com, newest first, with the pages it touched. Times are in UTC.",
            'ogTitle' => "Every change to the Monica website",
            'ogDescription' => "What changed on monicahq.com, when, and which pages it touched. Times are in UTC.",

            'ogImage' => [
                'eyebrow' => "Changes",
                'title' => "Every change to this site,",
                'accent' => "newest first.",
                'description' => "What changed on monicahq.com, and when, in UTC.",
            ],
        ],

        'terms' => [
            'title' => "Terms of use — Monica",
            'description' => "The terms of use for Monica, the open-source personal database: what the service covers, your rights over your data, your responsibilities, and the legal small print.",
            'ogTitle' => "Terms of use — Monica",
            'ogDescription' => "The terms of use for Monica, the open-source personal database: what the service covers, your rights over your data, your responsibilities, and the legal small print.",

            'ogImage' => [
                'eyebrow' => "Legal",
                'title' => "Terms of use",
                'description' => "What the service covers, your rights over your data, and your responsibilities.",
            ],
        ],

        'blog' => [
            'title' => "Monica blog: release notes and product decisions",
            'description' => "What we ship, why we build it that way, and what running a small open-source company actually looks like. Written by the people making Monica.",
            'ogTitle' => "Building Monica, one decision at a time",
            'ogDescription' => "Release notes, product decisions and the occasional lesson from running a small open-source project. Written by the people building Monica.",

            'ogImage' => [
                'eyebrow' => "Blog",
                'title' => "Building Monica,",
                'accent' => "one decision at a time.",
                'description' => "Release notes, product decisions and the occasional lesson from running a small open-source project.",
            ],
        ],

        // A post brings its own title and description, so this is only the
        // frame the site puts around them.
        'post' => [
            'title' => ":title — the Monica blog",
        ],

        'handbook' => [
            'title' => "The Monica handbook: how the project is run",
            'description' => "What the project is, the principles behind it, how it makes money, why it is open source, and how marketing and priorities are decided. Written by its maintainer.",
            'ogTitle' => "The Monica handbook",
            'ogDescription' => "How Monica is built and run: the principles, tradeoffs and everyday decisions behind an independent open-source project.",

            'ogImage' => [
                'eyebrow' => "Handbook",
                'title' => "How Monica",
                'accent' => "is built and run.",
                'description' => "The principles, tradeoffs and everyday decisions behind an independent open-source project.",
            ],
        ],

        // Like a post, an article brings its own title and description.
        'handbookArticle' => [
            'title' => ":title — the Monica handbook",
        ],

        'guide' => [
            'title' => ":title — a Monica guide",
        ],

        'guides' => [
            'title' => "Monica guides: practical advice for the people in your life",
            'description' => "Practical guides to keeping in touch with friends, remembering birthdays and anniversaries, and keeping track of what matters to the people you care about.",
            'ogTitle' => "Practical guides from Monica",
            'ogDescription' => "Keeping in touch with friends, remembering birthdays and anniversaries, and other practical ways to look after the people in your life.",

            'ogImage' => [
                'eyebrow' => "Guides",
                'title' => "Practical guides",
                'accent' => "for the people in your life.",
                'description' => "Keeping in touch, remembering important dates, and more to come.",
            ],
        ],

        // Page 2 of a list is not the list. Without this, four pages of the
        // blog compete for one result under one title.


        'templates' => [
            'title' => "Contact templates and custom fields — Monica",
            'description' => "Build contact templates with your own fields, sections and tabs. Different templates for friends, family and work, versions you publish when ready, and sections you can share.",
            'ogTitle' => "Your contacts, your way — Monica",
            'ogDescription' => "Remember what matters to you. Build contact templates with your own fields, sections and tabs, so every person’s page has room for the details you want to keep.",

            'ogImage' => [
                'eyebrow' => "Templates",
                'title' => "Your contacts,",
                'accent' => "your way.",
                'description' => "Build contact templates with your own fields, sections and tabs.",
            ],
        ],

        'details' => [
            'title' => "Contact details and personal context in one place — Monica",
            'description' => "Save names, contact information, preferences and personal notes in flexible contact pages. Choose the details you want to remember with Monica.",
            'ogTitle' => "The little things deserve a place — Monica",
            'ogDescription' => "Keep the context around someone, from their name to the details that make the next conversation easier.",
            'ogImage' => [
                'eyebrow' => "Contact details",
                'title' => "Keep the little things.",
                'description' => "Names, preferences and personal context.",
                'alt' => "The Monica panda filing cards in a cabinet, with the words “Keep the little things.”",
            ],
        ],

        'reminders' => [
            'title' => "Birthday reminders and personal follow-ups — Monica",
            'description' => "Set a reminder for a birthday, a big day or a friend you mean to call. Once or on a rhythm, in their time zone, by email or in Monica, and a record of what you remembered.",
            'ogTitle' => "Remember to reach out — Monica",
            'ogDescription' => "A birthday. A big day. A friend you have been meaning to call.",

            'ogImage' => [
                'eyebrow' => "Reminders",
                'title' => "Remember to",
                'accent' => "reach out.",
                'description' => "A birthday. A big day. A friend you have been meaning to call.",
            ],
        ],

        'timeline' => [
            'title' => "Personal timeline and life events — Monica",
            'description' => "Record what happened, who was there and the details you want to keep. Life events on everyone’s timeline at once, your own event types and fields, and a look back year by year.",
            'ogTitle' => "Keep the moments worth remembering — Monica",
            'ogDescription' => "Record what happened, who was there, and the details you want to keep. Monica brings those moments together in a timeline you can return to.",

            'ogImage' => [
                'eyebrow' => "Timeline",
                'title' => "Keep the moments",
                'accent' => "worth remembering.",
                'description' => "Record what happened, who was there, and the details you want to keep.",
            ],
        ],

        'people' => [
            'title' => "Personal contact management for everyday life — Monica",
            'description' => "Keep contact details, relationships, shared moments and follow-ups together. A personal CRM you can use yourself or with compatible AI assistants.",
            'ogTitle' => "The people in your life, with a little more context — Monica",
            'ogDescription' => "Names, connections and the moments you share. Give your relationships a place in your personal database.",
            'ogImage' => [
                'eyebrow' => "People",
                'title' => "Remember the person.",
                'description' => "Details, relationships and shared moments.",
                'alt' => "The Monica panda filing cards in a cabinet, with the words “Remember the person.”",
            ],
        ],

        'timelineReminders' => [
            'title' => "Personal timelines and follow-up reminders — Monica",
            'description' => "Keep a record of shared moments and set reminders for what comes next. Explore Monica’s life events, contact timelines and follow-up reminders.",
            'ogTitle' => "What happened. What you meant to do next — Monica",
            'ogDescription' => "Keep shared moments in a timeline and give the next birthday or follow-up a date.",
            'ogImage' => [
                'eyebrow' => "Timeline & reminders",
                'title' => "Keep the follow-through.",
                'description' => "Shared moments and useful nudges.",
                'alt' => "The Monica panda filing cards in a cabinet, with the words “Keep the follow-through.”",
            ],
        ],

        'possessions' => [
            'title' => "Personal inventory and possession management — Monica",
            'description' => "Keep records of what you own, where it is, its maintenance and its loans. Organise everyday belongings in Monica, with or without an AI assistant.",
            'ogTitle' => "Your things have a story too — Monica",
            'ogDescription' => "What you own, where it lives and what happened to it. Keep the useful details together.",
            'ogImage' => [
                'eyebrow' => "Possessions",
                'title' => "Know your things.",
                'description' => "Details, locations and a little history.",
                'alt' => "The Monica panda filing cards in a cabinet, with the words “Know your things.”",
            ],
        ],

        'inventory' => [
            'title' => "Personal inventory with custom fields and tags — Monica",
            'description' => "Build a personal inventory for books, bikes, equipment and everyday belongings. Organise possessions with types, custom fields and tags in Monica.",
            'ogTitle' => "A place for the things worth keeping track of — Monica",
            'ogDescription' => "An inventory that leaves room for different things, with the details and tags that make sense to you.",
            'ogImage' => [
                'eyebrow' => "Inventory & tags",
                'title' => "Your things, in order.",
                'description' => "Types, useful fields and tags.",
                'alt' => "The Monica panda filing cards in a cabinet, with the words “Your things, in order.”",
            ],
        ],

        'locations' => [
            'title' => "Possession locations and location history — Monica",
            'description' => "Record where belongings are kept, from a home to a shelf or box. Keep current and past possession locations in Monica’s personal inventory.",
            'ogTitle' => "Where did you put it? Leave yourself a clue — Monica",
            'ogDescription' => "Give your belongings recorded locations, and keep the history when they move.",
            'ogImage' => [
                'eyebrow' => "Locations",
                'title' => "A place you can find again.",
                'description' => "Recorded locations, with a little history.",
                'alt' => "The Monica panda filing cards in a cabinet, with the words “A place you can find again.”",
            ],
        ],

        'maintenanceLoans' => [
            'title' => "Possession maintenance records and loan tracking — Monica",
            'description' => "Keep a history of maintenance work and possession loans. Record dates, costs, conditions, borrowers and returns alongside your belongings in Monica.",
            'ogTitle' => "Last serviced. Currently borrowed. Finally remembered — Monica",
            'ogDescription' => "Keep care records and loans with the things they belong to, from a bicycle repair to a borrowed book.",
            'ogImage' => [
                'eyebrow' => "Maintenance & loans",
                'title' => "Keep a little history.",
                'description' => "Work done. Things lent. Details kept.",
                'alt' => "The Monica panda filing cards in a cabinet, with the words “Keep a little history.”",
            ],
        ],

        'knowledge' => [
            'title' => "Personal knowledge base with notes and lists — Monica",
            'description' => "Keep useful instructions, recommendations and reference information in a personal knowledge base. Organise notes and lists in folders with Monica.",
            'ogTitle' => "A home for the things you are glad you wrote down — Monica",
            'ogDescription' => "Keep everyday knowledge in notes and lists, ready for you and the compatible assistants you choose.",
            'ogImage' => [
                'eyebrow' => "Knowledge",
                'title' => "Keep what you know.",
                'description' => "Notes, lists and useful everyday information.",
                'alt' => "The Monica panda filing cards in a cabinet, with the words “Keep what you know.”",
            ],
        ],

        'notes' => [
            'title' => "Personal knowledge notes and household instructions — Monica",
            'description' => "Write personal notes with Markdown, headings, lists and links. Keep instructions, ideas and reference information in Monica’s Knowledge folders.",
            'ogTitle' => "Write it down once. Find it when it matters — Monica",
            'ogDescription' => "A practical place for the instructions, ideas and details that deserve more than a passing thought.",
            'ogImage' => [
                'eyebrow' => "Knowledge notes",
                'title' => "Leave a useful note.",
                'description' => "Instructions, ideas and things worth keeping.",
                'alt' => "The Monica panda filing cards in a cabinet, with the words “Leave a useful note.”",
            ],
        ],

        'lists' => [
            'title' => "Personal lists with custom columns — Monica",
            'description' => "Keep reading lists, recommendations and everyday reference tables in Monica. Choose text columns, add items and organise your lists in Knowledge folders.",
            'ogTitle' => "Your useful little lists deserve a home — Monica",
            'ogDescription' => "Books, places, paint references and all the rows you will be glad you kept.",
            'ogImage' => [
                'eyebrow' => "Knowledge lists",
                'title' => "Keep a useful list.",
                'description' => "Your columns. Your everyday references.",
                'alt' => "The Monica panda filing cards in a cabinet, with the words “Keep a useful list.”",
            ],
        ],

        'folders' => [
            'title' => "Organise personal notes and lists in folders — Monica",
            'description' => "Group Knowledge notes and lists by topic, browse their contents and search saved information. Keep your personal knowledge organised in Monica.",
            'ogTitle' => "A place for the note you know you saved — Monica",
            'ogDescription' => "Group notes and lists in straightforward folders, then browse or search when you need them.",
            'ogImage' => [
                'eyebrow' => "Folders & organisation",
                'title' => "Find your way back.",
                'description' => "Familiar topics. Notes and lists together.",
                'alt' => "The Monica panda filing cards in a cabinet, with the words “Find your way back.”",
            ],
        ],

        'relationships' => [
            'title' => "Personal relationships and family connections — Monica",
            'description' => "Track family, friends and partners with two-way relationships, family trees and relationship history. Define relationship types that fit the people in your life.",
            'ogTitle' => "Understand how people are connected — Monica",
            'ogDescription' => "Keep track of the people around someone, with relationships that make sense from both sides.",

            'ogImage' => [
                'eyebrow' => "Relationships",
                'title' => "Understand how people",
                'accent' => "are connected.",
                'description' => "Keep track of the people around someone, with relationships that make sense from both sides.",
            ],
        ],

        'vaults' => [
            'title' => "Organize your contacts in separate vaults — Monica",
            'description' => "Keep friends, family and colleagues together or give each group its own space. Each vault has its own contacts, timeline, reminders and default template, all inside your account.",
            'ogTitle' => "A place for each part of your life — Monica",
            'ogDescription' => "Keep them together or give each group its own space. Vaults help you organise Monica around your life.",

            'ogImage' => [
                'eyebrow' => "Vaults",
                'title' => "A place for each",
                'accent' => "part of your life.",
                'description' => "Keep everything together, or give each group its own space.",
            ],
        ],

        'sharing' => [
            'title' => "Share selected contact details privately — Monica",
            'description' => "Share selected sections of a contact’s page through a read-only link. Choose what it shows, give it an end date or a password, see when it was opened, and revoke it at any time.",
            'ogTitle' => "Share only what you choose — Monica",
            'ogDescription' => "Share selected sections of a contact’s page through a read-only link. Choose what it shows, how long it works, and when to stop access.",

            'ogImage' => [
                'eyebrow' => "Sharing",
                'title' => "Share only",
                'accent' => "what you choose.",
                'description' => "Read-only links to the sections of a contact's page you pick, for as long as you decide.",
            ],
        ],

        'api' => [
            'title' => "Personal CRM API and assistant integrations — Monica",
            'description' => "Use Monica with Claude, ChatGPT, Gemini or your own scripts. Connect an assistant through Monica’s MCP server, or build your own connection with the JSON API and an API key.",
            'ogTitle' => "Your contacts, connected to your tools — Monica",
            'ogDescription' => "Use Monica with Claude, ChatGPT, Gemini or your own scripts. Look up a contact, record a moment, or set a reminder from the tools you already use.",

            'ogImage' => [
                'eyebrow' => "API and MCP",
                'title' => "Your contacts,",
                'accent' => "connected to your tools.",
                'description' => "Use Monica with Claude, ChatGPT, Gemini or your own scripts.",
            ],
        ],

        'privacyFeatures' => [
            'title' => "Personal CRM privacy and security controls — Monica",
            'description' => "Control sensitive fields, shared sections and assistant access in Monica. Protect your account with passkeys and two-factor authentication, and review its activity.",
            'ogTitle' => "Personal details deserve a private place — Monica",
            'ogDescription' => "You record things about people because they matter to you. Choose what you keep, what you share, and which tools can access it.",

            'ogImage' => [
                'eyebrow' => "Privacy",
                'title' => "Personal details deserve",
                'accent' => "a private place.",
                'description' => "Choose what you keep, what you share, and which tools can access it.",
            ],
        ],

        'languages' => [
            'title' => "Multilingual personal CRM and name formats — Monica",
            'description' => "Use Monica in more than 30 languages. Write names in the order and forms people use, choose a display name, and set your own date, time, number and time zone preferences.",
            'ogTitle' => "Your language. Their names — Monica",
            'ogDescription' => "Use Monica in a language you feel at home in. Keep people’s names in the forms they use, and choose how dates, times and numbers appear.",

            'ogImage' => [
                'eyebrow' => "Languages",
                'title' => "Your language.",
                'accent' => "Their names.",
                'description' => "Use Monica in a language you feel at home in, and keep names the way people write them.",
            ],
        ],

        'aiMemory' => [
            'title' => "Personal AI memory for your assistants — Monica",
            'description' => "Monica gives Claude, ChatGPT and other compatible assistants a shared, persistent personal memory through its MCP server. Open source, self-hostable, and usable without AI.",
            'ogTitle' => "Your assistants may change. Your memory stays yours — Monica",
            'ogDescription' => "Give compatible AI assistants a shared place to remember your people and everyday details. Open Monica to organize those memories yourself, with or without AI.",

            'ogImage' => [
                'eyebrow' => "AI memory",
                'title' => "Your assistants may change.",
                'accent' => "Your memory stays yours.",
                'description' => "A shared place where compatible AI assistants remember your people and everyday details.",
            ],
        ],

        'vcardToCsv' => [
            'title' => "Free vCard to CSV converter: convert VCF files online",
            'description' => "Convert VCF and vCard files to CSV for Excel, Google Sheets and contact imports. Free, no account required, and processed on your device.",
            'ogTitle' => "Free vCard to CSV converter, on your device — Monica",
            'ogDescription' => "Convert VCF files to CSV for Excel, Google Sheets, Google Contacts or Outlook. Nothing is uploaded and no account is needed.",

            'ogImage' => [
                'eyebrow' => "Free tool",
                'title' => "vCard to CSV,",
                'accent' => "without uploading a thing.",
                'description' => "Convert VCF files for Excel, Google Sheets, Google Contacts or Outlook, in your browser.",
            ],
        ],

        'csvToVcard' => [
            'title' => "Free CSV to vCard converter: convert CSV to VCF online",
            'description' => "Convert CSV and Excel contact lists to a VCF file for iPhone, iCloud, Google Contacts and Outlook. Free, no account required, and processed on your device.",
            'ogTitle' => "Free CSV to vCard converter, on your device — Monica",
            'ogDescription' => "Turn a spreadsheet of contacts into one VCF file for your phone, iCloud, Google Contacts or Outlook. Nothing is uploaded and no account is needed.",

            'ogImage' => [
                'eyebrow' => "Free tool",
                'title' => "CSV to vCard,",
                'accent' => "without uploading a thing.",
                'description' => "Turn a spreadsheet of contacts into one VCF file for your phone or your contacts app.",
            ],
        ],

        'vcardViewer' => [
            'title' => "Free vCard viewer: open VCF files online",
            'description' => "Open and read VCF and vCard files in your browser. Browse, search and inspect contacts privately, without uploading files or creating an account.",
            'ogTitle' => "Free vCard viewer, on your device — Monica",
            'ogDescription' => "Open a VCF file and read every contact in it, custom fields included. Nothing is uploaded and no account is needed.",

            'ogImage' => [
                'eyebrow' => "Free tool",
                'title' => "Read a vCard file,",
                'accent' => "without importing it.",
                'description' => "Browse, search and inspect the contacts in a VCF file, in your browser.",
            ],
        ],

        'vcardMerger' => [
            'title' => "Free vCard merger: combine multiple VCF files online",
            'description' => "Combine multiple VCF and vCard files into one address book for free. No signup or upload required. Your contacts stay on your device.",
            'ogTitle' => "Free vCard merger, on your device — Monica",
            'ogDescription' => "Combine several VCF files into one address book. Every contact is kept, nothing is uploaded and no account is needed.",

            'ogImage' => [
                'eyebrow' => "Free tool",
                'title' => "Several vCard files,",
                'accent' => "one address book.",
                'description' => "Combine VCF files from your phones and accounts, in your browser.",
            ],
        ],
        'mcpServer' => [
            'title' => "Monica MCP server for your personal data",
            'description' => "Connect AI assistants to Monica’s open-source personal database with a remote MCP server, 236 tools, OAuth or API keys, and self-hosting support.",
            'ogTitle' => "Your personal data, connected to your AI agents — Monica",
            'ogDescription' => "Connect a compatible assistant to Monica through MCP. Read and update structured personal records with scoped access, using OAuth or an API key.",

            'ogImage' => [
                'eyebrow' => "MCP server",
                'title' => "Your personal data,",
                'accent' => "connected to your AI agents.",
                'description' => "Read and update structured personal records with scoped access, through OAuth or an API key.",
            ],
        ],

        'personalData' => [
            'title' => "Personal information management software — Monica",
            'description' => "Organize your contacts, belongings, notes, life events and everyday details in one personal database. Meet Monica, the open-source digital life organizer.",
            'ogTitle' => "A home for the details of your life — Monica",
            'ogDescription' => "People, notes, belongings, important moments, and reminders. One personal place for everything you don't want to forget.",

            'ogImage' => [
                'eyebrow' => "Personal data management",
                'title' => "A home for the details",
                'accent' => "of your life.",
                'description' => "People, notes, belongings, important moments and reminders, in one personal place.",
            ],
        ],

        'personalCrm' => [
            'title' => "What is a personal CRM? A practical guide — Monica",
            'description' => "What a personal CRM is, how it differs from an address book and sales CRM, what to store, the privacy tradeoffs, and how to choose the right approach.",
            'ogTitle' => "What is a personal CRM, and would you use one? — Monica",
            'ogDescription' => "An address book remembers a number. A personal CRM helps you remember the person. Learn what to keep, what to leave out and how to choose one.",

            'ogImage' => [
                'eyebrow' => "Guide",
                'title' => "What is a personal CRM,",
                'accent' => "and would you use one?",
                'description' => "An address book remembers a number. A personal CRM helps you remember the person.",
            ],
        ],
    ],

    // The cookie notice in the bottom right corner (`_partials/cookie-notice`).
    'cookies' => [
        'label' => "Cookie notice",
        'title' => "Legally-required cookie banner",
        'body' => "Monica doesn’t stalk your relationships. No third-party cookies, no creepy ad trackers, just a tiny in-house cookie.",
        'private' => "Your private life stays private.",
        'europe' => "Europe will be happy",
        'close' => "Close the cookie notice",
    ],

    'nav' => [
        'label' => "Main",
        'product' => "Product",
        'personalCrm' => "What is a personal CRM",
        'features' => "Features",
        'pricing' => "Pricing",
        'blog' => "Blog",
        'handbook' => "Handbook",
        'docs' => "Documentation",
        'contribute' => "Contribute",
        'sales' => "Contact sales",
        'signIn' => "Log in",
        'toDark' => "Switch to dark mode",
        'toLight' => "Switch to light mode",
        'github' => ":count stars, Monica on GitHub",
        'githubTip' => "Visit our GitHub project",
        'themeTip' => "Toggle light/dark mode",
        'getStarted' => "Sign up",
        'stars' => ":count stars",

        // The features menu: people, possessions and knowledge, what every space has, and a card for the MCP server.
        'menu' => [
            'groups' => [
                [
                    'icon' => 'people',
                    'title' => "People",
                    'body' => "Everyone you know, and what you know about them.",
                    'items' => [
                        ['icon' => 'profile', 'title' => "Contact details", 'body' => "Phones, addresses, birthdays, pets."],
                        ['icon' => 'relationship', 'title' => "Relationships", 'body' => "Family trees, and who knows whom."],
                        ['icon' => 'reminder', 'title' => "Timeline & reminders", 'body' => "Log it once, hear about it on time."],
                    ],
                ],
                [
                    'icon' => 'tag',
                    'title' => "Possessions",
                    'body' => "What you own, where it is, and who has it.",
                    'items' => [
                        ['icon' => 'layers', 'title' => "Inventory & tags", 'body' => "Books, records, tools, the lot."],
                        ['icon' => 'place', 'title' => "Locations", 'body' => "Which room, which shelf, which box."],
                        ['icon' => 'calendar-repeat', 'title' => "Maintenance & loans", 'body' => "Service dates, and who borrowed what."],
                    ],
                ],
                [
                    'icon' => 'journal',
                    'title' => "Knowledge",
                    'body' => "What you have learned, written down where you will find it.",
                    'items' => [
                        ['icon' => 'note', 'title' => "Notes", 'body' => "Write it down, link it to anyone."],
                        ['icon' => 'tasks', 'title' => "Lists", 'body' => "Gift ideas, packing, things to do."],
                        ['icon' => 'file', 'title' => "Folders & organisation", 'body' => "Group things the way you think."],
                    ],
                ],
            ],
            'spaces' => [
                'label' => "In every space",
                'items' => [
                    ['icon' => 'divider', 'title' => "Templates"],
                    ['icon' => 'vault', 'title' => "Vaults"],
                    ['icon' => 'link', 'title' => "Sharing"],
                    ['icon' => 'text', 'title' => "Languages"],
                    ['icon' => 'lock', 'title' => "Privacy"],
                ],
            ],
            'assistant' => [
                'label' => "New",
                'title' => "Use Monica with your AI assistant",
                'body' => "Ask about the people and things you keep in Monica. You choose which vaults it can read.",
                'question' => "When is Lucie’s birthday?",
                'answer' => "14 March, in three weeks. In January she mentioned wanting a new rain jacket.",
                'cta' => "Connect your assistant",
            ],
        ],

        // The docs menu: the handbook, the documentation and contributing,
        // each with three pages inside, a strip of quick links, and a card
        // for installing Monica on your own server. The destinations are in
        // _partials/docs-menu.blade.php, in the same order.
        'docsMenu' => [
            'label' => "Docs",
            'inside' => "Inside",
            'groups' => [
                [
                    'icon' => 'journal',
                    'title' => "Handbook",
                    'body' => "How the project is run, and why it is built the way it is.",
                    'items' => [
                        ['icon' => 'heart', 'title' => "Principles"],
                        ['icon' => 'coin', 'title' => "How Monica makes money"],
                        ['icon' => 'lock', 'title' => "Privacy and data"],
                    ],
                ],
                [
                    'icon' => 'note',
                    'title' => "Documentation",
                    'body' => "Everything you need to set up Monica and get the most out of it.",
                    'items' => [
                        ['icon' => 'check-circle', 'title' => "Getting started"],
                        ['icon' => 'settings', 'title' => "Self-hosting"],
                        ['icon' => 'key', 'title' => "API reference"],
                    ],
                ],
                [
                    'icon' => 'people',
                    'title' => "Contribute",
                    'body' => "Monica is open source. Help with code, words or a bug report.",
                    'items' => [
                        ['icon' => 'code', 'title' => "Source code"],
                        ['icon' => 'globe', 'title' => "Translations"],
                        ['icon' => 'info', 'title' => "Report a bug"],
                    ],
                ],
            ],
            'quick' => [
                'label' => "Quick links",
                'items' => [
                    ['icon' => 'layers', 'title' => "Changelog"],
                    ['icon' => 'tasks', 'title' => "Roadmap"],
                    ['icon' => 'mail', 'title' => "Support"],
                ],
            ],
            'start' => [
                'label' => "Start here",
                'title' => "Install Monica on your own server",
                'body' => "Your data stays on a machine you control. One Docker command, about ten minutes.",
                'command' => "docker run monica",
                'cta' => "Read the install guide",
            ],
        ],
        'resourcesMenu' => [
            'label' => "Resources",
            'guides' => [
                'icon' => 'journal',
                'title' => "Guides",
                'body' => "Practical ways to organize your life, relationships and memories.",
                'explore' => "Explore our guides",
                'topics' => [
                    ['icon' => 'people', 'title' => "Relationships & people"],
                    ['icon' => 'place', 'title' => "Home & possessions"],
                    ['icon' => 'text-lines', 'title' => "Personal knowledge"],
                    ['icon' => 'memory', 'title' => "AI & personal memory"],
                    ['icon' => 'lock', 'title' => "Privacy & data ownership"],
                ],
                'all' => "Browse all guides",
            ],
            'comparisons' => [
                'icon' => 'layers',
                'title' => "Comparisons",
                'body' => "Find the right software for your needs.",
                'label' => "Compare Monica",
            ],
            'tools' => [
                'label' => "Free tools",
                'vcardToCsv' => "vCard to CSV converter",
                'csvToVcard' => "CSV to vCard converter",
                'vcardViewer' => "vCard viewer",
                'vcardMerger' => "vCard merger",
            ],
        ],
    ],


    // ---------------------------------------------------------------- home
    //
    // The homepage, section by section, in page order. Every person in it is
    // from Friends, and only from Friends: the product picture is open on
    // Phoebe, the reminders and the agent are about Rachel, Chandler and Joey.
    // They keep their names in every language; what is said about them is
    // translated.
    //
    // A sentence with one word in bold is written as three pieces, before, bold
    // and after, so a translation can move the bold word to wherever its
    // grammar puts it without anyone writing markup in a copy file.
    'home' => [
        'hero' => [
            'pill' => "Rachel, Ross, Chandler, Joey, and the duck",
            'title' => "Monica is your personal CRM and database.",
            'subtitle' => "Store the people you know, the things you own, and everything you want to remember.",
            'lede' => "Private by design. Open source. Self-hostable. No ads, no data resale, no awkward “engagement” notifications.",
            'start' => "Start using Monica",
            'github' => "View on GitHub",
            'sales' => "Contact sales",
            'salesJoke' => "Just kidding.",
            'salesTruth' => "We have no sales team.",
        ],

        'product' => [
            // The product picture under the headline. The sidebar switches
            // between six real screens; each screen is read out as its label,
            // because it is a picture of the interface rather than a working copy.
            'screensLabel' => "Screens of Monica",
            'search' => "Search",
            'docs' => "Docs",
            'marketplace' => "Marketplace",
            'admin' => "Admin space",
            'vault' => "Personal",
            'sections' => ['vault' => "This vault", 'people' => "People", 'things' => "Things", 'knowledge' => "Knowledge"],
            'nav' => [
                'dashboard' => "Dashboard",
                'reminders' => "Reminders",
                'settings' => "Vault settings",
                'people' => "People",
                'animals' => "Animals",
                'groups' => "Groups",
                'possessions' => "All possessions",
                'knowledge' => "Knowledge",
            ],
            'settingsCrumb' => "Settings",

            'dashboard' => [
                'label' => "The dashboard of the Personal vault: life events year by year, the three favourite people and who was viewed recently.",
                'add' => "Add somebody",
                'stats' => ["25 people", "1 reminder this week", "3 favourites", "0 life events in the last three months"],
                'timeline' => "Your timeline",
                'attention' => "Needs your attention",
                'addEvent' => "Add a life event",
                'with' => "With",
                'years' => [
                    [
                        'count' => "1 entry",
                        'events' => [
                            ['title' => "A walk in the Hudson Highlands", 'date' => "15/05", 'place' => "Hudson Highlands, New York", 'body' => "Six miles, and Chandler carried both twins for the last two."],
                        ],
                    ],
                    [
                        'count' => "2 entries",
                        'events' => [
                            ['title' => "The twins start kindergarten", 'date' => "08/09", 'place' => "An elementary school, Westchester", 'body' => "Jack and Judy drove up to see them go in."],
                            ['title' => "Erica breaks her arm", 'date' => "11/06", 'place' => "A hospital, Westchester", 'body' => "Off the climbing frame, trying to beat Jack to the top. One night in hospital."],
                        ],
                    ],
                    [
                        'count' => "2 entries",
                        'events' => [
                            ['title' => "Swimming lessons", 'date' => "17/07", 'place' => "A pool, Westchester", 'body' => "Joey offered to teach them. Monica hired somebody."],
                            ['title' => "The twins catch chicken pox", 'date' => "14/02", 'place' => "The house in Westchester", 'body' => "Both at once, on Valentine’s Day. Phoebe brought the oatmeal."],
                        ],
                    ],
                ],
                'favourites' => "Favourite people",
                'recent' => "Recently viewed",
                'today' => "Today",
            ],

            'reminders' => [
                'label' => "The reminders of the Personal vault: one overdue call to Chandler Bing, then the next ones coming up, including Joey’s and Phoebe’s birthdays.",
                'tabs' => ["Coming up", "Sent", "History"],
                'groupedBy' => "Grouped by",
                'byWhen' => "When it is sent",
                'byContact' => "Contact",
                'overdue' => "Overdue",
                'overdueCount' => "1 reminder",
                'upcoming' => "Upcoming",
                'upcomingCount' => "12 reminders",
                'remembered' => "I remembered",
                'forgot' => "I forgot",
                'more' => "More",
                'items' => [
                    ['month' => "Nov", 'repeat' => "Every month", 'title' => "Call about the flat on Bedford Street", 'when' => "1 day ago"],
                    ['month' => "Dec", 'repeat' => "Every month", 'title' => "Call about the flat on Bedford Street", 'when' => "4 weeks from now"],
                    ['month' => "Dec", 'repeat' => "One time", 'title' => "Ask about Tulsa", 'when' => "1 month from now"],
                    ['month' => "Jan", 'repeat' => "Every year", 'title' => "Joey’s birthday", 'when' => "1 month from now"],
                    ['month' => "Feb", 'repeat' => "Every year", 'title' => "Phoebe’s birthday", 'when' => "3 months from now"],
                ],
            ],

            'settings' => [
                'label' => "The settings of the Personal vault: its name, description and colour, the template a new contact starts from, and how to export it.",
                'title' => "Vault settings",
                'intro' => "What Personal is called, what a new contact in it starts from, how to export it, and how to delete it.",
                'nameCard' => "What this vault is called",
                'name' => "Name",
                'description' => "Description",
                'optional' => "optional",
                'descriptionValue' => "Everybody I am related to, and the people who come with them.",
                'hint' => "One or two sentences.",
                'colour' => "Colour",
                'save' => "Save changes",
                'templateCard' => "What a new contact starts from",
                'template' => "Default template",
                'templateValue' => "Version 1 (latest)",
                'exportCard' => "Export this vault",
                'exportBody' => "One file holding the contacts, entities, relationships, life events, reminders and files of this vault, with the templates they use. It can be downloaded for seven days from Export and import.",
            ],

            'people' => [
                'label' => "The people in the Personal vault: three favourites, then everybody else, with their email, phone number and when you last spoke.",
                'title' => "People",
                'add' => "Add somebody",
                'filters' => ["Everybody", "Favourites", "Partial contacts"],
                'searchNames' => "Search names and nicknames",
                'categories' => "Categories",
                'categoryNames' => ["Family", "Close friend", "Friend", "Acquaintance"],
                'show' => "Show these people",
                'columns' => ["Name", "Email", "Phone number", "Last spoke"],
                'favourites' => "Favourites",
                'everybodyElse' => "Everybody else",
                'notYet' => "Not yet",
                'phoneKinds' => ['mobile' => "Mobile", 'home' => "Home", 'work' => "Work"],
            ],

            'possessions' => [
                'label' => "The possessions in the Personal vault: seven kept at My house, room by room, with a chef’s knife set and an engagement ring featured.",
                'title' => "All possessions",
                'add' => "Add a possession",
                'summary' => "10 possessions across 6 locations, $7,285 declared.",
                'locations' => "Locations",
                'manage' => "Manage",
                'all' => "All locations",
                'house' => "My house",
                'rooms' => ["Bathroom", "Bedroom", "Kitchen", "Living room", "Storage space"],
                'noSpot' => "No specific spot",
                'count' => "Possessions",
                'declared' => "Declared value",
                'total' => "$7,285",
                'featured' => "Featured here",
                'keptAt' => "Kept at My house",
                'featuredItems' => [
                    ['title' => "Chef’s knife set", 'meta' => "Kitchen · $520", 'body' => "Monica’s, from culinary school. Chandler is not allowed to touch them."],
                    ['title' => "Engagement ring", 'meta' => "Bedroom · $4,800", 'body' => "Chandler hid it in the champagne glass first, then thought better of it."],
                ],
                'items' => [
                    ['title' => "Bottle of Château Margaux", 'meta' => "Wine · Kitchen", 'value' => "$900"],
                    ['title' => "Chef’s knife set", 'meta' => "Tools and equipment · Kitchen", 'value' => "$520"],
                    ['title' => "Dishwasher", 'meta' => "Household appliances · Kitchen", 'value' => "$650"],
                    ['title' => "Foosball table", 'meta' => "Sports and outdoors · Living room", 'value' => "$300"],
                    ['title' => "Holiday Armadillo costume", 'meta' => "Clothing and accessories · Storage space", 'value' => "$75"],
                ],
            ],

            'knowledge' => [
                'label' => "Knowledge in the Personal vault: eight folders of notes and lists, from About me to Japan trip memories and the Wi-Fi information.",
                'searchNotes' => "Search notes and lists",
                'contents' => "Contents",
                'intro' => "Every folder, note and list in Knowledge. Notes also show their headings, so you can go straight to one.",
                'summary' => "8 folders, 17 notes, 13 lists",
                'notesAndLists' => ":count notes and lists",
                'note' => "Note",
                'list' => "List of :count items",
                'edited' => "Edited 2 minutes ago",
                'folders' => [
                    [
                        'name' => "Personal",
                        'items' => [
                            ['title' => "About me", 'headings' => ["The short version", "Things people should know"]],
                            ['title' => "Favorite things", 'headings' => []],
                            ['title' => "Life goals", 'headings' => ["Work", "Home"]],
                            ['title' => "Personal preferences", 'headings' => []],
                        ],
                    ],
                    [
                        'name' => "Travel",
                        'items' => [
                            ['title' => "Countries visited", 'headings' => []],
                            ['title' => "Japan trip memories", 'headings' => ["Tokyo", "Kyoto"]],
                            ['title' => "Places to visit", 'headings' => []],
                            ['title' => "Travel wishlist", 'headings' => []],
                        ],
                    ],
                    [
                        'name' => "Home",
                        'items' => [
                            ['title' => "Appliances", 'headings' => []],
                            ['title' => "Home maintenance", 'headings' => ["This season"]],
                            ['title' => "Maintenance schedule", 'headings' => []],
                            ['title' => "Wi-Fi information", 'headings' => []],
                        ],
                    ],
                    [
                        'name' => "Health and fitness",
                        'items' => [
                            ['title' => "Health goals", 'headings' => []],
                            ['title' => "Workout history", 'headings' => []],
                            ['title' => "Workout routine", 'headings' => []],
                        ],
                    ],
                    [
                        'name' => "Books and movies",
                        'items' => [
                            ['title' => "Favorite books", 'headings' => []],
                            ['title' => "Movie recommendations", 'headings' => []],
                            ['title' => "Movies watched", 'headings' => []],
                            ['title' => "Reading list", 'headings' => []],
                        ],
                    ],
                ],
            ],

            'profile' => [
                'label' => "Chandler Bing’s page: his life events, his immediate family, the groups he belongs to and his reminders.",
                'pick' => "Chandler Bing’s page",
                'edit' => "Edit contact",
                'category' => "Category",
                'categoryValue' => "Family",
                'birthday' => "Birthday",
                'birthdayValue' => "08/04/1968",
                'lastInTouch' => "Last in touch",
                'never' => "never",
                'reminders' => "Reminders",
                'awaiting' => "1 awaiting an answer",
                'tabs' => ["Overview", "General", "Ways to connect", "Information", "Relationships"],
                'timeline' => "Timeline",
                // 2010 and 2009 are the dashboard's own events; 2007 is his alone.
                'earlier' => [
                    'count' => "2 entries",
                    'events' => [
                        ['title' => "The twins start preschool", 'date' => "05/09", 'place' => "A preschool, Westchester", 'body' => "Monica labelled everything. Chandler cried in the car."],
                        ['title' => "The family holiday in Montauk", 'date' => "12/07", 'place' => "Montauk, New York", 'body' => "The same beach house, ten years on. Nobody got stung."],
                    ],
                ],
                'familyTitle' => "Immediate family",
                'add' => "Add",
                'children' => "Children",
                'partner' => "Current partner",
                'groupsTitle' => "Groups",
                'addToGroup' => "Add to a group",
                'groups' => [
                    ['name' => "Central Perk regulars", 'meta' => "Since 22/09/1994"],
                    ['name' => "Apartment 20", 'meta' => "04/11/1999 to 06/05/2004"],
                    ['name' => "Apartment 19", 'meta' => "Roommate · Until 04/11/1999"],
                ],
                'left' => "Left",
                'reminderTabs' => ["All", "Overdue", "Today", "Upcoming"],
                'overdue' => "Overdue",
                'reminderWhen' => "11/11/2026 · yesterday",
            ],

            'group' => [
                'label' => "The page of the Central Perk regulars group: its seven members, a note to write about it, and what the group did together since 1994.",
                'title' => "Central Perk regulars",
                'description' => "The six of them on the orange couch, and the man behind the counter.",
                'members' => "7 people belong to it",
                'since' => "Since 22/09/1994",
                'edit' => "Edit the group",
                'tabs' => ["Overview", "Members", "Files"],
                'activity' => "Activity",
                'note' => "Note",
                'question' => "What do you want to remember about the group?",
                'placeholder' => "Where they usually meet, who has the spare key, what to bring.",
                'savedOn' => "Saved on the group only. It does not appear on anybody’s own page.",
                'save' => "Save the note",
                'remindersEmpty' => "Nothing to be reminded of. Something like organising the next game, or sending the holiday card.",
                'files' => "Files",
                'filesEmpty' => "A group photo, a schedule or a registration form, kept with the group.",
                'history' => "Shared history",
                'historyHint' => "What the group did together and what you noted about it, newest first.",
                // Newest first: 2004, 1999, 1994. A note has no place and nobody "with".
                'years' => [
                    [
                        'count' => "2 entries",
                        'events' => [
                            ['title' => "One last coffee on the orange couch", 'date' => "06/05", 'place' => "Central Perk, New York", 'body' => "Monica and Chandler moved out the same week. Gunther kept their mugs."],
                            ['title' => "Phoebe’s Thursday set", 'date' => "15/03", 'place' => "", 'body' => "Smelly Cat is the closer. Asking for it before then is not welcome."],
                        ],
                    ],
                    [
                        'count' => "1 entry",
                        'events' => [
                            ['title' => "Joey’s first review, read out loud", 'date' => "12/03", 'place' => "Central Perk, New York", 'body' => "Rachel read it twice. Joey framed the good half."],
                        ],
                    ],
                    [
                        'count' => "1 entry",
                        'events' => [
                            ['title' => "The first coffee together", 'date' => "22/09", 'place' => "Central Perk, New York", 'body' => "Rachel came in wearing a wedding dress. Everybody stayed."],
                        ],
                    ],
                ],
            ],
        ],

        'awards' => [
            'label' => "Strangers on the internet approve",
            'github' => "GitHub Trending: #1 Repository of the Day",
            'hn' => "Hacker News: #65 Most Voted Links of All Time",
            'ph' => "Product Hunt: #4 Product of the Day",
            'docker' => "Docker Hub: 14M downloads",
            // The popover under the GitHub badge, on hover or focus.
            'trendingPopover' => "We have reached Repo of the day, Repo of the week, Repo of the month and Repo of the year multiple times. It’s super cool, and used as an opening line on a date. Never works.",
            // The popover under the Hacker News badge: two paragraphs.
            'hnPopover' => [
                "If you don’t reach the first page of Hacker News, you haven’t really made it.",
                "We stayed two days as the #1 story on the homepage. Yes, it’s true.",
            ],
            // The popover under the Product Hunt badge, which links nowhere on purpose.
            'phPopover' => "Sorry, this link isn’t clickable. We were really popular on that site, but we hate Product Hunt and don’t want to send them any traffic.",
            // The popover under the Docker Hub badge.
            'dockerPopover' => "We are one of the few official Docker images. This is the holy grail for developers.",
        ],

        'agents' => [
            'eyebrow' => "MCP server and REST API",
            'title' => "Use Monica as your backend for your agents.",
            'body' => "While we do not have any AI built-in, and never will, we let your own agent access your data — if you want it.",
            'mcp' => "Explore MCP doc",
            'api' => "Explore API",
            'prompt' => "What should I get Rachel for her birthday?",
            'answer' => "Rachel’s birthday is in 23 days.",
            'saved' => "You saved two ideas in July:",
            'ideas' => ["The scarf she pointed at in Bloomingdale’s", "Anything but a list of pros and cons"],
            'ask' => "Log that I had coffee with Joey at Central Perk today.",
            'used' => "Used Monica",
            'reply' => "Done. Added “Coffee” to Chandler’s timeline for 11 October.",
        ],

        'features' => [
            'title' => "Some of the features we offer",
            'lede' => "Everything necessary to record what’s going on in your life",
            'reminders' => [
                'title' => "Birthdays, before they’re belated.",
                'body' => "Reminders for dates, calls and promises. By email, on time.",
                'rows' => [
                    ['name' => "Rachel Green", 'what' => "birthday", 'when' => "in 23 days"],
                    ['name' => "Chandler Bing", 'what' => "call back about Thanksgiving", 'when' => "tomorrow"],
                    ['name' => "Joey Tribbiani", 'what' => "pay back the rent", 'when' => "six years overdue"],
                ],
            ],
            'relationships' => [
                'title' => "Who’s who, and whose.",
                'body' => "Family trees, exes, godparents. Written as sentences.",
                'sentences' => [
                    ["Monica is ", "Ross’s", " sister."],
                    ["Ross is ", "Rachel’s", " lobster."],
                    ["Joey is ", "everyone’s", " roommate."],
                ],
            ],
            'gifts' => [
                'title' => "Gift ideas, saved in July.",
                'body' => "So December is not a panic.",
                'ideas' => ["A foosball table", "That book about dinosaurs"],
                'crossed' => "A list of pros and cons",
            ],
            'notes' => [
                'title' => "Notes you can find again.",
                'body' => "Search every note, on every person.",
                'query' => "allergic",
                'who' => "Ross:",
                'match' => "allergic to kiwi. Monica keeps forgetting.",
            ],
            'details' => [
                'title' => "Remembers the chick and the duck.",
                'body' => "Pets, kids, jobs, food preferences. The details that matter.",
                'fields' => [
                    ['label' => "Pets", 'value' => "A chick and a duck"],
                    ['label' => "Coffee", 'value' => "Central Perk, every day"],
                ],
            ],
            'vaults' => [
                'title' => "A vault for every circle.",
                'body' => "Family, friends, work. Kept apart, shared with whoever you invite.",
                'vaults' => [
                    ['name' => "Family", 'count' => "24 people"],
                    ['name' => "Friends", 'count' => "61 people"],
                    ['name' => "Central Perk", 'count' => "6 people"],
                ],
            ],
        ],

        'privacy' => [
            'eyebrow' => "Privacy",
            'title' => "Unlike all the other players in this field, we care about your privacy.",
            'aside' => "A lot.",
            'source' => [
                'title' => "Open source",
                'body' => "Audit our codebase to make sure we don’t do stupid things.",
                'comment' => "// What we share with third parties",
            ],
            'trackers' => [
                'title' => "No ads, no trackers bullshit",
                'body' => "Nothing to sell. Nobody to sell it to.",
                'label' => "Third-party requests",
                'rows' => ["Advertising", "Analytics", "Data brokers", "Fingerprinting"],
            ],
            'selfHost' => [
                'title' => "We recommend you self-host",
                'body' => "One Docker command. Your server, your rules, your privacy.",
                'pulling' => "Pulling image… done",
                'running' => "Running on your server",
            ],
        ],

        // Between the privacy and the pricing sections. The names under it come
        // from source/_press/selections.json. Never call them partners,
        // customers or people who recommend Monica.
        'press' => [
            'title' => "People talk about us.",
            'body' => "Since 2017, people all over the world have been writing about Monica and sharing their stories.",
            'count' => ":count+ mentions across the web",
            'link' => "Explore all mentions",
        ],

        // The prices themselves are not here: the Cloud card reads them from
        // `pricing.prices`, so the homepage and the pricing page cannot quote
        // two different numbers.
        'pricing' => [
            'badge' => "No ads",
            'badgeText' => "Your data is portable on every plan.",
            'title' => "Pay how you like. Or don’t.",
            'lede' => "Host it yourself for free, or let Monica run it for you.",
            'selfHost' => [
                'title' => "Self-host",
                'price' => "Free",
                'per' => "forever",
                'items' => ["Every feature, no limits", "One-command Docker deploy", "Full control of your data", "You are the IT department"],
                'cta' => "Read the docs",
            ],
            'cloud' => [
                'title' => "Cloud",
                'billingLabel' => "Billing period",
                'monthly' => "Monthly",
                'yearly' => "Yearly",
                'perMonth' => "per month",
                'perYear' => "per year",
                'yearlyNote' => "Two months free",
                'lifetime' => "Lifetime",
                'once' => "one time",
                'lifetimeNote' => "No recurring payments",
                'items' => ["Managed hosting", "Automatic updates and backups", "Unlimited people and vaults", "Cancel any time"],
                'cta' => "Start using Monica",
            ],
        ],

        'faq' => [
            'title' => "Questions, answered.",
            'items' => [
                ['q' => "Is this a sales CRM?", 'a' => "No. Nobody here has a pipeline. Monica is for family, friends and the people you mean to keep in touch with."],
                ['q' => "Is self-hosting really free?", 'a' => "Yes. Every feature, no limits, licensed AGPL-3.0. You bring the server."],
                ['q' => "Who can see my data?", 'a' => "You, and whoever you invite to a vault. No ads, no trackers, no data resale. Self-host and it never leaves your server."],
                ['q' => "Can I move between cloud and self-hosted?", 'a' => "Yes, both ways. Export everything, import it on the other side."],
                ['q' => "Does it work with my AI agent?", 'a' => "If it speaks MCP, yes. There is also a full REST API for everything else."],
            ],
        ],
    ],

    'pricing' => [
        // The four prices, as a reader sees them. Everything below quotes them
        // through :free, :monthly, :yearly and :lifetime, and the homepage
        // reads them from here, so a price change is one edit per language
        // (plus `plans` in config.php, for the structured data).
        'prices' => [
            'free' => "$0",
            'monthly' => "$9",
            'yearly' => "$90",
            'lifetime' => "$250",
        ],

        'hero' => [
            'badge' => "No per-contact fees",
            'badgeText' => "Pay monthly, yearly, once, or never.",
            'title' => "Pricing you won’t need a reminder for.",
            'lede' => "Host it yourself for nothing. Let Monica host it for :monthly a month or :yearly a year. Or pay :lifetime once and never think about it again. The price is the same whether you know ten people or ten thousand.",
        ],

        'selfHost' => [
            'eyebrow' => "Option one · free",
            'title' => "Self-host it. It’s free, and it’s the whole thing.",
            'body' => "Monica is open source. One Docker command and it runs on your own machine: your server, your rules, every feature. No trial, no locked tier, no licence key.",
            'items' => [
                "Free forever, AGPL licensed",
                "Every feature hosted Monica has",
                "Your data never leaves your hardware",
                "Updates when you decide to pull them",
            ],
            'cta' => "Read the self-hosting guide",
            'terminal' => [
                'comment' => "# Pull it, run it, done.",
                'pulling' => "Pulling monica:latest…",
                'starting' => "Starting the database…",
                'running' => "Running at http://localhost:8080",
                'outro' => "# Now go and add your mother.",
            ],
        ],

        'plans' => [
            'title' => "Three ways in. All fair.",
            'lede' => "Run it yourself, pay as you go, or pay once. Every plan has every feature. You are only choosing who looks after the server.",
            'footnote' => "Prices in USD. Taxes added at checkout where required. No per-contact, per-reminder or per-vault charges on any plan.",

            'selfHost' => [
                'title' => "Self-host",
                'body' => "For people who already have a server, or want an excuse to.",
                'per' => "forever",
                'items' => [
                    "Full source code, AGPL",
                    "Unlimited contacts and vaults",
                    "You run backups and updates",
                    "Community support",
                ],
                'cta' => "Self-hosting guide",
            ],

            'hosted' => [
                'title' => "Hosted",
                'badge' => "Most chosen",
                'body' => "For people who want Monica to just be there.",
                'billingLabel' => "Billing period",
                'monthly' => "Monthly",
                'yearly' => "Yearly",
                'perMonth' => "/ month",
                'perYear' => "/ year",
                'yearlyNote' => "2 months free",
                'items' => [
                    "Unlimited contacts, reminders, vaults",
                    "Automatic updates and daily backups",
                    "Reminders delivered by email",
                    "Email support from real people",
                    "Cancel any time, export everything",
                ],
                'cta' => "Start with Monica",
            ],

            'lifetime' => [
                'title' => "Lifetime",
                'badge' => "Pay once",
                'body' => "For people who would rather not think about it again.",
                'per' => "once",
                'items' => [
                    "Everything in Hosted",
                    "One payment, no renewals",
                    "Every future version included",
                    "Move to self-hosted whenever you like",
                ],
                'cta' => "Pay once, :lifetime",
            ],
        ],

        'calculator' => [
            'eyebrow' => "The relationship-based pricing calculator",
            'title' => "How much should your social life cost?",
            'lede' => "Tell it about the people in your life. It weighs eleven deeply personal factors and produces a fair, tailored, entirely scientific price.",

            'sliders' => [
                'people' => ['label' => "People you would like to remember", 'help' => "Dunbar says 150. Dunbar has not met your extended family."],
                'birthdays' => ['label' => "Birthdays you forgot last year", 'help' => "Including the one you remembered at 11:48pm."],
                'coffee' => ['label' => "Times you said “we should grab coffee”", 'help' => "And then did not grab coffee."],
                'cousins' => ['label' => "Cousins’ children you cannot name", 'help' => "You know there is a Leo. Possibly two."],
                'reminders' => ['label' => "Reminders you would set", 'help' => "Monica sends every one of them."],
                'mum' => ['label' => "Calls to your mother, per month", 'help' => "She has noticed either way."],
            ],

            'toggles' => [
                'pretend' => ['label' => "You have pretended to remember a name", 'help' => "“Hey… you.”"],
                'notes' => ['label' => "You keep notes on people in your phone", 'help' => "Monica is that idea, with dates attached."],
                'dentist' => ['label' => "You know your dentist’s first name", 'help' => "Impressive, honestly."],
                'belated' => ['label' => "You have sent a “happy belated”", 'help' => "Everyone has. Some more than others."],
            ],

            'social' => [
                'label' => "Your social life",
                'help' => "Applied as a multiplier, because that is how multipliers work.",
                'options' => [
                    'hermit' => "Hermit",
                    'reasonable' => "Reasonable",
                    'mayor' => "Mayor of the town",
                ],
            ],

            'quote' => "Your personalised quote",
            'planLabel' => "Plan",
            'plans' => [
                'monthly' => "Monthly",
                'yearly' => "Yearly",
                'lifetime' => "Lifetime",
            ],

            // :count is a slider's value, :rate a made-up price per unit.
            'lines' => [
                'base' => [
                    'monthly' => "Monica, monthly",
                    'yearly' => "Monica, yearly",
                    'lifetime' => "Monica, lifetime",
                ],
                'people' => ":count people × :rate",
                'reminders' => ":count reminders",
                'birthdays' => ":count forgotten birthdays × :rate guilt",
                'coffee' => ":count theoretical coffees × :rate",
                'cousins' => ":count unnamed cousins’ kids × :rate",
                'mum' => ":count calls to mum × :rate credit",
                'pretend' => "Name-pretending surcharge",
                'notes' => "Migration from your notes app",
                'dentist' => "Dentist familiarity bonus",
                'belated' => "“Happy belated” recovery fee",
                'multiplier' => "Social life multiplier ×:rate",
                'included' => "included",
                'free' => "free",
            ],

            'subtotal' => "Subtotal",
            'refund' => "Relationship-based pricing",
            'refundHelp' => "Not a thing at Monica. Removed in full.",
            'total' => "Your total",
            'per' => [
                'monthly' => "/ month",
                'yearly' => "/ year",
                'lifetime' => "once",
            ],

            'verdicts' => [
                'birthdays' => ":count birthdays next year, all covered.",
                'coffee' => "Go and have one of those coffees.",
                'mum' => "Call your mother. The quote will wait.",
                'default' => "Same as everyone else. That is the point.",
            ],

            'cta' => "Lock in this suspicious price",
            'reset' => "Forget everything and start again",
            'footnote' => "Every line above is made up except the total. Monica costs the same whether you know three people or three thousand, remember every birthday or none of them.",
        ],

        'promises' => [
            'people' => [
                'title' => "Never priced per person",
                'body' => "Meeting someone new should not cost you anything. Contacts, reminders and vaults are unlimited on every plan.",
            ],
            'export' => [
                'title' => "Leave with everything",
                'body' => "Export your whole account whenever you like, and take it to a self-hosted Monica or anywhere else. Cancelling is one button.",
            ],
            'openSource' => [
                'title' => "Open source since 2017",
                'body' => "Paying for hosting pays for the servers and the people who keep building Monica, including for everyone who hosts it themselves.",
            ],
        ],

        'ninety' => [
            'eyebrow' => ":yearly in perspective",
            'title' => "What else costs ninety dollars?",
            'lede' => "A year of hosted Monica, set beside the things people usually spend it on after forgetting something.",
            'about' => "~ :yearly",
            'items' => [
                'bouquets' => ['title' => "Three apology bouquets", 'body' => "One per forgotten birthday. The petrol station kind, bought on the way."],
                'gift' => ['title' => "One express-shipped belated gift", 'body' => "Most of the cost is the shipping. All of it is the guilt."],
                'coffees' => ['title' => "Eighteen coffees", 'body' => "The ones you said you would grab. Monica reminds you to actually grab one."],
                'streaming' => ['title' => "Six months of a streaming service", 'body' => "The one you forgot you were subscribed to."],
                'cards' => ['title' => "A card for every cousin", 'body' => "Plus the stamps. Plus finding out where they live now."],
                'dinner' => ['title' => "Dinner for two, no dessert", 'body' => "Where you finally ask how they have been, and listen."],
                'addressBook' => ['title' => "A replacement address book", 'body' => "Leather, nicely made, and lost again by spring."],
                'monica' => ['title' => "A year of remembering everyone", 'body' => "Birthdays, kids’ names, how the job interview went. That one is Monica."],
            ],
            'footnote' => "Prices are approximate and drawn from experience. A year of Monica is exactly :yearly.",
        ],

        'faq' => [
            'eyebrow' => "Questions about paying",
            'title' => "Frequently asked, rarely forgotten.",
            'intro' => "Every answer starts with the short version. Open the long one if the short one made you suspicious.",
            'search' => "Search questions",
            'categoriesLabel' => "Filter questions by topic",
            'categories' => [
                'all' => "All",
                'money' => "Money",
                'plans' => "Plans",
                'selfHosting' => "Self-hosting",
                'data' => "Your data",
                'leaving' => "Leaving",
            ],
            'progress' => [
                'none' => "0 of :total read. Start anywhere.",
                'some' => ":count of :total read.",
                'many' => ":count of :total read. You now know more about this than most people who sign up.",
                'all' => "All :total read. You could answer the support inbox.",
            ],
            'random' => "Ask me something random",
            'emptyTitle' => "No question matches that",
            'emptyBody' => "Try a shorter word, or write to support. Real people read it.",
            'items' => [
                ['cat' => 'money', 'q' => "How much does Monica cost?", 'short' => "Nothing, :monthly, :yearly or :lifetime.", 'a' => "Self-hosting is free. Hosted Monica is :monthly a month or :yearly a year. Lifetime is :lifetime, paid once. Every option includes every feature."],
                ['cat' => 'money', 'q' => "Is the price per user or per contact?", 'short' => "Neither.", 'a' => "One account pays one price. Add as many contacts, reminders, vaults and notes as you like. Meeting new people should never cost you money."],
                ['cat' => 'money', 'q' => "Are taxes included?", 'short' => "Added at checkout where required.", 'a' => "If your country requires sales tax or VAT, it is shown before you pay, so the number you agree to is the number you are charged."],
                ['cat' => 'money', 'q' => "Can I pay in another currency?", 'short' => "Prices are in US dollars.", 'a' => "Your card provider converts at checkout. The amount in dollars stays the same from year to year."],
                ['cat' => 'money', 'q' => "Will the price increase?", 'short' => "Not for the plan you already have.", 'a' => "If prices change for new customers, existing subscriptions keep their price. You are told well in advance, by email, with the actual number."],
                ['cat' => 'money', 'q' => "Do you offer discounts?", 'short' => "Yearly is two months cheaper.", 'a' => "Paying yearly costs :yearly instead of $108. Students and non-profits can write to support. Self-hosting remains the biggest discount of all: 100%."],
                ['cat' => 'plans', 'q' => "Do you offer lifetime plans?", 'short' => "Yes. :lifetime, once.", 'a' => "Lifetime is hosted Monica with no renewals. It includes every future version for as long as hosted Monica exists, and you can move to self-hosting at any time."],
                ['cat' => 'plans', 'q' => "Is the hosted version different from the self-hosted version?", 'short' => "Same Monica.", 'a' => "Same code, same features. The only difference is who runs the server, applies the updates and keeps the backups."],
                ['cat' => 'plans', 'q' => "Do you offer an enterprise plan?", 'short' => "No.", 'a' => "Monica is a personal CRM for your own life. A sales team would be better served by a sales tool."],
                ['cat' => 'selfHosting', 'q' => "Is Monica really open source?", 'short' => "Yes, since 2017.", 'a' => "The full source is public under the AGPL. You can read it, run it, change it and contribute to it."],
                ['cat' => 'selfHosting', 'q' => "Is self-hosting free?", 'short' => "Completely.", 'a' => "No licence key, no feature gate, no trial. You pay for your own server, if you have one, and your own time."],
                ['cat' => 'selfHosting', 'q' => "Can I move from hosted to self-hosted?", 'short' => "Yes, whenever you like.", 'a' => "Export your account and import it into your own Monica. The format is the same on both sides, so nothing is lost on the way."],
                ['cat' => 'selfHosting', 'q' => "Does subscribing support the open-source project?", 'short' => "Directly.", 'a' => "Hosting revenue pays for servers and for the people who keep developing Monica, including the parts self-hosters use for free."],
                ['cat' => 'data', 'q' => "Is my payment information stored by Monica?", 'short' => "No.", 'a' => "Payments are handled by the payment processor. Monica never sees or stores your card number."],
                ['cat' => 'data', 'q' => "Is my data used for advertising?", 'short' => "Never.", 'a' => "There are no ads, no trackers and no third parties reading what you write about your family."],
                ['cat' => 'data', 'q' => "Is my data used to train AI models?", 'short' => "No.", 'a' => "What you write about the people in your life is not training material, for Monica or for anyone Monica works with."],
                ['cat' => 'data', 'q' => "Are backups included?", 'short' => "Daily, on hosted plans.", 'a' => "Hosted and Lifetime accounts are backed up every day. On a self-hosted Monica, backups are yours to schedule."],
                ['cat' => 'data', 'q' => "Can I export everything?", 'short' => "Everything.", 'a' => "Contacts, notes, reminders, relationships, files. Export is available on every plan, including after you cancel."],
                ['cat' => 'leaving', 'q' => "Can I cancel at any time?", 'short' => "Yes, with one button.", 'a' => "No phone call, no retention form. Your account stays usable until the end of the period you paid for."],
                ['cat' => 'leaving', 'q' => "Are there cancellation fees?", 'short' => "No.", 'a' => "Cancelling costs nothing. Neither does coming back."],
                ['cat' => 'leaving', 'q' => "What happens if my payment fails?", 'short' => "Nothing disappears.", 'a' => "You get an email and a grace period to update your card. Your data stays exactly where it was."],
                ['cat' => 'leaving', 'q' => "How do refunds work?", 'short' => "Ask within 30 days.", 'a' => "If Monica is not for you, write to support within 30 days of paying and the payment is refunded in full."],
                ['cat' => 'leaving', 'q' => "Can I delete my account?", 'short' => "Yes, permanently.", 'a' => "Deleting your account removes your data from the servers. Backups containing it expire on their normal schedule."],
            ],
        ],
    ],

    'personalCrm' => [
        'eyebrow' => "A practical guide",
        'title' => "What is a personal CRM?",
        'lede' => "A personal CRM is a private place to remember the context around the people in your life: what they told you, what matters to them, and what you meant to follow up on.",
        'intro' => "Unlike a sales CRM, it is built for relationships, not pipelines. The point is not to manage people. It is to give your memory a little help so you can show up with more context.",

        'toc' => [
            'label' => "In this guide",
            'items' => [
                ['id' => 'definition', 'title' => "The short definition"],
                ['id' => 'comparison', 'title' => "How it differs from other tools"],
                ['id' => 'contents', 'title' => "What you can keep in one"],
                ['id' => 'fit', 'title' => "Who it helps"],
                ['id' => 'approaches', 'title' => "The main approaches"],
                ['id' => 'history', 'title' => "Where it came from"],
                ['id' => 'privacy', 'title' => "Privacy and ethics"],
                ['id' => 'hosting', 'title' => "Cloud or self-hosted"],
                ['id' => 'choosing', 'title' => "How to choose"],
                ['id' => 'monica', 'title' => "Monica's approach"],
            ],
        ],

        'definition' => [
            'label' => "The short definition",
            'title' => "A personal CRM remembers more than contact details.",
            'body' => "Your address book can tell you Sam's phone number. A personal CRM can remind you that Sam is training for a half marathon, that her daughter is called Maya, and that you promised to send the name of that book.",
            'body2' => "It connects facts to the history of a relationship. Depending on the tool, that can include notes, conversations, activities, important dates, reminders, relationships between people, and custom information you decide matters.",
            'aside' => "A useful personal CRM helps you remember. It does not decide how much a person is worth.",
        ],

        'comparison' => [
            'label' => "Three different jobs",
            'title' => "An address book, a personal CRM, and a traditional CRM are not the same thing.",
            'body' => "All three store information about people, but they are built around different questions. Calling them all contact management hides the important part: what the information is for.",
            'cards' => [
                [
                    'title' => "Address book",
                    'question' => "How can I reach this person?",
                    'body' => "Names, phone numbers, email addresses, postal addresses, and perhaps a birthday. Simple, familiar, and enough for many people.",
                ],
                [
                    'title' => "Personal CRM",
                    'question' => "What context do I want to remember?",
                    'body' => "The person, your relationship, what has happened, and what you want to remember or do later.",
                ],
                [
                    'title' => "Traditional CRM",
                    'question' => "How is this customer relationship progressing?",
                    'body' => "Leads, accounts, deals, service requests, revenue, team activity, and the stages of a business process.",
                ],
            ],
            'tableTitle' => "Personal CRM vs traditional CRM",
            'tableHeadings' => ["", "Personal CRM", "Traditional CRM"],
            'rows' => [
                ["Primary purpose", "Remember personal context and follow through", "Coordinate sales, marketing, or customer service"],
                ["People represented", "Friends, family, neighbours, colleagues, and other people in your life", "Leads, customers, accounts, and business contacts"],
                ["Typical information", "Relationships, memories, conversations, dates, notes, and reminders", "Deals, revenue, campaigns, support history, and pipeline stages"],
                ["Success looks like", "You have the context you need when it matters", "A business process moves forward and can be measured"],
                ["Usually used by", "One person, sometimes a household", "A company or team"],
            ],
            'closing' => "Traditional CRMs are useful tools for the job they were designed to do. The trouble starts when sales language and incentives are carried into private life. Your friends are not leads, and a quiet month is not a stalled pipeline.",
        ],

        'contents' => [
            'label' => "What goes inside",
            'title' => "Keep enough context to be useful. No more than that.",
            'body' => "A personal CRM can become a detailed record of someone else's life. That is a reason to be selective, not a reason to fill every available field. Store information because it helps you remember or follow through, not because the software gives you an empty box.",
            'groups' => [
                ['title' => "Identity and contact details", 'body' => "Names, pronouns, phone numbers, email addresses, locations, and the names a person actually uses."],
                ['title' => "Relationships", 'body' => "How you know someone, the people connected to them, and family or household relationships that help the rest make sense."],
                ['title' => "Important dates", 'body' => "Birthdays, anniversaries, moves, graduations, or any date that matters to that person or to your shared history."],
                ['title' => "Conversations and notes", 'body' => "What you talked about, a recommendation they made, a concern they shared, or a detail you do not want to ask for a third time."],
                ['title' => "Activities and memories", 'body' => "Meals, calls, trips, visits, projects, and other moments you may want to place in time later."],
                ['title' => "Commitments and reminders", 'body' => "A promise you made, a borrowed item, a gift idea, or a reminder to ask how something went."],
            ],
            'note' => "Sensitive information deserves a higher bar. If recording it would feel like a betrayal when read back to the person, that feeling is useful information.",
        ],

        'example' => [
            'label' => "A small example",
            'title' => "What using a personal CRM actually looks like",
            'body' => "The useful part is usually ordinary. It is less about building a perfect database and more about closing small loops your memory would otherwise leave open.",
            'steps' => [
                ["number" => "01", 'title' => "A friend mentions an interview", 'body' => "You make a short note after the conversation. Not a transcript, just the context you want to remember."],
                ["number" => "02", 'title' => "You set a reminder", 'body' => "The reminder is attached to the person and appears after the interview, when asking about it will be useful."],
                ["number" => "03", 'title' => "You follow up with context", 'body' => "You ask how it went because you care. The software remembered the timing; the relationship is still yours."],
            ],
        ],

        'fit' => [
            'label' => "Fit",
            'title' => "Some people need one. Plenty of people do not.",
            'body' => "A personal CRM earns its place only if it solves a real memory or follow-through problem. It should reduce mental load, not create a new administrative hobby.",
            'goodTitle' => "It may help if you…",
            'good' => [
                "care about more people than you can reliably keep in working memory;",
                "have friends or family spread across cities, countries, or life stages;",
                "regularly forget names, dates, promises, or the details people share;",
                "mentor, volunteer, organize a community, or care for an extended family;",
                "want one private place for relationship context scattered across notes and calendars.",
            ],
            'notTitle' => "You probably do not need one if…",
            'not' => [
                "your address book and calendar already cover what you forget;",
                "maintaining records feels heavier than the problem they solve;",
                "you only want a place for phone numbers and birthdays;",
                "you want team pipelines, mass outreach, sales forecasting, or customer analytics. A traditional CRM is a better fit for those jobs.",
            ],
        ],

        'approaches' => [
            'label' => "A useful framework",
            'title' => "Personal CRMs make different tradeoffs.",
            'body' => "Personal CRM is a loose category, not a standard specification. The approaches below are a way to compare products, not official industry labels. Many tools combine several of them.",
            'items' => [
                ['title' => "Networking first", 'body' => "Built around professional connections, introductions, and staying in touch. Useful when work depends on many long-running relationships, but it can import sales language into personal life."],
                ['title' => "Automation first", 'body' => "Pulls context from email, calendars, social accounts, or other services. It reduces manual entry, while asking for broader access and sometimes collecting more than you intended."],
                ['title' => "Productivity first", 'body' => "Treats follow-ups as tasks and recurring reminders. Clear and actionable, though a relationship can start to feel like an inbox if every interaction becomes an obligation."],
                ['title' => "Memory first", 'body' => "Centres notes, activities, dates, and shared history. It asks for more intentional input, but you decide what becomes part of the record."],
                ['title' => "Personal database", 'body' => "Lets you design your own records, fields, and connections. Flexible enough for unusual lives, with more setup and maintenance in return."],
            ],
        ],

        'history' => [
            'label' => "A short history",
            'title' => "Personal CRM borrowed business software's memory, then changed its purpose.",
            'body' => "There is no agreed inventor of the personal CRM. The category grew gradually from address books, contact managers, business CRM software, and personal information tools.",
            'items' => [
                ['date' => "Before software", 'title' => "People kept relationship context on paper", 'body' => "Address books, correspondence files, calendars, and annotated cards separated contact details from the unreliable business of remembering everything else."],
                ['date' => "1987", 'title' => "Contact management reaches personal computers", 'body' => "Act! dates its first contact management product to 1987. Early tools were often described as digital Rolodexes before CRM became the common term."],
                ['date' => "Mid 1990s", 'title' => "CRM becomes a business category", 'body' => "Academic histories place the emergence of the term customer relationship management in the mid 1990s, as contact records became part of wider sales and service systems."],
                ['date' => "1999 onward", 'title' => "CRM moves to the cloud", 'body' => "Salesforce launched in 1999 with web-based CRM. Cloud software made shared records, automatic updates, and integrations normal parts of the category."],
                ['date' => "2010s", 'title' => "Personal CRM becomes a recognizable label", 'body' => "New products applied some of the same ideas to an individual's professional and private relationships. By 2019, the category was established enough to attract both enthusiasm and discomfort about optimizing friendship."],
            ],
            'sourcesLabel' => "Sources for this timeline",
            'sources' => [
                ['label' => "Act! company history", 'url' => 'https://www.act.com/about-us/'],
                ['label' => "Academic history of CRM", 'url' => 'https://www.sciencedirect.com/science/article/pii/S0963868707000182'],
                ['label' => "Salesforce company history", 'url' => 'https://www.salesforce.com/company/our-story'],
                ['label' => "Axios on personal CRM in 2019", 'url' => 'https://www.axios.com/2019/08/27/startups-new-frontier-optimizing-your-friendships'],
            ],
        ],

        'privacy' => [
            'label' => "Privacy and ethics",
            'title' => "Your account is about you. Much of the information inside it is about other people.",
            'body' => "That makes a personal CRM unusually sensitive. It may contain addresses, family connections, private conversations, health details, or memories that were shared in confidence. A password is necessary, but good judgment starts before anything is saved.",
            'principles' => [
                ['title' => "Collect less", 'body' => "Keep what has a clear purpose. More complete is not automatically more useful."],
                ['title' => "Respect the original context", 'body' => "Information shared in a private conversation does not become fair game for enrichment, analysis, or wider distribution because you can copy it."],
                ['title' => "Know where automation sends data", 'body' => "Email sync, transcription, enrichment, and AI features may involve other services. Check what leaves the application, why, for how long, and whether it is used to train models."],
                ['title' => "Plan for loss and departure", 'body' => "Use strong access controls and backups. Make sure you can export your data in a useful format and delete it when you leave."],
                ['title' => "Write for the possible reader", 'body' => "A good test is whether you could explain a note to the person it describes without hiding behind the software."],
            ],
            'closing' => "A personal CRM is not inherently caring or creepy. The difference is often what you collect, how it got there, who can access it, and what you do with it.",
        ],

        'hosting' => [
            'label' => "Where it runs",
            'title' => "Cloud and self-hosting move responsibility around.",
            'body' => "A hosted service asks a provider to operate the application. Self-hosting gives you control over the server and removes that provider from day-to-day operation. Neither choice is automatically safer. Security depends on updates, access controls, backups, monitoring, and the people responsible for them.",
            'tableHeadings' => ["", "Hosted service", "Self-hosted"],
            'rows' => [
                ["Maintenance", "The provider runs and updates the service", "You install, update, and monitor it"],
                ["Control", "You work within the provider's product and policies", "You control the server, configuration, and deployment"],
                ["Backups", "Usually managed by the provider; verify what is included", "You configure, protect, and test them"],
                ["Availability", "Usually accessible without managing infrastructure", "Depends on the infrastructure you operate"],
                ["Data location", "Depends on the provider and its subprocessors", "Depends on the server and services you choose"],
                ["Best fit", "You want the tool without running a service", "You have the skill and desire to operate it yourself"],
            ],
            'note' => "Self-hosting gives you more control. It also gives you more ways to make a serious mistake. Choose it because you want the responsibility, not because the label alone feels secure.",
        ],

        'choosing' => [
            'label' => "Before choosing a tool",
            'title' => "Start with the habit you want, then inspect the software.",
            'body' => "The longest feature list rarely tells you which personal CRM will survive contact with your actual life. A modest tool you keep using is more useful than a perfect system you avoid opening.",
            'questions' => [
                ['title' => "What do you want help remembering?", 'body' => "Names and dates require a different tool from detailed history, follow-up reminders, or a flexible personal database."],
                ['title' => "How much work will capture take?", 'body' => "Decide whether you prefer deliberate manual notes, broad automatic imports, or something between them."],
                ['title' => "What access does it request?", 'body' => "Check whether it reads email, calendars, contacts, social accounts, or messages, and whether each permission is necessary."],
                ['title' => "How does it use AI?", 'body' => "Find out what data is sent to which model provider, what is retained, whether training is allowed, and whether the feature can be disabled."],
                ['title' => "Can you leave?", 'body' => "Look for complete export, understandable formats, account deletion, and a credible plan for the product's long-term maintenance."],
                ['title' => "Who operates it?", 'body' => "Compare the convenience of a hosted service with the control and work of self-hosting. Include backups and updates in the decision."],
                ['title' => "Can it match your relationships?", 'body' => "Rigid fields may be simple. Custom records may fit better. Choose the amount of flexibility you will actually use."],
            ],
        ],

        'monica' => [
            'label' => "Monica's point of view",
            'title' => "Memory over automation. Relationships over networking.",
            'body' => "Monica is one answer to the personal CRM question, not the definition of the category. It began with a simple idea: remember the details that help you care for friends and family, without turning those people into prospects or handing their lives to an advertising system.",
            'principles' => [
                ['title' => "Context matters more than contact data", 'body' => "Monica connects people to notes, activities, reminders, important dates, and the relationships around them."],
                ['title' => "You choose what enters the record", 'body' => "Monica favours intentional memory over invisible enrichment. The goal is not to ingest every possible signal."],
                ['title' => "Ownership is part of the product", 'body' => "Monica is open source, can be self-hosted, and provides a hosted option for people who do not want to run a server."],
                ['title' => "Different lives need different structures", 'body' => "Monica lets you shape its records and connections around your own life, while keeping the project's privacy and ownership principles."],
            ],
            'currentCta' => "See what Monica can remember",
            'privacyCta' => "Read Monica's privacy policy",
            'finalTitle' => "A personal CRM should help you pay attention, then get out of the way.",
            'finalBody' => "If Monica's approach fits the way you want to remember people, you can use the hosted service or run the open-source application yourself.",
            'primaryCta' => "Start using Monica",
            'secondaryCta' => "View Monica on GitHub",
        ],

        'faq' => [
            'label' => "Common questions",
            'title' => "A few honest answers before you build a second brain for your social life.",
            'items' => [
                ['q' => "Is using a personal CRM creepy?", 'a' => [
                    "It can be. Quietly collecting sensitive information, importing private conversations without care, or scoring people crosses reasonable boundaries for many people.",
                    "A small, private set of notes and reminders can also be an ordinary memory aid. What you collect, how it got there, and how you use it matter more than the label.",
                ]],
                ['q' => "Can I use my contacts app, calendar, or notes instead?", 'a' => "Yes. If those tools solve the problem, keep using them. A personal CRM becomes useful when you want the person, context, history, and follow-up connected in one place."],
                ['q' => "Is a personal CRM only for professional networking?", 'a' => "No. Some products are built mainly for professional relationships. Others focus on friends, family, community, or a mixture. The right choice depends on the relationships and habits you actually have."],
                ['q' => "Is self-hosting more private?", 'a' => "It can reduce the number of service providers involved and give you more control. It does not configure updates, backups, encryption, or access controls for you. Privacy and security still depend on how the system is operated."],
                ['q' => "How much information should I record?", 'a' => "Start with the minimum that solves your problem. Dates, a few notes, and the occasional reminder are enough for many people. Add structure only when it earns its maintenance cost."],
            ],
        ],
    ],

    /**
     * The people in the drawings on the feature pages. Every drawing reads a
     * name from here, so a name is spelled one way per language.
     * `listSeparator` joins a list of names in running text.
     */
    'cast' => [
        'rachel' => ['first' => "Rachel", 'full' => "Rachel Green"],
        'ross' => ['first' => "Ross", 'full' => "Ross Geller"],
        'monica' => ['first' => "Monica", 'full' => "Monica Geller"],
        'chandler' => ['first' => "Chandler", 'full' => "Chandler Bing"],
        'joey' => ['first' => "Joey", 'full' => "Joey Tribbiani"],
        'phoebe' => ['first' => "Phoebe", 'full' => "Phoebe Buffay"],
    ],
    'listSeparator' => ", ",

    /**
     * The templates page, "Your contacts, your way". Every picture on it is a
     * drawing of the product, so each one carries a `label` that a screen
     * reader reads instead of the drawing itself.
     *
     * The field names and field types are shared by several drawings, so they
     * are written once under `fields` and `types`.
     */
    'templates' => [
        'fields' => [
            'cake' => "Favourite cake",
            'cannotEat' => "Cannot eat",
            'coffee' => "Coffee order",
            'shoeSize' => "Shoe size",
            'nameDay' => "Name day",
            'giftIdeas' => "Gift ideas",
            'idea' => "Idea",
            'given' => "Already given",
            'howWeMet' => "How we met",
        ],
        'types' => [
            'shortText' => "Short text",
            'longText' => "Long text",
            'number' => "Number",
            'multipleChoice' => "Multiple choice",
            'recurringDate' => "Recurring date",
            'repeater' => "Repeater",
            'checkbox' => "Checkbox",
        ],
        'section' => "Little things worth remembering",
        'addField' => "Add a field",
        'fieldCount' => ":count fields",
        'publish' => "Publish this version",
        'draft' => "Draft",
        'published' => "Published",
        'friends' => "Friends",

        'hero' => [
            'title' => "Your contacts, your way.",
            'lede' => "Remember what matters to you. Build contact templates with your own fields, sections and tabs, so every person’s page has room for the details you want to keep.",
            'cta' => "Create your account",
            'label' => "Rachel Green’s contact page in Monica, open on the Little things tab, beside the section of the Friends template that gives the page its fields.",
            'meta' => "Friends template · added 3 years ago",
            'tabs' => ["General", "Ways to connect", "Little things", "Plans"],
            'values' => [
                'cake' => "Cheesecake from Mama’s Little Bakery, Chicago",
                'cannotEat' => ["Lobster", "Raw onion"],
                'coffee' => "Latte, at Central Perk",
                'shoeSize' => "38",
            ],
            'story' => "Ran into Central Perk soaking wet, in a wedding dress, the day she left Barry at the altar. She moved in that night.",
            'behind' => "The template behind it",
        ],

        'birthday' => [
            'title' => "A birthday is useful. So is knowing their favourite cake.",
            'body' => "An address book keeps phone numbers. You might also want to remember how you met, what someone is working towards, or which food they cannot eat.",
            'close' => "With Monica, you choose what belongs on your contact pages.",
            'label' => "An address book entry holding a phone number and a birthday, and Ross Geller’s page in Monica, which also holds his favourite cake, how you met, what he is working towards and what he cannot eat.",
            'addressBook' => "An address book",
            'rows' => [
                ['label' => "Phone", 'value' => "+1 212 555 0174"],
                ['label' => "Birthday", 'value' => "18 October 1967"],
            ],
            'monica' => [
                ['label' => "Birthday", 'value' => "18 October · in three weeks"],
                ['label' => "Favourite cake", 'value' => "Carrot cake, extra walnuts"],
                ['label' => "How we met", 'value' => "Monica’s brother, back in college"],
                ['label' => "Working towards", 'value' => "Tenure at NYU"],
                ['label' => "Cannot eat", 'value' => ["Kiwi", "Lobster"]],
            ],
        ],

        'people' => [
            'title' => "Different people. Different details.",
            'close' => "Create different templates for the people in your life. Each one can have its own structure.",
            'cards' => [
                [
                    'title' => "Friends",
                    'body' => "Their favourite things, plans for the summer, and the story of how you met.",
                    'label' => "A contact page built from a Friends template, with the tabs Favourites, Summer and Our story.",
                    'tabs' => ["Favourites", "Summer", "Our story"],
                    'rows' => [
                        ['label' => "Band", 'value' => "Khruangbin"],
                        ['label' => "Book", 'value' => "The Remains of the Day"],
                        ['label' => "Summer plan", 'value' => "Cycling the Loire, July"],
                    ],
                ],
                [
                    'title' => "Family",
                    'body' => "The traditions they care about, important dates, and the recipe they keep promising to send.",
                    'label' => "A contact page built from a Family template, with the tabs Traditions, Dates and Recipes.",
                    'tabs' => ["Traditions", "Dates", "Recipes"],
                    'rows' => [
                        ['label' => "Christmas Eve", 'value' => "Oysters, then midnight mass"],
                        ['label' => "Name day", 'value' => "26 July"],
                        ['label' => "Promised recipe", 'value' => "Grand-mère’s clafoutis"],
                    ],
                ],
                [
                    'title' => "Professional contacts",
                    'body' => "Their area of expertise, where you first spoke, and the subject you wanted to pick up next time.",
                    'label' => "A contact page built from a template for professional contacts, with the tabs Work, Ways to connect and Next time.",
                    'tabs' => ["Work", "Ways to connect", "Next time"],
                    'rows' => [
                        ['label' => "Expertise", 'value' => "Supply chains in food retail"],
                        ['label' => "First spoke", 'value' => "Lyon, at a logistics panel"],
                        ['label' => "Pick up next time", 'value' => "Her cold-chain pilot"],
                    ],
                ],
            ],
        ],

        'room' => [
            'title' => "Make room for what matters.",
            'body' => [
                "Add fields for text, dates, numbers or a choice from a list. Give them names that make sense to you.",
                "Gather related fields into sections, arrange those sections in tabs, and put everything in the order you prefer. For details that come in multiples, use a repeating group.",
            ],
            'close' => "A section called “Little things worth remembering”? Entirely reasonable.",
            'label' => "The template editor in Monica, with a draft of the Friends template open on its Little things page. The Cannot eat field is selected, and the panel beside it shows its name, its type and its list of choices.",
            'version' => "v2 · based on v1",
            'saved' => "Saved 4 seconds ago",
            'import' => "Import a section",
            'pages' => [
                ['name' => "General", 'count' => 5],
                ['name' => "Little things", 'count' => 6],
                ['name' => "Plans", 'count' => 3],
            ],
            'addPage' => "Add a page",
            'field' => "Field",
            'name' => "Name",
            'type' => "Type",
            'choices' => "Choices",
            'choiceList' => ["Peanuts", "Gluten", "Shellfish", "Dairy", "Raw onion"],
            'addChoice' => "Add a choice",
            'note' => "What you change applies to this draft only.",
        ],

        'reuse' => [
            'title' => "Build it once. Use it again.",
            'body' => [
                "A template gives several contact pages the same structure. Each person keeps their own information.",
                "Add “How we met” to your friends template, and you have a place for a different story on every friend’s page. Choose a default template for each vault to give new contacts the right starting point.",
            ],
            'label' => "One How we met field in the Friends template, filled in with a different story on three friends’ pages, and the Friends template chosen as the default for new contacts in the Friends vault.",
            'template' => "Friends template",
            'stories' => [
                'rachel' => "Ran into Central Perk in a wedding dress.",
                'ross' => "Monica’s brother, back in college.",
                'joey' => "Answered the ad for Chandler’s spare room.",
            ],
            'default' => "Default template",
            'defaultBody' => "New contacts in the Friends vault start here",
        ],

        'versions' => [
            'title' => "Change your mind without losing your notes.",
            'body' => [
                "You may want to add a detail, rename a field or move a section. Your templates can change with you.",
                "Prepare a draft and publish it when it is ready. Existing contacts stay on their current version until you choose to update them.",
                "Remove a field from a template, and the information you already entered is kept. You can still find it, and it returns to the page if you bring the field back.",
            ],
            'label' => "The version history of a template, with a draft v3 waiting to be published while 34 contacts stay on v2, and Rachel Green’s page keeping her shoe size from a field that was removed, with a button to bring the field back.",
            'history' => "Version history",
            'rows' => [
                ['version' => "v3", 'text' => "Added “Name day”, renamed “Allergies” to “Cannot eat”", 'status' => 'draft'],
                ['version' => "v2", 'text' => "Published 2 June · 34 contacts", 'status' => 'published'],
                ['version' => "v1", 'text' => "Published 9 January · 3 contacts", 'status' => null],
            ],
            'notice' => "Publishing v3 leaves 34 contacts on v2 until you update them.",
            'values' => [
                'cake' => "Cheesecake from Mama’s Little Bakery",
                'coffee' => "Latte, at Central Perk",
            ],
            'kept' => "Kept from a removed field",
            'restore' => "Bring the field back",
        ],

        'share' => [
            'title' => "Share the template. Keep the details to yourself.",
            'body' => [
                "Made something useful? Export a whole template or a single section for someone else to import into their account.",
                "The file contains the structure you built, including its labels and choice lists. Your contacts and their information stay with you.",
            ],
            'label' => "Exporting the Little things worth remembering section. The file holds the section, its six field labels and types and the Cannot eat choice list. Your 34 contacts and everything written on their pages stay with you.",
            'export' => "Export this section",
            'inFile' => "In the file",
            'inFileItems' => ["The section and its name", "6 field labels and types", "The “Cannot eat” choice list"],
            'stays' => "Stays with you",
            'staysItems' => ["Your 34 contacts", "Everything written on their pages"],
            'file' => "little-things-worth-remembering.json · 3 KB",
            'download' => "Download",
        ],

    ],

    /**
     * The details page, "Remember the details that matter". Every picture on
     * it is a drawing of the product, so each one carries a `label` that a
     * screen reader reads instead of the drawing itself. The people are the
     * Friends characters, whose names are not translated and live in the
     * partials.
     */
    'details' => [
        'hero' => [
            'eyebrow' => "Contact details",
            'title' => "The little things deserve a place.",
            'lede' => "Their number is in your phone. Their favourite flowers, their new partner’s name and what they told you last time might be harder to find.",
            'body' => "Keep the details that help you remember the person, on a page you can come back to.",
            'cta' => "Start using Monica",
            'people' => "Explore People",
            'label' => "Rachel’s contact details, favourite flowers and a note about her new role.",
            'screen' => [
                'birthday' => "May 5",
                'lastInTouch' => "4 days ago",
                'hobbies' => ["Theatre", "Travel"],
                'topics' => "Fashion, and the people who make it",
                'idea' => "Lilies",
                'ideaNote' => "Her favourite flowers",
                'dishes' => "Trifle, without the beef",
                'drinks' => "Latte",
                'note' => "Started a new role; ask how the first week went.",
                'noteAdded' => "Added 18/11/2026",
            ],
        ],
        'ui' => [
            'vault' => "Personal",
            'people' => "People",
            'birthday' => "Birthday",
            'lastInTouch' => "Last in touch",
            'reminders' => "Reminders",
            'noneWaiting' => "none waiting",
            'editContact' => "Edit contact",
            'edit' => "Edit",
            'interests' => "Interests",
            'hobbies' => "Hobbies",
            'topics' => "Topics this person loves",
            'giftIdeas' => "Gift ideas",
            'ideas' => "Ideas",
            'notes' => "Notes",
            'freeNotes' => "Free-form notes",
            'atTable' => "At the table",
            'dishes' => "Favourite dishes",
            'drinks' => "Favourite drinks",
            'diet' => "Dietary preferences",
            'allergies' => "Allergies to know about",
            'notRecorded' => "Not recorded",
            'landmarks' => "Personal landmarks",
            'languagesSpoken' => "Languages spoken",
            'contactDetails' => "Contact details",
            'emails' => "Emails",
            'phones' => "Phones",
            'personal' => "Personal",
            'home' => "Home",
            'work' => "Work",
            'howWeMet' => "How we met",
            'place' => "Place or context",
            'introducedBy' => "Introduced by",
            'friendsTemplate' => "Friends and family",
            'professionalTemplate' => "Professional network",
            'currentRole' => "Current role",
            'jobRole' => "Job role",
            'organisation' => "Organisation",
            'industry' => "Industry",
            'hospitality' => "Hospitality",
            'workContact' => "Work contact details",
            'workAddress' => "Work address",
            'changeName' => "Change the name",
            'name' => "Name",
            'nameHelp' => "Ways of writing the same name. The one you select is shown in lists, page titles, notifications and initials.",
            'displayName' => "Display name",
            'phoneticNote' => "A pronunciation cannot be the name the contact is shown under.",
            'remove' => "Remove",
            'addForm' => "Add another way to write this name",
            'friendsTabs' => ["Overview", "Everyday", "Tastes and attentions", "Relationships"],
            'professionalTabs' => ["Overview", "Professional profile", "Relationship", "Relationships"],
            'finds' => "Searching for any of these names finds Phoebe.",
        ],
        'useful' => [
            'title' => "A useful detail does not have to be a big detail.",
            'body' => "How you met. How someone takes their coffee. What they cannot eat. The name of the cat who keeps interrupting your calls.",
            'closing' => "Save the context you actually use. A few thoughtful details can be more helpful than a page full of empty fields.",
            'label' => "Two sections of Phoebe Buffay’s page: how you met, and what she eats and drinks, with no allergies recorded.",
            'screen' => [
                'place' => "Singing outside Central Perk",
                'drinks' => "Herbal tea",
                'diet' => "Vegetarian",
            ],
        ],
        'templates' => [
            'title' => "Give different people different pages.",
            'body' => "You might keep a role and company for a colleague, shared interests for a friend, or care information for an animal. :link let you choose the tabs, sections and fields that fit.",
            'linkLabel' => "Contact templates",
            'body2' => "Use a starting template or build your own. Add structure when it helps; leave it out when it does not.",
            'label' => "Two contact templates showing different details for a friend and a professional contact.",
            'more' => "See how contact templates work",
            'screen' => [
                'rachelBirthday' => "May 5, 1969",
                'rachelLanguages' => ["English", "Italian"],
                'guntherRole' => "Manager",
            ],
        ],
        'names' => [
            'title' => "Names deserve room too.",
            'body' => "Keep a person’s name in the forms they use, with another written form or a pronunciation guide where useful. Choose the saved form you want to see throughout Monica.",
            'link' => "Explore names, languages and formats",
            'label' => "The name panel on Phoebe’s edit page: her name as written, the one she is shown under, the same name in Cyrillic, and how it is pronounced.",
            'screen' => [
                'english' => "English · Latin · Written form",
                'russian' => "Russian · Cyrillic · Written form",
                'ipa' => "English · Pronunciation (International Phonetic Alphabet)",
            ],
        ],
        'context' => [
            'title' => "Put the details in context.",
            'body' => "The people around someone and the things you have shared help the rest of the page make sense. Add :relationships, then keep shared experiences in their :timeline.",
            'relationships' => "relationships",
            'timeline' => "timeline",
            'body2' => "For household instructions or a recipe you want to keep by topic, use :notes. They have their own home, separate from a contact’s notes.",
            'notes' => "Knowledge notes",
        ],
        'assistant' => [
            'title' => "Find the detail when the conversation needs it.",
            'prompt' => "“Find Rachel’s contact page in Monica and check her favourite flowers.”",
            'body' => "A :link can look up supported contact information through your connection. Access to sensitive fields depends on the permissions you give it.",
            'linkLabel' => "compatible AI assistant",
            'name' => "Your assistant",
            'connected' => "Monica connected",
            'answer' => "Lilies. They are saved as a gift idea on Rachel’s page, with the note “Her favourite flowers”.",
            'label' => "A question to an assistant about Rachel’s favourite flowers, and its answer from Monica.",
        ],
        'faq' => [
            'title' => "A few useful answers.",
            'items' => [
                [
                    'q' => "Do I have to fill every field?",
                    'a' => "No. Keep as much or as little as you need. You can change the structure with a template.",
                ],
                [
                    'q' => "Can I hide sensitive details on screen?",
                    'a' => "You can mark supported fields as sensitive. This helps prevent accidental exposure; it does not make the contents inaccessible to someone signed in to your account. :link.",
                    'link' => [
                        'label' => "See the privacy features",
                        'page' => "privacyFeatures",
                    ],
                ],
            ],
        ],
        'cta' => [
            'title' => "Leave yourself something useful for next time.",
            'body' => "A name, a note and one less thing to hold in your head.",
            'button' => "Start using Monica",
        ],
    ],

    'reminders' => [
        // Words more than one drawing uses.
        'remembered' => "I remembered",
        'forgot' => "I forgot",
        'overdue' => "Overdue",
        'today' => "Today",
        'add' => "Add a reminder",
        'day' => "Day",
        'at' => "At",
        'timeZone' => "Time zone",
        'repeats' => "Repeats",
        'says' => "It will say",
        'optional' => "optional",

        'hero' => [
            'title' => "Remember to reach out.",
            'lede' => "A birthday. A big day. A friend you have been meaning to call.",
            'close' => "Set a reminder in Monica and get a nudge when it is time.",
            'cta' => "Create your account",
            'label' => "The reminders in a Personal vault in Monica, three this week. Overdue: call Phoebe, two days ago, with buttons to answer I remembered or I forgot. In the next seven days: ask Joey about the audition on Tuesday, and Chandler’s birthday in five days. Beside it, the email Monica sends on Tuesday at 09:00 to remind you about Joey, with a button to open his page.",
            'vault' => "Personal",
            'count' => "3 reminders this week",
            'overdueTitle' => "Overdue",
            'overdue' => [
                ['text' => "Call Phoebe", 'when' => "2 days ago"],
            ],
            'upcomingTitle' => "Next seven days",
            'upcoming' => [
                ['text' => "Ask Joey about the audition.", 'when' => "Tuesday"],
                ['text' => "Chandler’s birthday", 'when' => "5 days from now"],
            ],
            'inbox' => "In your inbox, Tuesday 09:00",
            'from' => "From Monica",
            'email' => "You asked to be reminded about Joey Tribbiani today.",
            'open' => "Open Joey’s page",
        ],

        'once' => [
            'title' => "Joey’s audition is on Tuesday.",
            'lead' => "You cannot get him the part. You can remember to ask how it went.",
            'body' => "Add a reminder to Chandler’s page, choose the day and time, and write what you want Monica to tell you: “Ask Joey about the audition.”",
            'label' => "Adding a reminder on Joey Tribbiani’s page in Monica: on Tuesday 14 October at 18:00, it will say “Ask Joey about the audition.” It happens once.",
            'heading' => "Add a reminder for Joey",
            'day' => "Tuesday 14 October",
            'at' => "18:00",
            'says' => "Ask Joey about the audition.",
            'summary' => "Reminder on :when, once.",
            'when' => "Tuesday 14 October at 18:00",
            'cancel' => "Cancel",
        ],

        'yearly' => [
            'title' => "Some dates come around every year.",
            'body' => "Save Chandler’s birthday and turn on a reminder for that date. Monica will remind you on the day, each year.",
            'close' => "If you correct the date later, the reminder follows it.",
            'label' => "Chandler Bing’s birthday in Monica, 8 April 1968, with a reminder turned on for the date. It repeats every year at 09:00, New York time, and will say “Chandler’s birthday”. The next one is on 8 April 2027.",
            'birthday' => "Birthday",
            'date' => "8 April 1968",
            'noYear' => "I do not know the year",
            'remind' => "Remind me about this date",
            'repeats' => "Every year",
            'at' => "09:00",
            'zone' => "New York",
            'says' => "Chandler’s birthday",
            'summary' => "Next reminder on :when, on the day.",
            'when' => "8 April 2027 at 09:00",
        ],

        'habit' => [
            'title' => "Make keeping in touch a habit.",
            'lead' => "Call Phoebe every month. Catch up with Rachel every three weeks.",
            'body' => "Reminders can happen once, or repeat every few weeks, months or years. Choose a rhythm that makes sense for each person.",
            'label' => "Two repeating reminders in Monica: call Phoebe, every month, next on 3 November, and catch up with Rachel, every three weeks, next on 24 October. Beside them, the menu that chooses how a reminder repeats, set to every 3 weeks.",
            'rows' => [
                ['text' => "Call Phoebe", 'detail' => "3 November · in three weeks · Every month"],
                ['text' => "Catch up with Rachel", 'detail' => "24 October · in eleven days · Every 3 weeks"],
            ],
            'options' => ["Once", "Every week", "Every 3 weeks", "Every month", "Every year"],
            // The option drawn as chosen, counted from zero.
            'chosen' => 2,
        ],

        'zone' => [
            'title' => "Your time, wherever they are.",
            'lead' => "Each reminder has its own time and time zone.",
            'body' => "If Ross is away in London, you can set a reminder around his day. It keeps that time zone even if you travel or change your own settings.",
            'label' => "A reminder in Monica to wish Ross Geller luck with the lecture, on Thursday 23 October at 08:30, London time. That is 08:30 for Ross in London and 03:30 for you in New York.",
            'heading' => "Wish Ross luck with the lecture",
            'day' => "Thursday 23 October",
            'at' => "08:30",
            'zone' => "London",
            'them' => "Ross in London",
            'you' => "You in New York",
            'yours' => "03:30",
        ],

        'channels' => [
            'title' => "Choose how the nudge reaches you.",
            'lead' => "Receive reminders by email or while you are using Monica.",
            'body' => "Telegram and text messages are also available when enabled on your Monica instance. Choose the channels that work for you, and send yourself a test to check they are connected.",
            'label' => "Notification settings in Monica. Email is connected, with a button to send a test. Notifications in Monica are on. Telegram and text messages are enabled on this instance, each with a button to connect.",
            'heading' => "Notifications",
            'sub' => "Where your reminders reach you",
            'rows' => [
                ['name' => "Email", 'detail' => "monica@geller.example", 'status' => "Connected", 'action' => "Send a test"],
                ['name' => "In Monica", 'detail' => "The bell at the top of every page", 'status' => "On"],
                ['name' => "Telegram", 'detail' => "Enabled on this instance", 'action' => "Connect"],
                ['name' => "Text message", 'detail' => "Enabled on this instance", 'action' => "Connect"],
            ],
        ],

        'answer' => [
            'title' => "Did you remember?",
            'body' => "When a reminder’s day arrives, you can tell Monica how it went.",
            'remembered' => [
                'body' => "You called Chandler, wished Rachel a happy birthday, or asked Joey about the audition. Mark it as remembered from the day itself.",
                'label' => "A reminder due today in Monica: ask Joey about the audition, Tuesday 14 October at 18:00, one time, with a button to answer I remembered.",
                'reminder' => "Ask Joey about the audition.",
                'detail' => "Tuesday 14 October · 18:00 · One time",
            ],
            'forgot' => [
                'body' => "The day got away from you. From the following day, you can mark it as forgotten.",
                'label' => "An overdue reminder in Monica: Phoebe’s birthday, 16 February, two days ago. It repeats every year and comes around again on 16 February 2027. Buttons answer I remembered or I forgot.",
                'reminder' => "Phoebe’s birthday",
                'detail' => "16 February · 2 days ago · Every year · next on 16 February 2027",
            ],
            'notes' => [
                "Your answer moves that occurrence into your history. Leave it unanswered, and it stays overdue so you can come back to it.",
                "For repeating reminders, the next date still comes around. Forgetting Phoebe’s birthday this year does not cancel next year’s nudge.",
            ],
        ],

        'attention' => [
            'title' => "See what needs your attention.",
            'body' => [
                "Find a person’s reminders on their page, or open your vault’s reminders to see everyone together.",
                "See what is overdue, what is due today, and what is coming up. Look back through your history to see the reminders you remembered and the ones you forgot.",
            ],
            'label' => "A vault’s reminders page in Monica. Of 24 reminders in the last 12 months, 75% were remembered and 25% forgotten. Filters for all 5, overdue 1, today 1, upcoming 3 and history 18. Overdue: call Phoebe, 11 October, two days ago, every month. Upcoming, soonest first: ask Joey about the audition tomorrow, catch up with Rachel in eleven days, and Chandler’s birthday on 8 April 2027, which follows his birthday.",
            'heading' => "Reminders",
            'stats' => [
                ['value' => "75%", 'label' => "remembered"],
                ['value' => "25%", 'label' => "forgot"],
            ],
            'period' => "of 24 reminders in the last 12 months",
            'filters' => ["All", "Overdue", "Today", "Upcoming", "History"],
            'overdueNote' => "The day has passed without an answer.",
            'overdue' => ['text' => "Call Phoebe", 'detail' => "11 October · 2 days ago · Every month"],
            'upcomingTitle' => "Upcoming",
            'upcomingNote' => "Soonest first.",
            'upcoming' => [
                ['text' => "Ask Joey about the audition.", 'detail' => "14 October · tomorrow · One time"],
                ['text' => "Catch up with Rachel", 'detail' => "24 October · in eleven days · Every 3 weeks"],
                ['text' => "Chandler’s birthday", 'detail' => "8 April 2027 · 6 months from now · Every year · Follows Birthday"],
            ],
        ],

        'cta' => [
            'title' => "A little help with the follow-through.",
            'body' => "You thought of calling Chandler. Give that thought a day and time.",
            'button' => "Create your account",
        ],
    ],

    'timeline' => [
        // Words more than one drawing uses.
        'with' => "With :names",
        'add' => "Add a life event",
        'optional' => "optional",

        'hero' => [
            'title' => "Keep the moments worth remembering.",
            'intro' => "Dinner with friends. A new job. The afternoon everyone still talks about.",
            'lede' => "Record what happened, who was there, and the details you want to keep. Monica brings those moments together in a timeline you can return to.",
            'cta' => "Create your account",
            'label' => "The timeline of a Personal vault in Monica, 102 entries, with 2 that need your attention. In 2026: Thanksgiving at Monica’s on 26 November, at 90 Bedford Street, New York, where Joey wore the stretchy trousers and nobody mentioned the trifle, with Rachel, Ross, Chandler, Joey and Phoebe. And a coffee with Phoebe on 3 October that was meant to be quick, until three hours later she had planned your whole spring. Beside it, from earlier that year, Monica and Chandler’s wedding on 15 May: at the Moondance Diner, then the roof, with Joey as officiant, ordained online, and 43 guests.",
            'vault' => "Personal",
            'tabs' => ["Your timeline", "Needs your attention"],
            'year' => "2026",
            'count' => "2 entries",
            'events' => [
                ['title' => "Thanksgiving at Monica’s", 'date' => "26/11", 'place' => "90 Bedford Street, New York", 'note' => "Joey wore the stretchy trousers. Nobody mentioned the trifle."],
                ['title' => "Coffee with Phoebe", 'date' => "03/10", 'note' => "Meant to be quick. Three hours later, she had planned my whole spring."],
            ],
            'earlier' => "Earlier that year",
            'wedding' => [
                'title' => "Monica and Chandler’s wedding",
                'type' => "Marriage · 15 May",
                'facts' => [
                    ['label' => "Where", 'value' => "The Moondance Diner, then the roof"],
                    ['label' => "Officiant", 'value' => "Joey, ordained online"],
                ],
                'more' => "and 38 more",
            ],
        ],

        'milestones' => [
            'title' => "Big milestones. Ordinary Tuesdays.",
            'body' => [
                "Monica and Chandler’s wedding deserves an entry. So does a coffee with Phoebe that turned into a three-hour conversation.",
                "Choose from 40 built-in event types, including calls, meals, visits, trips and new jobs. There is room for everyday moments as well as the occasions everyone puts in a calendar.",
            ],
            'label' => "The first step of adding a life event in Monica: choose what happened. Five categories, with Relationships and family selected, and its event types: call, message, meal, visit, time together, marriage and birth, each with the number of fields it asks for.",
            'step' => "Step 1 of 2 · Choose what happened",
            'categoriesTitle' => "Categories",
            'categories' => ["Relationships and family", "Work and education", "Health and wellbeing", "Leisure and culture", "Travel and experiences"],
            'types' => [
                ['name' => "Call", 'fields' => "3 fields"],
                ['name' => "Message", 'fields' => "3 fields"],
                ['name' => "Meal", 'fields' => "3 fields"],
                ['name' => "Visit", 'fields' => "2 fields"],
                ['name' => "Time together", 'fields' => "1 field"],
                ['name' => "Marriage", 'fields' => "3 fields"],
                ['name' => "Birth", 'fields' => "1 field"],
            ],
        ],

        'moment' => [
            'title' => "One moment. Everyone who was there.",
            'lead' => "Thanksgiving at Monica’s involved Rachel, Ross, Chandler, Joey and Phoebe. You should only have to record it once.",
            'body' => "Add the people who took part, and the event appears on each person’s timeline. If you update the details later, the same change appears on every timeline it belongs to.",
            'label' => "Thanksgiving at Monica’s, 26 November 2026, recorded once with Rachel, Ross, Chandler, Joey and Phoebe. Below it, three of their timelines, each showing the same Thanksgiving: Rachel’s, above a call on 12 November; Joey’s, above an audition on 14 October; and Phoebe’s, above a coffee with Phoebe on 3 October.",
            'event' => "Thanksgiving at Monica’s",
            'when' => "26 November 2026 · recorded once",
            'date' => "26/11",
            'timeline' => ":name’s timeline",
            // The entry under Thanksgiving on each timeline, in the order the
            // template draws them: Rachel, Joey, Phoebe.
            'before' => ["Call · 12/11", "Audition · 14/10", "Coffee with Phoebe · 03/10"],
        ],

        'story' => [
            'title' => "Keep more than the date.",
            'lead' => "Where did you go? What made it memorable?",
            'body' => "Add a place, a description and the details that fit the occasion. A walk in the Hudson Highlands becomes more than a date when you remember that Chandler carried both twins for the last two miles.",
            'close' => "Write a short line or keep the whole story.",
            'label' => "The second step of adding a life event in Monica, the details of time together: a walk in the Hudson Highlands, New York, on 15 May 2010. The description is being written: six miles, and Chandler carried both twins for the last two. Ross explained the rock formations the whole way up. Lunch at the ridge.",
            'heading' => "Time together",
            'step' => "Step 2 of 2 · The details",
            'what' => ['label' => "What happened", 'value' => "A walk in the Hudson Highlands"],
            'when' => ['label' => "When", 'value' => "15 May 2010"],
            'where' => ['label' => "Where", 'value' => "Hudson Highlands, New York"],
            'description' => ['label' => "Description", 'value' => "Six miles, and Chandler carried both twins for the last two. Ross explained the rock formations the whole way up. Lunch at the ridge."],
            'back' => "Back",
            'add' => "Add the life event",
        ],

        'years' => [
            'title' => "Look back, year by year.",
            'body' => [
                "Your vault’s timeline brings the events you recorded together, with the most recent first and older entries grouped by year.",
                "Follow the story from swimming lessons to the first day of school. Open a person’s page to see the events they took part in.",
            ],
            'close' => "The dates give you the order. Your notes bring the memories back.",
            'label' => "A timeline in Monica, most recent first, grouped by year. 2010: a walk in the Hudson Highlands on 15 May. 2009: the twins start kindergarten on 8 September, and Erica breaks her arm on 11 June. 2008: swimming lessons on 17 July. Each entry has its place and a note.",
            // Newest first. Each event's icon and colour is in the template,
            // in this order.
            'years' => [
                ['year' => "2010", 'count' => "1 entry", 'events' => [
                    ['title' => "A walk in the Hudson Highlands", 'date' => "15/05", 'place' => "Hudson Highlands, New York", 'note' => "Six miles, and Chandler carried both twins for the last two."],
                ]],
                ['year' => "2009", 'count' => "2 entries", 'events' => [
                    ['title' => "The twins start kindergarten", 'date' => "08/09", 'place' => "An elementary school, Westchester", 'note' => "Jack and Judy drove up to see them go in."],
                    ['title' => "Erica breaks her arm", 'date' => "11/06", 'place' => "A hospital, Westchester", 'note' => "Off the climbing frame, trying to beat Jack to the top."],
                ]],
                ['year' => "2008", 'count' => "1 entry", 'events' => [
                    ['title' => "Swimming lessons", 'date' => "17/07", 'place' => "A pool, Westchester", 'note' => "Joey offered to teach them. Monica hired somebody."],
                ]],
            ],
        ],

        'traditions' => [
            'title' => "Make room for your own traditions.",
            'lead' => "“Meal” works. “Monica’s Thanksgiving” might fit better.",
            'body' => "Create your own event types, organise them into categories, and choose an icon and colour so they are easy to spot. You can also change the types Monica provides or switch off the ones you do not use.",
            'label' => "The life event types in Monica. Two of your own in the category Our traditions, Monica’s Thanksgiving and Christmas tree night, then Meal, supplied by Monica, and Interview, switched off. Beside them, Monica’s Thanksgiving being edited: offered when recording, a gift icon, an orange colour picked from eight, in the category Our traditions.",
            'heading' => "Life event types",
            'add' => "Add a type",
            'category' => "Our traditions",
            'types' => [
                ['name' => "Monica’s Thanksgiving"],
                ['name' => "Christmas tree night"],
                ['name' => "Meal", 'badge' => "Supplied"],
                ['name' => "Interview", 'status' => "Switched off"],
            ],
            'offered' => "Offered when recording",
            'icon' => "Icon",
            'colour' => "Colour",
            'categoryLabel' => "Category",
        ],

        'fields' => [
            'title' => "Choose the details each event holds.",
            'lead' => "A call and a Thanksgiving dinner need different details.",
            'body' => [
                "For calls with Rachel, you might keep the channel and a note about what you discussed. For Thanksgiving, you might add who hosted, what you brought, and whether Joey finished the turkey.",
                "Add your own fields, arrange them in groups, and choose which are required. Changes apply to events you record from then on; earlier entries keep the fields they were recorded with.",
            ],
            'label' => "The fields of two life event types in Monica. Call has three: channel, a dropdown of phone, video or voice call in an app; direction, a dropdown; and what you discussed, long text. Monica’s Thanksgiving has three in a group called The dinner: who hosted, a contact, required; what you brought, short text; and did Joey finish the turkey, a dropdown of yes, no or with help, being edited. Saving applies to events recorded from now on, and last year’s entry keeps its fields.",
            'count' => "3 fields",
            'required' => "Required",
            'call' => [
                'name' => "Call",
                'rows' => [
                    ['label' => "Channel", 'type' => "Dropdown", 'options' => ["Phone", "Video", "Voice call in an app"]],
                    ['label' => "Direction", 'type' => "Dropdown"],
                    ['label' => "What you discussed", 'type' => "Long text"],
                ],
            ],
            'thanksgiving' => [
                'name' => "Monica’s Thanksgiving",
                'group' => "The dinner",
                'rows' => [
                    ['label' => "Who hosted", 'type' => "Contact"],
                    ['label' => "What you brought", 'type' => "Short text"],
                    ['label' => "Did Joey finish the turkey?", 'type' => "Dropdown", 'options' => ["Yes", "No", "With help"]],
                ],
                'note' => "Applies to events you record from now on. Last year’s entry keeps its fields.",
                'save' => "Save changes",
            ],
        ],
    ],

    /** The people page: who someone is to you, and the way into the feature pages about them. */
    'people' => [
        'hero' => [
            'eyebrow' => "People",
            'title' => "Remember the person, not just the phone number.",
            'lede' => "A contact is more than a name and a way to reach them. Keep the details, connections and shared moments that help you pick up where you left off.",
            'body' => "Monica gives the people in your life a place of their own, alongside your :possessions and :knowledge. Open it yourself, or ask a compatible assistant to work with the information you have saved.",
            'possessions' => "possessions",
            'knowledge' => "personal knowledge",
            'cta' => "Start using Monica",
            'plans' => "See plans",
            'label' => "Rachel’s contact page with personal details, family connections, a shared dinner and a follow-up reminder.",
            'screen' => [
                'birthdayValue' => "May 5",
                'lastValue' => "4 days ago",
                // Rachel's timeline, newest first, as the overview tab shows it.
                'timeline' => [
                    [
                        'year' => "2026",
                        'count' => "3 entries",
                        'events' => [
                            [
                                'type' => "meal",
                                'title' => "Dinner at Monica’s",
                                'date' => "Nov 20",
                                'detail' => "Monica’s apartment, Greenwich Village",
                                'with' => ["Monica", "Ross"],
                            ],
                            [
                                'type' => "call",
                                'title' => "Talked about the job offer",
                                'date' => "Nov 12",
                                'detail' => "45 minutes",
                                'with' => [],
                            ],
                            [
                                'type' => "together",
                                'title' => "Shopping at Bloomingdale’s",
                                'date' => "Oct 3",
                                'detail' => "Bloomingdale’s, Manhattan",
                                'with' => ["Monica", "Phoebe"],
                            ],
                        ],
                    ],
                    [
                        'year' => "2025",
                        'count' => "2 entries",
                        'events' => [
                            [
                                'type' => "together",
                                'title' => "Emma’s first day of school",
                                'date' => "Sep 3",
                                'detail' => "Brooklyn",
                                'with' => ["Ross", "Emma"],
                            ],
                            [
                                'type' => "trip",
                                'title' => "A weekend in Paris",
                                'date' => "Jun 14",
                                'detail' => "Paris, France",
                                'with' => ["Emma"],
                            ],
                        ],
                    ],
                ],
                'reminder' => "Ask about the new role",
                'reminderWhen' => "Nov 27 · in 3 days",
            ],
        ],
        'ui' => [
            'vault' => "Personal",
            'people' => "People",
            'tabs' => ["Overview", "Everyday", "Tastes and attentions", "Relationships"],
            'birthday' => "Birthday",
            'lastInTouch' => "Last in touch",
            'reminders' => "Reminders",
            'noneWaiting' => "none waiting",
            'edit' => "Edit contact",
            'timeline' => "Timeline",
            'addEvent' => "Add a life event",
            'oneEntry' => "1 entry",
            'immediateFamily' => "Immediate family",
            'add' => "Add",
            'children' => "Children",
            'reminderTabs' => ["All", "Overdue", "Today", "Upcoming"],
            'oneTime' => "One time",
            'everyYear' => "Every year",
            'with' => "With",
            'contactDetails' => "Contact details",
            'phones' => "Phones",
            'emails' => "Emails",
            'home' => "Home",
            'personal' => "Personal",
            'howWeMet' => "How we met",
            'dateWeMet' => "Date we met",
            'place' => "Place or context",
            'introducedBy' => "Introduced by",
            'giftIdeas' => "Gift ideas",
            'ideas' => "Ideas",
            'editSection' => "Edit",
            'family' => "Family",
            'manage' => "Manage",
            'parent' => "Parent",
            'auntUncle' => "Aunt or Uncle",
            'familyTree' => "Family tree",
            'treeNote' => "Only parentage and partnerships are drawn here. Friends and colleagues stay in the list.",
        ],
        'details' => [
            'title' => "Keep the useful little things.",
            'body' => "How you met. Their favourite flowers. The name of the project they were excited about last time. Save what helps you care and follow through, with a contact template that fits the person.",
            'closing' => "You can keep a page simple. Nobody is checking whether you completed the favourite-soup field.",
            'link' => "Explore contact details",
            'label' => "Three sections of Rachel’s contact page: her phone and email, how you met, and lilies saved as a gift idea.",
            'screen' => [
                'dateMet' => "Sep 22, 1994",
                'place' => "Central Perk, in a wedding dress",
                'idea' => "Lilies",
                'ideaNote' => "Her favourite flowers",
            ],
        ],
        'relationships' => [
            'title' => "Make sense of the people around them.",
            'body' => "Family, friends, partners and colleagues belong in the story too. Record a relationship once and see it from both sides. Keep former relationships when they matter, and leave room for people you have not met yet.",
            'label' => "Family connections between Ross, Rachel, Emma and Monica.",
            'link' => "See relationships and family connections",
        ],
        'moments' => [
            'title' => "Keep the moments. Give the next thought a date.",
            'body' => "Record dinner with friends once, with everyone who was there. Set a reminder for a birthday or the call you keep meaning to make. The history gives you context; the reminder gives you a nudge.",
            'link' => "Explore timelines and reminders",
            'label' => "A dinner with friends on Rachel’s timeline, then her reminders: Emma’s birthday every year and a call to Ross back.",
            'screen' => [
                'event' => [
                    'title' => "Dinner with friends",
                    'date' => "Nov 21",
                    'place' => "Central Perk",
                    'with' => ["Ross", "Chandler", "Joey"],
                ],
                'reminders' => [
                    [
                        'title' => "Emma’s birthday",
                        'when' => "Dec 6 · in 12 days",
                    ],
                    [
                        'title' => "Call Ross back",
                        'when' => "Nov 29 · in 5 days",
                    ],
                ],
            ],
        ],
        'assistant' => [
            'title' => "Ask your assistant to check the details.",
            'body' => "A compatible connected assistant can retrieve supported records and help you update them. You can open the same information in Monica whenever you want.",
            'closing' => "Your relationship still belongs to you. So does the slightly awkward phone call.",
            'link' => "See how Monica works with AI assistants",
            'label' => "A question to an assistant, and its answer from Monica about Rachel’s new role.",
            'prompt' => "“Look up Rachel in Monica and find the note about her new role.”",
            'name' => "Your assistant",
            'connected' => "Monica connected",
            'answer' => "Found it. On 12 March you wrote that Rachel starts as a buyer at a fashion house next month, and that she is nervous about the commute.",
        ],
        'faq' => [
            'title' => "A few useful answers.",
            'items' => [
                [
                    'q' => "Do my contacts need a Monica account?",
                    'a' => "No. These are your records. Adding someone does not invite them or give them access. :link is a separate choice.",
                    'link' => [
                        'label' => "Sharing selected contact sections",
                        'page' => "sharing",
                    ],
                ],
                [
                    'q' => "Can I customise contact pages?",
                    'a' => "Yes. Use :link to choose tabs, sections and fields. Different people can use different templates.",
                    'link' => [
                        'label' => "contact templates",
                        'page' => "templates",
                    ],
                ],
                [
                    'q' => "Is this a sales CRM?",
                    'a' => "Monica is built for personal context and relationships. The :link explains the approach in more detail.",
                    'link' => [
                        'label' => "personal CRM guide",
                        'page' => "personalCrm",
                    ],
                ],
            ],
        ],
        'cta' => [
            'title' => "Start with someone you already know.",
            'body' => "Add one person and a few details you would like to remember. That is a perfectly respectable database.",
            'button' => "Start using Monica",
        ],
    ],

    /** The timeline and reminders page: two separate records, and the way into the pages about each. */
    'timelineReminders' => [
        'hero' => [
            'eyebrow' => "Timeline & reminders",
            'title' => "Keep the moments. Remember the next one.",
            'lede' => "There is what happened, and there is what you meant to do afterwards. Monica gives you a place for both: a timeline for shared experiences, and reminders for the things you want to follow through on.",
            'cta' => "Start using Monica",
            'people' => "Explore People",
            'label' => "A recorded dinner beside a separate follow-up reminder.",
            'moment' => "A record of what happened",
            'nudge' => "A nudge for what comes next",
            'screen' => [
                'event' => [
                    'title' => "Dinner with Rachel",
                    'date' => "Nov 18",
                    'detail' => "Central Perk, New York",
                    'with' => ["Rachel"],
                ],
                'reminder' => "Ask about the new role",
                'reminderWhen' => "Nov 25 · in 2 days",
            ],
        ],
        'ui' => [
            'reminders' => "Reminders",
            'add' => "Add",
            'oneTime' => "One time",
            'with' => "With",
            'timeline' => "Timeline",
            'addEvent' => "Add a life event",
            'addReminder' => "Add a reminder",
            'what' => "What should we remind you about?",
            'required' => "required",
            'date' => "Date",
            'repeat' => "Repeat",
            'once' => "Once",
            'notificationTime' => "Notification time:",
            'change' => "Change",
            'notify' => "We’ll notify you on this date. No advance notifications.",
            'cancel' => "Cancel",
            'addReminderButton' => "Add reminder",
            'oneEntry' => "1 entry",
            'about' => "About Rachel Green",
        ],
        'dinner' => [
            'title' => "One dinner. Everyone who was there.",
            'body' => "Record a shared moment with its date, participants and useful details. The same event appears in the timelines of the people involved, so you do not have to write the evening up several times.",
            'closing' => "Thanksgiving already produces enough leftovers.",
            'link' => "Explore the timeline",
            'label' => "One Thanksgiving dinner, recorded once with six people, as it appears on the timelines of Rachel, Ross, Chandler and Joey.",
            'caption' => "Written once, with six participants.",
            'event' => [
                'title' => "Thanksgiving: the turkey on Monica’s head",
                'date' => "Nov 19, 1998",
            ],
        ],
        'reminders' => [
            'title' => "Give “I should call” a date.",
            'body' => "A birthday, an interview, a friend you have been meaning to catch up with. Create a reminder once or choose a repeating rhythm. Set its time and time zone, then choose from the notification channels available on your instance.",
            'label' => "A dinner life event and a separately configured follow-up reminder.",
            'link' => "Explore reminders",
            'screen' => [
                'event' => [
                    'title' => "Dinner at Monica’s",
                    'date' => "Nov 20",
                    'detail' => "90 Bedford Street, apartment 20, New York",
                    'with' => ["Monica", "Ross", "Phoebe"],
                ],
                'reminder' => "Ask Rachel about her new role",
                'date' => "25/11/2026",
            ],
        ],
        'context' => [
            'title' => "Context makes the follow-up easier.",
            'body' => "Before you call, open the person’s :details and see what you last recorded. Afterwards, add anything you want to keep for next time.",
            'details' => "contact details",
            'body2' => "If you use a :assistant, ask it to look up the context or create a supported reminder while you are thinking about it.",
            'assistant' => "connected assistant",
            'prompt' => "“Create a reminder in Monica to ask Rachel about her new role on 25 November at 6 pm, Toronto time.”",
            'name' => "Your assistant",
            'connected' => "Monica connected",
            'answer' => "Done. The reminder is on Rachel’s page for 25 November at 18:00, America/Toronto.",
            'label' => "A request to an assistant to create a reminder for Rachel, and its confirmation from Monica.",
        ],
        'faq' => [
            'title' => "A few useful answers.",
            'items' => [
                [
                    'q' => "Does a life event automatically create a reminder?",
                    'a' => "A timeline entry and a reminder are separate records. Record what happened, then create a reminder when you want a nudge.",
                ],
                [
                    'q' => "Do reminders depend on my AI assistant staying open?",
                    'a' => "No. Monica has its own reminder system. Notification delivery depends on the channels configured for your instance and account.",
                ],
            ],
        ],
        'cta' => [
            'title' => "Leave yourself a little context, and a useful nudge.",
            'body' => "Start with one moment or one reminder. Both is allowed. There is no productivity score.",
            'button' => "Start using Monica",
        ],
    ],

    /** The possessions page: what you own, where it is kept and what happened to it. */
    'possessions' => [
        'hero' => [
            'eyebrow' => "Possessions",
            'title' => "Know your things a little better.",
            'lede' => "The book you lent. The bike you had serviced. The model number you only need when something stops working.",
            'body' => "Keep a record of your possessions, their details and the history worth keeping. Your memory has other things to do.",
            'cta' => "Start using Monica",
            'plans' => "See plans",
            'label' => "A bicycle’s possession page with its details, location and history sections.",
        ],
        'ui' => [
            'vault' => "Personal",
            'allPossessions' => "All possessions",
            'keptIn' => "kept in",
            'addTag' => "Add a tag",
            'edit' => "Edit",
            'photos' => "Photos come in a later version.",
            'details' => "Details",
            'type' => "Type",
            'keptInFact' => "Kept in",
            'status' => "Status",
            'owned' => "Owned",
            'acquired' => "Acquired",
            'bicycles' => "Bicycles",
            'books' => "Books",
            'locationsHelp' => "Where the possession is kept now, and everywhere it has been since it was recorded.",
            'manageLocations' => "Manage locations",
            'moveElsewhere' => "Move elsewhere",
            'keptNowIn' => "Kept now in",
            'correct' => "Correct",
            'since' => "Since",
            'timeThere' => "Time there",
            'why' => "Why it is there",
            'noReason' => "No reason recorded",
            'everyStay' => "Every stay",
            'newestFirst' => "Newest first",
            'hereNow' => "Here now",
            'delete' => "Delete",
            'servicing' => "Servicing",
            'cost' => "cost",
            'performedBy' => "Performed by",
            'performed' => "Performed",
            'condition' => "Condition",
            'nextDue' => "Next due",
            'lentTo' => "Lent to",
            'returned' => "Returned",
            'conditionOut' => "Condition out",
            'conditionBack' => "Condition back",
            'deposit' => "Deposit",
            'notRecorded' => "Not recorded",
            'likeNew' => "Like new",
            'used' => "Used",
            'sections' => [
                'overview' => "Overview",
                'timeline' => "Timeline",
                'transactions' => "Transactions",
                'insurance' => "Insurance",
                'valuations' => "Valuations",
                'provenance' => "Provenance",
                'maintenance' => "Maintenance",
                'loans' => "Loans",
                'locations' => "Locations",
                'documents' => "Documents",
            ],
            'fieldsFrom' => "Fields from the Bicycles type.",
        ],
        'bike' => [
            'name' => "City bike",
            'leaf' => "Bike rack",
            'at' => "at My house",
            'path' => "My house › Hallway › Bike rack",
            'tags' => [
                ["Commute", "teal"],
                ["Weekend", "green"],
            ],
            'acquired' => "Purchase, Mar 2, 2024",
            'added' => "Added on Mar 2, 2024",
            'groups' => [
                [
                    "Identification",
                    [
                        ["Brand", "Gazelle"],
                        ["Model", "Ultimate C8"],
                        ["Year", "2021"],
                        ["Use", "City"],
                    ],
                ],
                [
                    "Equipment",
                    [
                        ["Frame size", "54 cm"],
                        ["Wheel size", "700c"],
                        ["Brakes", "Disc"],
                        ["Electric assist", "No"],
                    ],
                ],
            ],
            'since' => "Nov 12, 2026",
            'stays' => [
                [
                    'head' => "My house › Hallway ›",
                    'leaf' => "Bike rack",
                    'period' => "Nov 12, 2026 to now",
                    'length' => "11 days",
                ],
                [
                    'head' => "My house ›",
                    'leaf' => "Storage space",
                    'period' => "Mar 2, 2024 to Nov 12, 2026",
                    'length' => "2 years and 8 months",
                ],
            ],
            'stayCount' => "2 stays in 2 locations",
            'service' => [
                'title' => "Annual service, new chain",
                'cost' => "\$85.00",
                'by' => "Bowery Bikes",
                'on' => "Oct 3, 2026",
                'condition' => "Worn → Like new",
                'next' => "Oct 3, 2027",
            ],
            'loan' => [
                'period' => "Nov 1, 2026 to Nov 9, 2026",
                'length' => "8 days",
            ],
        ],
        'book' => [
            'name' => "Be Your Own Windkeeper",
            'groups' => [
                [
                    "Publishing info",
                    [
                        ["Author", "Unknown"],
                    ],
                ],
                [
                    "Copy details",
                    [
                        ["Signed", "No"],
                        ["First edition", "No"],
                    ],
                ],
            ],
        ],
        'inventory' => [
            'title' => "Give what you own a proper record.",
            'body' => "Create an inventory for the things you care about. Use possession types and their fields to keep the details that fit each item, then add tags to organise your records.",
            'closing' => "A book and a bicycle have different useful details. Neither needs a job title.",
            'link' => "Explore inventory and tags",
            'label' => "Two possessions of different types: a book with its publishing details, and a city bike with its equipment and tags.",
        ],
        'locations' => [
            'title' => "Remember where you put it.",
            'body' => "Build locations that match your world, from a home to a room, shelf or box. Record where an item stays and keep its previous locations when it moves.",
            'label' => "The current and previous recorded locations of a bicycle.",
            'link' => "Explore locations",
        ],
        'history' => [
            'title' => "Keep the history with the item.",
            'body' => "Record maintenance work, its cost and the next due date when useful. Keep track of an item lent to a contact and mark it returned when it comes home.",
            'link' => "Explore maintenance and loans",
            'label' => "A servicing record for the city bike, with its cost and next due date, and a returned loan to Ross Geller.",
        ],
        'together' => [
            'title' => "Your people, things and knowledge belong in the same app.",
            'body' => "A loan connects an item to one of your :contacts. Household instructions can live in :knowledge. A compatible assistant can retrieve and update supported records through :mcp.",
            'contacts' => "contacts",
            'knowledge' => "Knowledge",
            'mcp' => "Monica’s MCP server",
            'closing' => "You can also open the record yourself. Sometimes a perfectly ordinary screen is exactly what you need.",
            'prompt' => "“Look up the city bike in Monica and check when it was last serviced.”",
            'name' => "Your assistant",
            'connected' => "Monica connected",
            'label' => "A question to an assistant about the bike’s last service, and its answer from Monica.",
            'answer' => "The city bike was last serviced on 3 October: annual service and a new chain, \$85. The next service is due on 3 October 2027.",
        ],
        'faq' => [
            'title' => "A few useful answers.",
            'items' => [
                [
                    'q' => "Do I need to catalogue everything?",
                    'a' => "No. Start with the things whose details you tend to need again: household equipment, favourite books, tools or a collection you care about.",
                ],
                [
                    'q' => "Does Monica automatically know where an item is?",
                    'a' => "No. Locations reflect the records you or a connected tool maintain. Monica does not track physical items.",
                ],
                [
                    'q' => "Can I use it without AI?",
                    'a' => "Yes. The web app lets you manage the same personal information directly.",
                ],
            ],
        ],
        'cta' => [
            'title' => "Start with the thing you always have to look up.",
            'body' => "Give it one place to keep its details.",
            'button' => "Start using Monica",
        ],
    ],

    /** The inventory page: possession types, their fields and tags. */
    'inventory' => [
        'hero' => [
            'eyebrow' => "Inventory & tags",
            'title' => "Keep an inventory that fits your things.",
            'lede' => "Books, bikes, furniture and the equipment with a model number you never remember. Give the :link a record of their own.",
            'linkLabel' => "possessions you care about",
            'body' => "You can start with one item. The kitchen drawer does not have to be part of phase one.",
            'cta' => "Start using Monica",
            'label' => "A personal inventory containing a bicycle, a paperback and a recliner, organised with types and tags.",
            'screen' => [
                'summary' => "3 possessions across 1 location, \$1,078 declared.",
                'rooms' => [
                    ["Living room", "2"],
                    ["Kitchen", "0"],
                    ["Bedroom", "0"],
                    ["Bathroom", "0"],
                    ["Storage space", "0"],
                    ["Hallway", "1"],
                ],
                'items' => [
                    ["City bike", "Bicycles", "My house › Hallway › Bike rack", "\$650"],
                    ["The Shining — paperback", "Books", "My house › Living room", "\$8"],
                    ["Living-room recliner", "Furniture", "My house › Living room", "\$420"],
                ],
            ],
        ],
        'ui' => [
            'allPossessions' => "All possessions",
            'addPossession' => "Add a possession",
            'locations' => "Locations",
            'manage' => "Manage",
            'allLocations' => "All locations",
            'myHouse' => "My house",
            'everythingElse' => "Everything else",
            'possessionTypes' => "Possession types",
            'importJson' => "Import JSON",
            'newType' => "New type",
            'books' => "Books",
            'possessionTags' => "Possession tags",
            'yourTags' => "Your tags",
            'edit' => "Edit",
            'delete' => "Delete",
            'details' => "Details",
            'backToTypes' => "Back to possession types",
            'exportJson' => "Export as JSON",
            'fieldGroups' => "Field groups",
            'fieldGroupsHelp' => "Gather related fields under a name, such as Purchase or Technical details.",
            'fieldName' => "Field name",
            'kind' => "Kind",
            'addField' => "Add a field",
            'keptIn' => "kept in",
            'addTag' => "Add a tag",
            'fieldsFrom' => "Fields from the Books type.",
        ],
        'types' => [
            'title' => "Different things need different details.",
            'body' => "Use possession types to give each kind of item relevant fields. A book might need an author and edition; equipment might need a model reference. Fill in the details you will want again.",
            'closing' => "The type supplies the structure. The possession holds the information about the actual thing you have.",
            'label' => "The possession types in settings: Books, Cars, Bicycles and Furniture, each with its number of fields and groups.",
            'screen' => [
                ["Books", "7 fields · 2 groups"],
                ["Cars", "13 fields · 3 groups"],
                ["Bicycles", "10 fields · 2 groups"],
                ["Furniture", "11 fields · 3 groups"],
            ],
        ],
        'book' => [
            'name' => "The Shining — paperback",
            'leaf' => "Living room",
            'at' => "at My house",
            'tag' => "Favourite books",
            'groups' => [
                [
                    "Publishing info",
                    [
                        ["Author", "Stephen King"],
                        ["Edition", "Paperback"],
                    ],
                ],
                [
                    "Copy details",
                    [
                        ["Signed", "No"],
                        ["First edition", "No"],
                    ],
                ],
            ],
            'typeSummary' => "7 fields · 2 groups",
            'groupCount' => "4 fields",
            'typeFields' => [
                ["Author", "Text"],
                ["Edition", "Text"],
                ["ISBN", "Text"],
            ],
        ],
        'copy' => [
            'title' => "Keep track of your copy.",
            'body' => "A record can hold the details and condition of your item, rather than only describing a product in general. When two copies have different histories, separate records let you keep those histories apart.",
            'closing' => "The pristine paperback and the one Joey borrowed have earned that distinction.",
            'label' => "A book’s inventory record beside the fields configured for the Book possession type.",
        ],
        'tags' => [
            'title' => "Use tags to bring things together.",
            'body' => "Apply tags that reflect how you think about your belongings: favourite books, camping gear, things for the new flat. Tags help you organise an inventory without making every category a new kind of possession.",
            'closing' => "A collection of books can be represented by the individual books you record and the tags you give them.",
            'label' => "The possession tags in settings: camping gear, commute, favourite books and things for the new flat, each with its colour.",
            'screen' => [
                'count' => "4 tags, sorted by name.",
                'tags' => [
                    ["Camping gear", "green"],
                    ["Commute", "teal"],
                    ["Favourite books", "plum"],
                    ["Things for the new flat", "amber"],
                ],
            ],
        ],
        'grow' => [
            'title' => "Let the record grow when it needs to.",
            'body' => "Add :locations when knowing where something lives is useful. Keep :care when an item needs care or leaves your hands.",
            'locations' => "locations",
            'care' => "maintenance and loan records",
            'body2' => "For books you want to read rather than books you own, a :list may be the simpler place to start.",
            'list' => "Knowledge list",
        ],
        'assistant' => [
            'title' => "Add a detail while it is still fresh.",
            'prompt' => "“Add a Book possession called The Shining to Monica, and record that it is a paperback.”",
            'body' => "A :link can help create and update supported possession records. You can review and edit the record in Monica afterwards.",
            'linkLabel' => "compatible assistant",
            'name' => "Your assistant",
            'connected' => "Monica connected",
            'answer' => "Done. The Shining is in your inventory as a Book, with the edition set to paperback.",
            'label' => "A request to an assistant to add a book to the inventory, and its confirmation from Monica.",
        ],
        'faq' => [
            'title' => "A few useful answers.",
            'items' => [
                [
                    'q' => "Is there a separate Collections feature?",
                    'a' => "This page describes possession records, types and tags. Use those to organise the collection you own; it does not depend on a separate collection record.",
                ],
                [
                    'q' => "Is a wish list the same thing as inventory?",
                    'a' => "An inventory describes things you have recorded as possessions. A list of ideas or future purchases can live in :link.",
                    'link' => [
                        'label' => "Knowledge",
                        'href' => "#",
                    ],
                ],
            ],
        ],
        'cta' => [
            'title' => "Start with one shelf, one hobby or one useful thing.",
            'body' => "Build the inventory you need, at your own pace.",
            'button' => "Start using Monica",
        ],
    ],

    /** The locations page: the places belongings are kept in, and their stays there. */
    'locations' => [
        'hero' => [
            'eyebrow' => "Locations",
            'title' => "“Somewhere safe” could use an address.",
            'lede' => "A home, a room, a shelf, a box. Record where your belongings live, with enough detail to help you find them again.",
            'body' => "Monica keeps the location you record and the history you choose to add. You still have to open the cupboard.",
            'cta' => "Start using Monica",
            'possessions' => "Explore Possessions",
            'label' => "A book recorded on the top shelf of the living room bookcase, within a hierarchy of locations.",
        ],
        // The application's own words, as Erica translates them.
        'ui' => [
            'locations' => "Locations",
            'locationsDescription' => "The places your things are kept in: a house, a room, a shelf, a box. A location can sit inside another.",
            'newLocation' => "New location",
            'edit' => "Edit",
            'manage' => "Manage",
            'allLocations' => "All locations",
            'locationsHelp' => "Where the possession is kept now, and everywhere it has been since it was recorded.",
            'manageLocations' => "Manage locations",
            'moveElsewhere' => "Move elsewhere",
            'keptNowIn' => "Kept now in",
            'correct' => "Correct",
            'since' => "Since",
            'timeThere' => "Time there",
            'why' => "Why it is there",
            'noReason' => "No reason recorded",
            'everyStay' => "Every stay",
            'newestFirst' => "Newest first",
            'hereNow' => "Here now",
            'delete' => "Delete",
            'keptIn' => "kept in",
            'addTag' => "Add a tag",
            'details' => "Details",
            'name' => "Name",
            'sitsInside' => "Sits inside",
            'address' => "Address",
            'addressPlaceholder' => "1725 Slough Avenue",
            'optional' => "optional",
            'cancel' => "Cancel",
            'saveChanges' => "Save changes",
            'books' => "Books",
            'furniture' => "Furniture",
            'musicalInstruments' => "Musical instruments",
            'fieldsFrom' => "Fields from the Furniture type.",
        ],
        // The locations of the account, as the tree in settings lists them,
        // in the order Erica sorts them (by name, in the reader's language):
        // name, depth, and the line under the name.
        'tree' => [
            ["My house", 0, "90 Bedford Street, New York · 2 locations inside"],
            ["Living room", 1, "At the address of My house · 1 location inside"],
            ["Bookcase", 2, "At the address of My house · 2 locations inside"],
            ["Bottom shelf", 3, "At the address of My house"],
            ["Top shelf", 3, "At the address of My house"],
            ["Study", 1, "At the address of My house"],
        ],
        'book' => [
            'name' => "The Shining — paperback",
            'at' => "at My house",
            'head' => "My house › Living room › Bookcase ›",
            'leaf' => "Top shelf",
            'since' => "Sep 3, 2026",
            'length' => "2 months and 20 days",
        ],
        'places' => [
            'title' => "Describe places the way you use them.",
            'body' => "Locations can sit inside other locations. Start with a home, add rooms, then shelves or boxes where that extra detail helps. There is no fixed number of levels to work around.",
            'closing' => "You do not need to name every drawer. Unless that is your idea of a good Sunday.",
            'label' => "The locations beside a vault’s possessions: My house, its living room with a bookcase and two shelves, and the study, each with the number of possessions it holds.",
            // The same tree beside the possessions: name, depth, and the
            // possessions kept there or anywhere inside it.
            'nav' => [
                ["My house", 0, "9"],
                ["Living room", 1, "6"],
                ["Bookcase", 2, "4"],
                ["Bottom shelf", 3, "1"],
                ["Top shelf", 3, "3"],
                ["Study", 1, "3"],
            ],
            'all' => "9",
        ],
        'separate' => [
            'title' => "Keep a place separate from the thing in it.",
            'body' => "A bookcase can describe where something is stored. A bookcase you own can also have a :link with its own details. These are separate records: one describes a place, the other a thing.",
            'linkLabel' => "possession record",
            'body2' => "Locations belong to your account, so you can use the same location structure with possessions in different :link.",
            'vaults' => "vaults",
            'label' => "The same bookcase twice: as a location, edited in settings, sitting inside the living room of My house; and as a possession of the Furniture type, with its own details.",
            'placeCaption' => "A place, where things are kept",
            'thingCaption' => "A thing, with its own details",
            'form' => [
                'title' => "Edit “Bookcase”",
                'name' => "Bookcase",
                'parent' => "My house › Living room",
                'addressHelp' => "Leave it empty to use the address of My house: 90 Bedford Street, New York.",
            ],
            'thing' => [
                'name' => "Bookcase",
                'leaf' => "Living room",
                'at' => "at My house",
                'groups' => [
                    [
                        "Identification",
                        [
                            ["Category", "Shelf"],
                            ["Brand", "IKEA"],
                            ["Model or range", "Billy"],
                        ],
                    ],
                    [
                        "Dimensions and materials",
                        [
                            ["Width in cm", "80"],
                            ["Height in cm", "202"],
                            ["Colour or finish", "White"],
                        ],
                    ],
                ],
            ],
        ],
        'moving' => [
            'title' => "Moving does not have to erase the old address.",
            'body' => "Record a new location stay when an item moves. Keep the period it spent in the previous location, with dates and any useful notes.",
            'closing' => "That gives you more than a label saying “Storage”. It gives you the context of when the item was there.",
            'label' => "Two dated location stays showing a guitar’s move from the living room to the study.",
            'guitar' => [
                'name' => "Acoustic guitar",
                'leaf' => "Study",
                'at' => "at My house",
                'since' => "Nov 12, 2026",
                'stayCount' => "2 stays in 2 locations",
                'stays' => [
                    [
                        'head' => "My house ›",
                        'leaf' => "Study",
                        'period' => "Nov 12, 2026 to now",
                        'length' => "11 days",
                        'reason' => "A quieter corner to practise",
                    ],
                    [
                        'head' => "My house ›",
                        'leaf' => "Living room",
                        'period' => "Nov 1, 2026 to Nov 12, 2026",
                        'length' => "11 days",
                        'reason' => null,
                    ],
                ],
            ],
        ],
        'assistant' => [
            'title' => "Ask for the last place you recorded.",
            'prompt' => "“Look up my copy of The Shining in Monica and check its recorded location.”",
            'body' => "A :link can retrieve supported possession and location records. Its answer is only as current as the information you have kept.",
            'linkLabel' => "compatible connected assistant",
            'body2' => "If a book has left with a friend, a :link is the better place to record who has it. Location and custody answer different questions.",
            'loanLabel' => "loan record",
            'name' => "Your assistant",
            'connected' => "Monica connected",
            'answer' => "The last recorded location is My house, Living room, Bookcase, Top shelf, since 3 September.",
            'label' => "A question to an assistant about where a book is kept, and its answer from Monica.",
        ],
        'faq' => [
            'title' => "A few useful answers.",
            'items' => [
                [
                    'q' => "Does Monica track items automatically?",
                    'a' => "No. It stores the locations and moves that you or a connected tool record.",
                ],
                [
                    'q' => "Can I reuse a location for several items?",
                    'a' => "Yes. A shelf can be home to more than one recorded possession.",
                ],
            ],
        ],
        'cta' => [
            'title' => "Give “somewhere” a little more detail.",
            'body' => "Start with the location of one thing you keep having to look for.",
            'button' => "Start using Monica",
        ],
    ],

    /**
     * The maintenance and loans page: the jobs done on a possession and the
     * times it left your hands. Every drawing is a piece of Erica's
     * Maintenance or Loans section of a possession, so `ui` holds the
     * application's own words, as Erica translates them.
     */
    'maintenanceLoans' => [
        'hero' => [
            'eyebrow' => "Maintenance & loans",
            'title' => "Keep the history with the thing.",
            'lede' => "When was the bike serviced? Who has the book? What did the last repair cost?",
            'body' => "Keep maintenance and loan records alongside your :link, so the next answer does not depend on remembering last spring correctly.",
            'possessionsLabel' => "possessions",
            'cta' => "Start using Monica",
            'possessions' => "Explore Possessions",
            'serviced' => "Last serviced",
            'borrowed' => "Currently borrowed",
            'label' => "Two possessions, each from its own page in Monica. The city bike’s latest maintenance record: a repair, Brake adjustment, \$45.00, performed by Central Bike Shop on Nov 12, 2026, next due May 12, 2027. And the loans of a paperback of The Shining: Joey Tribbiani has had it since Nov 18, 2026, due back Dec 5, 2026.",
        ],
        'ui' => [
            'keptIn' => "kept in",
            'bicycles' => "Bicycles",
            'books' => "Books",
            'maintenance' => "Maintenance",
            'maintenanceLead' => "The work done on this copy over time, with the condition before and after each job.",
            'maintenanceRecord' => "Maintenance record",
            'cost' => "cost",
            'noCost' => "No cost",
            'performedBy' => "Performed by",
            'performed' => "Performed",
            'condition' => "Condition",
            'nextDue' => "Next due",
            'notRecorded' => "Not recorded",
            'notScheduled' => "Not scheduled",
            'repair' => "Repair",
            'servicing' => "Servicing",
            'cleaning' => "Cleaning",
            'editRecord' => "Edit maintenance record",
            'recordedOn' => "Recorded on City bike",
            'type' => "Type",
            'title' => "Title",
            'costField' => "Cost",
            'currency' => "Currency",
            'conditionBefore' => "Condition before",
            'conditionAfter' => "Condition after",
            'nextDueHelp' => "When this job should be done again.",
            'description' => "Description",
            'optional' => "optional",
            'saveChanges' => "Save changes",
            'cancel' => "Cancel",
            'loans' => "Loans",
            'addLoan' => "Add a loan",
            'markReturned' => "Mark as returned",
            'notLent' => "Not lent to anyone right now.",
            'everyLoan' => "Every loan",
            'newestFirst' => "Newest first",
            'lentTo' => "Lent to",
            'withThem' => "With them now",
            'returned' => "Returned",
            'conditionOut' => "Condition out",
            'conditionBack' => "Condition back",
            'dueBack' => "Due back",
            'deposit' => "Deposit",
            'likeNew' => "Like new",
            'used' => "Used",
            'worn' => "Worn",
        ],
        'bike' => [
            'name' => "City bike",
            'leaf' => "Bike rack",
            'at' => "at My house",
        ],
        'book' => [
            'name' => "The Shining — paperback",
            'leaf' => "Top shelf",
            'at' => "at My house",
        ],
        // The jobs done on the city bike, newest first, as its Maintenance
        // section lists them. `type` names the job's type in `ui`, which
        // also decides its colour. `parts` are performed by, performed,
        // condition and next due, each with whether it is set.
        'records' => [
            [
                'type' => 'repair',
                'title' => "Brake adjustment",
                'cost' => "\$45.00",
                'parts' => [["Central Bike Shop", true], ["Nov 12, 2026", true], ["Used → Like new", true], ["May 12, 2027", true]],
                'description' => "The rear disc brake was rubbing. Caliper realigned, pads checked, both still have plenty of wear left.",
            ],
            [
                'type' => 'servicing',
                'title' => "Annual service, new chain",
                'cost' => "\$85.00",
                'parts' => [["Bowery Bikes", true], ["Oct 3, 2026", true], ["Worn → Like new", true], ["Oct 3, 2027", true]],
                'description' => null,
            ],
            [
                'type' => 'cleaning',
                'title' => "Chain cleaned and oiled",
                'cost' => null,
                'parts' => [["Not recorded", false], ["Jun 3, 2026", true], ["Not recorded", false], ["Not scheduled", false]],
                'description' => null,
            ],
        ],
        'work' => [
            'title' => "Record the work, not just that something was fixed.",
            'body' => "Keep the date, the kind of work, who performed it, the cost and a description. Record the condition before and after where useful.",
            'closing' => "An inspection, cleaning, repair or restoration becomes part of that item’s maintenance history. You can look back without translating “bike thing, probably April” from your notes.",
            'label' => "The maintenance section of the city bike in Monica, newest first. A repair, Brake adjustment, \$45.00, by Central Bike Shop on Nov 12, 2026, condition used to like new, next due May 12, 2027, with a note on what was done. A servicing, Annual service, new chain, \$85.00, by Bowery Bikes on Oct 3, 2026. A cleaning, Chain cleaned and oiled, on Jun 3, 2026, with no cost.",
        ],
        'due' => [
            'title' => "Keep the next due date in view.",
            'body' => "A maintenance record can include the next date the item should be looked at. That is useful context when reviewing its history.",
            'body2' => "A due date is a record of when something is expected. It does not, by itself, mean a notification has been scheduled. :link are a separate feature.",
            'linkLabel' => "Monica’s reminders",
            'label' => "The form editing the brake adjustment of the city bike: a repair performed by Central Bike Shop on Nov 12, 2026, costing 45.00 US dollars, condition used before and like new after, next due May 12, 2027, with a description.",
            // The values in the form, as the browser draws its fields in
            // this language.
            'form' => [
                'performed' => "11/12/2026",
                'cost' => "45.00",
                'currency' => "USD — US dollar",
                'next' => "05/12/2027",
            ],
        ],
        'loans' => [
            'title' => "Know who has it, and when it came back.",
            'body' => "Record a possession lent to one of your :link, or an item borrowed from them. Keep a start date, an optional due date and the details that matter.",
            'contacts' => "contacts",
            'closing' => "A loan can be planned, active or returned. When the item comes back, record the return and its condition. Everyone can remain friends. The book can remain yours.",
            'before' => "While it is lent",
            'after' => "Once it is back",
            'label' => "The loans of a paperback of The Shining, twice. While it is lent: Joey Tribbiani has had it since Nov 18, 2026, due back Dec 5, 2026, with a button to mark it as returned. Once it is back: nobody has it, and the loan reads returned on Dec 3, 2026, after 15 days, in used condition. Below both, an earlier loan to Monica Geller, returned in August.",
            'count' => "2 loans, 2 lent out",
            'sentence' => "Joey Tribbiani has had it since Nov 18, 2026.",
            'dueLine' => "Due back Dec 5, 2026, in 12 days",
            'purpose' => "To read before the film night.",
            'joey' => [
                'active' => "Nov 18, 2026 to now",
                'returned' => "Nov 18, 2026 to Dec 3, 2026",
                'length' => "15 days",
                'due' => "Dec 5, 2026",
            ],
            'monica' => [
                'period' => "Aug 2, 2026 to Aug 30, 2026",
                'length' => "28 days",
            ],
        ],
        'assistant' => [
            'title' => "Ask your assistant for the record.",
            'prompts' => [
                "“Check Monica for the city bike’s latest maintenance record.”",
                "“Find the active loan for my copy of The Shining.”",
            ],
            'body' => "A :link can work with supported maintenance and loan operations. It uses your recorded history; it cannot check Joey’s coffee table.",
            'linkLabel' => "compatible assistant",
            'name' => "Your assistant",
            'connected' => "Monica connected",
            'answer' => "Joey Tribbiani has had your paperback of The Shining since 18 November. It is due back on 5 December.",
            'label' => "Two questions to an assistant, about the city bike’s latest maintenance record and the active loan of The Shining, and Monica’s answer to the second.",
        ],
        'faq' => [
            'title' => "A few useful answers.",
            'items' => [
                [
                    'q' => "Does a loan change ownership?",
                    'a' => "No. A loan records custody without changing who owns the item.",
                ],
                [
                    'q' => "Can I keep earlier loans and repairs?",
                    'a' => "Yes. These are records with their own dates, so you can keep an item’s history over time. Its :link is recorded separately.",
                    'link' => ['label' => "location history", 'page' => 'locations'],
                ],
            ],
        ],
        'cta' => [
            'title' => "Leave a record for the next time you wonder.",
            'body' => "One repair or one loan is enough to begin.",
            'button' => "Start using Monica",
        ],
    ],

    /**
     * The knowledge page: notes and lists, in folders. Every drawing is a
     * piece of Erica's Knowledge screens, filled with the demo vault's own
     * Knowledge (Monica Geller's), to which the water shutoff note and the
     * paint list are added in her Home folder. `ui` holds the application's
     * own words, as Erica translates them.
     */
    'knowledge' => [
        'hero' => [
            'eyebrow' => "Knowledge",
            'title' => "Keep what you know somewhere you can find it.",
            'lede' => "The recipe. The paint reference. The instructions you only need when everyone else is away.",
            'body' => "Give useful information a home in Monica’s personal knowledge base. Write notes, keep lists and organise them in folders you will recognise later.",
            'cta' => "Start using Monica",
            'plans' => "See plans",
            'label' => "Knowledge in Monica. Beside it, the folders, with Home open on its notes and lists: Appliances, Home maintenance, Maintenance schedule, Paint references, Water shutoff and Wi-Fi information. The contents list each one with its kind and when it was last edited, and the notes show their headings.",
        ],
        'ui' => [
            'knowledge' => "Knowledge",
            'search' => "Search notes and lists",
            'contents' => "Contents",
            'contentsLead' => "Every folder, note and list in Knowledge. Notes also show their headings, so you can go straight to one.",
            'summary' => "8 folders, 18 notes, 14 lists",
            'note' => "Note",
            'list' => "List",
            'edit' => "Edit",
            'editColumns' => "Edit columns",
            'addItem' => "Add an item",
        ],
        // The folders, in the order Monica has put them in: Home moved to
        // the top. `count` is the line beside a folder in the contents.
        'folders' => [
            ['name' => "Home", 'count' => "6"],
            ['name' => "Personal", 'count' => "4"],
            ['name' => "Travel", 'count' => "4"],
            ['name' => "Health and Fitness", 'count' => "3"],
            ['name' => "Books and Movies", 'count' => "4"],
            ['name' => "Food and Recipes", 'count' => "4"],
            ['name' => "Technology", 'count' => "4"],
            ['name' => "Ideas and Projects", 'count' => "3"],
        ],
        'homeCount' => "6 notes and lists",
        'personalCount' => "4 notes and lists",
        // The documents of a folder, sorted by title as Erica sorts them in
        // this language: kind (note or list), title, the kind line, when it
        // was edited, and a note's headings.
        'home' => [
            ['list', "Appliances", "List of 4 items", "Edited 1 month ago", []],
            ['note', "Home maintenance", "Note", "Edited 2 days ago", ["This season"]],
            ['list', "Maintenance schedule", "List of 3 items", "Edited 3 weeks ago", []],
            ['list', "Paint references", "List of 4 items", "Edited 3 weeks ago", []],
            ['note', "Water shutoff", "Note", "Edited 2 weeks ago", ["Main valve", "Before a long trip"]],
            ['note', "Wi-Fi information", "Note", "Edited 1 month ago", []],
        ],
        'personal' => [
            ['note', "About me", "Note", "Edited 2 months ago", ["The short version", "Things people should know"]],
            ['note', "Favorite things", "Note", "Edited 2 months ago", []],
        ],
        'note' => [
            'folder' => "Home",
            'title' => "Water shutoff",
            'edited' => "Edited 2 weeks ago",
            'valve' => "Main valve",
            'valveBody' => "In the cupboard beside the front door, behind the vacuum. Turn it clockwise until it stops.",
            'trip' => "Before a long trip",
            // Each task, and whether it is ticked.
            'tasks' => [
                ["Turn off the main valve", true],
                ["Close the outdoor tap, under the kitchen sink", true],
                ["Open the lowest tap to drain the pipes", false],
            ],
        ],
        'list' => [
            'folder' => "Home",
            'title' => "Paint references",
            'edited' => "Edited 3 weeks ago",
            'count' => "4 items",
            'description' => "The paint for each room, so the next touch-up matches.",
            'columns' => ["Room", "Colour", "Finish"],
            'items' => [
                ["Living room", "Purple, ref. 412", "Eggshell"],
                ["Kitchen", "Pale sage, ref. 214", "Satin"],
                ["Bathroom", "Warm white", "Soft sheen"],
                ["Hallway", "Stone grey, ref. 87", "Matt"],
            ],
        ],
        'notes' => [
            'title' => "Some knowledge needs a paragraph.",
            'body' => "Keep instructions, ideas and reference information in a note. Use headings, lists and links to make it readable when you come back.",
            'closing' => "“Water shutoff: cupboard beside the front door” is already a useful note. It does not need a foreword.",
            'link' => "Explore notes",
        ],
        'lists' => [
            'title' => "Some knowledge belongs in rows.",
            'body' => "Books to read. Places to visit. The paint name and finish for each room. Create a list with the columns you need, and keep the details together.",
            'link' => "Explore lists",
            'label' => "Two pages of Knowledge side by side. The note Water shutoff, in the Home folder: where the main valve is and how to close it, then three tasks before a long trip, two of them ticked. And the list Paint references, with a column for the room, the colour and the finish, and four rooms in it.",
        ],
        'folderSection' => [
            'title' => "Give each topic a place.",
            'body' => "Group notes and lists in named folders. Browse the contents or search Knowledge for words in your saved information.",
            'closing' => "Start with a few folders that mean something to you. “Home” is a fine name. “Optimised domestic intelligence framework” is quite a lot to type.",
            'link' => "Explore folders and organisation",
            'query' => "shutoff",
            'label' => "The folders of Knowledge, searched for the word shutoff. One folder is left, Home, with the one note that matches: Water shutoff.",
        ],
        'assistant' => [
            'title' => "Useful information, with or without an assistant.",
            'body' => "A compatible assistant can search and work with supported Knowledge records through your connection. You can also open, edit and organise them directly in Monica.",
            'link' => "See how personal AI memory works",
            'prompt' => "“Find the water shutoff instructions in Monica.”",
            'name' => "Your assistant",
            'connected' => "Monica connected",
            'answer' => "Your note Water shutoff says the main valve is in the cupboard beside the front door, behind the vacuum. Turn it clockwise until it stops.",
            'label' => "A request to an assistant for the water shutoff instructions, and its answer from the note in Monica.",
        ],
        'faq' => [
            'title' => "A few useful answers.",
            'items' => [
                [
                    'q' => "How is Knowledge different from contact notes?",
                    'a' => "Knowledge keeps information by topic. :link keep context about a particular person. Use the place that will make the information easiest to find again.",
                    'link' => ['label' => "Contact details and notes", 'page' => 'details'],
                ],
                [
                    'q' => "Can notes link directly to contacts or possessions as structured records?",
                    'a' => "Knowledge notes currently hold text and ordinary web links. They do not provide structured relationships to contacts, possessions or other notes.",
                ],
                [
                    'q' => "Can I keep it separate from my work information?",
                    'a' => "Knowledge lives inside a :link, so separate vaults can hold separate sets of information.",
                    'link' => ['label' => "vault", 'page' => 'vaults'],
                ],
            ],
        ],
        'cta' => [
            'title' => "Save one thing you keep having to find again.",
            'body' => "Future you has quite enough tabs open.",
            'button' => "Start using Monica",
        ],
    ],

    /**
     * The notes page: the notes of Knowledge. Its drawings show the same
     * "Water shutoff" note as the knowledge page, read from `knowledge.note`
     * and `knowledge.home`, so the two pages cannot disagree about it. `ui`
     * holds the note editor's own words, as Erica translates them.
     */
    'notes' => [
        'hero' => [
            'eyebrow' => "Knowledge notes",
            'title' => "Leave a useful note for later.",
            'lede' => "How to turn the water off. The recipe that worked. The travel plan you would like to find before you reach the airport.",
            'body' => "Keep instructions and ideas in :link, with a title and a folder that help you find them again.",
            'knowledge' => "Knowledge",
            'cta' => "Start using Monica",
            'label' => "The note Water shutoff in Monica, in the Home folder. Its title, then a heading, Main valve, with where the valve is and how to close it, and a second heading, Before a long trip, with three tasks, two of them ticked.",
            // The parts of the note named beside it, on a wide screen.
            'parts' => [
                'folder' => "Folder",
                'title' => "Title",
                'heading' => "Heading",
                'checklist' => "Checklist",
            ],
        ],
        // The note editor's own words, as Erica translates them.
        'ui' => [
            'title' => "Title",
            'folder' => "Folder",
            'text' => "Text",
            'addLink' => "Add a link",
            'help' => "Markdown: # for a heading, - for a bullet, - [ ] for a task, > for a quote, **bold**. Web addresses become links on their own.",
            'saveChanges' => "Save changes",
            'cancel' => "Cancel",
            'delete' => "Delete",
        ],
        'markdown' => [
            'title' => "Keep the words, and enough structure to read them.",
            'body' => "Notes support Markdown for headings, emphasis, lists, checklists, quotes and web links. Use it to make instructions easier to follow, or simply write a few sentences.",
            'closing' => "A note can be short. “The spare key is with Monica” has done a full day’s work in one sentence.",
            'label' => "The same note open in its editor: the title Water shutoff, the folder Home, and its text in Markdown, two headings marked with ## and three tasks marked with - [x] and - [ ].",
        ],
        'headings' => [
            'title' => "Find the important part without rereading everything.",
            'body' => "Give a long note descriptive headings. Knowledge’s contents view can surface those headings, helping you jump to the section you need.",
            'body2' => "For information that repeats the same set of details, such as paint references by room, try a :link instead.",
            'listLabel' => "list with columns",
            'label' => "The Home folder in Knowledge’s contents, where the note Water shutoff shows its two headings, Main valve and Before a long trip. Following the second opens the note at that heading, with its three tasks.",
        ],
        'folders' => [
            'title' => "Put it where you will think to look.",
            'body' => "Keep the note in a named folder, move it when your organisation changes, and use Knowledge search to find saved words.",
            'body2' => ":link explain how notes and lists stay together by topic.",
            'linkLabel' => "Folders and organisation",
            'label' => "The folders of Knowledge beside the note, with Home open and Water shutoff marked as the note being read.",
        ],
        'assistant' => [
            'title' => "Let an assistant help with the note, not own it.",
            'body' => "A :link can create, retrieve and update supported notes. You can check the result and edit it in the web app.",
            'linkLabel' => "compatible connected assistant",
            'closing' => "The note belongs in your personal database, even if you use a different assistant next week.",
            'prompt' => "“Save a note in Monica’s Home folder: the water shutoff is in the cupboard beside the front door.”",
            'name' => "Your assistant",
            'connected' => "Monica connected",
            'answer' => "Done. The note Water shutoff is in your Home folder, with where to find the valve.",
            'label' => "A request to an assistant to save a note in Monica’s Home folder, and its answer once the note is saved.",
        ],
        'faq' => [
            'title' => "A few useful answers.",
            'items' => [
                [
                    'q' => "Are these the notes on a contact’s page?",
                    'a' => "No. These notes live in Knowledge folders. Use :link for context about a person.",
                    'link' => ['label' => "contact notes", 'page' => 'details'],
                ],
                [
                    'q' => "Can I attach files or build backlinks between notes?",
                    'a' => "These Knowledge notes are text with Markdown formatting and ordinary links. File attachments and structured note backlinks are not part of this feature.",
                ],
                [
                    'q' => "Can I use checklist items?",
                    'a' => "Yes. Notes can include task checkboxes. For a table of repeated information, use a Knowledge list.",
                ],
            ],
        ],
        'cta' => [
            'title' => "Write down one thing you should not have to remember twice.",
            'body' => "A small note can save quite a long search.",
            'button' => "Start using Monica",
        ],
    ],

    /**
     * The lists page: the lists of Knowledge. Its paint list is the knowledge
     * page's (`knowledge.list`), and its paperback of The Shining is the
     * locations page's (`locations.book`), so the pages cannot disagree.
     * `ui` holds the list screens' own words, as Erica translates them.
     */
    'lists' => [
        'hero' => [
            'eyebrow' => "Knowledge lists",
            'title' => "Some things make more sense in a list.",
            'lede' => "Books to read. Restaurants to try. Paint colours for the rooms you keep saying you will finish.",
            'body' => "Keep repeated information in a :link list, with the columns that make it useful to you.",
            'knowledge' => "Knowledge",
            'cta' => "Start using Monica",
            'label' => "The list Books to read in Monica, in the Books and Movies folder, with four columns: Title, Author, Recommended by and Note. The Shining, by Stephen King, recommended by Joey, with the note to keep it out of the freezer. Little Women, by Louisa May Alcott, recommended by Rachel. Jurassic Park, by Michael Crichton, recommended by Ross.",
        ],
        // The list screens' own words, as Erica translates them.
        'ui' => [
            'list' => "List",
            'edit' => "Edit",
            'editColumns' => "Edit columns",
            'addItem' => "Add an item",
            'columnsOf' => "Columns of :title",
            'columnsLead' => "Every item of the list holds one text per column. Removing a column deletes what was written in it.",
            'back' => "Back to the list",
            'rename' => "Rename",
            'newColumn' => "New column",
            'newColumnPlaceholder' => "City, cuisine, rating",
            'addColumn' => "Add the column",
        ],
        'books' => [
            'folder' => "Books and Movies",
            'title' => "Books to read",
            'edited' => "Edited 4 days ago",
            'count' => "3 items",
            'description' => "Books people keep telling me to read.",
            'columns' => ["Title", "Author", "Recommended by", "Note"],
            'items' => [
                ["The Shining", "Stephen King", "Joey", "Keep it out of the freezer"],
                ["Little Women", "Louisa May Alcott", "Rachel", "Do not let Joey tell you the ending"],
                ["Jurassic Park", "Michael Crichton", "Ross", "He has notes"],
            ],
        ],
        'columns' => [
            'title' => "Choose what each row should hold.",
            'body' => "Name the columns yourself. Keep a title and note, or add the details that fit the list: city, cuisine, recommendation, colour reference or anything else you want to keep as text.",
            'closing' => "You can add, rename and reorder columns as the list takes shape. It is allowed to become useful before it becomes perfectly organised.",
        ],
        'references' => [
            'title' => "Keep everyday references together.",
            'body' => "A paint list might have Room, Colour and Finish. A travel list might have Place, Area and Why go. Each item keeps the same kinds of information, so comparing the details is easier.",
            'body2' => "For a full set of instructions or a longer explanation, use a :link alongside the list in the same folder.",
            'note' => "note",
            'label' => "The list Paint references, with a column for the room, the colour and the finish, beside the page that edits its columns: Room, Colour and Finish, each with a field to rename it and a menu to move or remove it, and a field to add a new column.",
        ],
        'ideas' => [
            'title' => "A list of ideas is different from the things you own.",
            'body' => "Keep books you want to read in a list. Keep the particular books you own in your :link when you want their condition, location or loan history.",
            'inventory' => "inventory",
            'closing' => "You can use both. They answer different questions, which is more than can be said for some meetings.",
            'listCaption' => "A book you want to read",
            'thingCaption' => "A copy you own",
            'label' => "The same book twice. As a row of the list Books to read: The Shining, by Stephen King, recommended by Joey. And as a possession of the Books type: a paperback of The Shining, kept on the top shelf of the living room bookcase.",
        ],
        'assistant' => [
            'title' => "Add an item while the recommendation is fresh.",
            'body' => "A :link can work with supported lists, columns and items. The saved list stays available in Monica for you to browse and edit.",
            'linkLabel' => "compatible assistant",
            'prompt' => "“Add this to my Books to read list in Monica: The Shining, by Stephen King, recommended by Joey.”",
            'name' => "Your assistant",
            'connected' => "Monica connected",
            'answer' => "Added The Shining to Books to read, with Stephen King as the author and Joey as the one who recommended it.",
            'label' => "A request to an assistant to add a book to a list in Monica, and its answer once the item is added.",
        ],
        'faq' => [
            'title' => "A few useful answers.",
            'items' => [
                [
                    'q' => "Are these spreadsheets?",
                    'a' => "They are lists with named text columns and rows. They do not provide spreadsheet formulas or calculated fields.",
                ],
                [
                    'q' => "Does “Recommended by” automatically link to a contact?",
                    'a' => "No. A list cell holds text. A name written there is not a structured contact relationship.",
                ],
                [
                    'q' => "Where do lists live?",
                    'a' => "Every list belongs to a :link inside a vault.",
                    'link' => ['label' => "Knowledge folder", 'page' => 'folders'],
                ],
            ],
        ],
        'cta' => [
            'title' => "Make a list you will actually come back to.",
            'body' => "Start with the next recommendation someone gives you.",
            'button' => "Start using Monica",
        ],
    ],

    /**
     * The folders page: the folders of Knowledge and its search. Its Home
     * folder, its folder names and its paint list are the knowledge page's
     * (`knowledge.folders`, `knowledge.home`, `knowledge.list`), so the pages
     * cannot disagree. `ui` holds the folder menu's own words, as Erica
     * translates them.
     */
    'folders' => [
        'hero' => [
            'eyebrow' => "Folders & organisation",
            'title' => "Give useful information a place you will recognise.",
            'lede' => "Home. Food. Travel. A few familiar folder names can make the difference between “I saved that” and actually finding it.",
            'body' => "Organise your :link into folders that hold notes and lists together.",
            'knowledge' => "personal knowledge",
            'cta' => "Start using Monica",
            'label' => "Three folders from Knowledge’s contents, side by side. Home, with its notes and lists: Appliances, Home maintenance, Maintenance schedule, Paint references, Water shutoff and Wi-Fi information. Food and Recipes: Favorite cocktails, Favorite restaurants, Grandma’s lasagna and Recipes. Travel: Countries visited, Japan trip memories, Places to visit and Travel wishlist.",
        ],
        // The folder menu's own words, as Erica translates them.
        'ui' => [
            'rename' => "Rename",
            'moveAbove' => "Move above :other",
            'moveBelow' => "Move below :other",
            'delete' => "Delete folder",
        ],
        // Two more folders of the demo vault, in the shape of `knowledge.home`:
        // kind, title, the kind line, when it was edited, a note's headings.
        'food' => [
            ['note', "Favorite cocktails", "Note", "Edited 3 months ago", ["Negroni", "Margarita"]],
            ['list', "Favorite restaurants", "List of 3 items", "Edited 1 month ago", []],
            ['note', "Grandma’s lasagna", "Note", "Edited 5 days ago", ["Ingredients", "Method"]],
            ['list', "Recipes", "List of 4 items", "Edited 2 weeks ago", []],
        ],
        'foodCount' => "4 notes and lists",
        'travel' => [
            ['list', "Countries visited", "List of 4 items", "Edited 2 months ago", []],
            ['note', "Japan trip memories", "Note", "Edited 4 months ago", ["Tokyo", "Kyoto"]],
            ['note', "Places to visit", "Note", "Edited 3 weeks ago", []],
            ['list', "Travel wishlist", "List of 3 items", "Edited 1 week ago", []],
        ],
        'travelCount' => "4 notes and lists",
        'simple' => [
            'title' => "Start simple, then change your mind.",
            'body' => "Create named folders for the topics you use. Rename or reorder them as your information grows. Move a note or list into another folder when that makes more sense.",
            'closing' => "Folders use a single level. You do not need to remember which subfolder contains the subfolder containing the answer. A small mercy.",
            'label' => "The folders of Knowledge, each at the same level, Home open on its notes and lists. The menu of the Personal folder is open: rename it, move it above Home, move it below Travel, or delete it.",
        ],
        'together' => [
            'title' => "Let notes and lists live together.",
            'body' => "A Home folder can hold a :note explaining where the water shutoff is and a :list of paint references. One topic, two useful formats.",
            'note' => "note",
            'list' => "list",
            'closing' => "Every note and list has a folder, so there is a clear place to browse for it later.",
        ],
        'search' => [
            'title' => "Browse the contents. Search the words.",
            'body' => "The contents view brings together your folders and their documents. Notes can show headings that lead you to the relevant section; lists show their kind and item count.",
            'body2' => "Knowledge search looks through saved titles and content, including list cells. Use the words you remember, then open the result in context.",
            // A word typed into the search field: it must be written in a
            // cell of `knowledge.list`, so the search finds the paint list.
            'query' => "purple",
            'label' => "Knowledge searched for the word purple. The folders keep only Home, with the one list that holds the word: Paint references, open beside them, where the living room is painted purple.",
        ],
        'vaults' => [
            'title' => "Keep separate spaces when you need them.",
            'body' => "Folders organise topics inside a vault. :link separate larger parts of your life, each with its own Knowledge records.",
            'vaults' => "Vaults",
            'body2' => "An authorised :link can also work with supported folders, notes and lists. You can review the organisation in Monica afterwards.",
            'assistant' => "compatible assistant",
            // The Work vault's folders: name and count.
            'work' => [
                ['name' => "Clients", 'count' => "5"],
                ['name' => "Onboarding", 'count' => "3"],
                ['name' => "Suppliers", 'count' => "2"],
            ],
            'label' => "The folders of Knowledge in two vaults. In Personal: Home, Personal, Travel, Health and Fitness, Books and Movies, Food and Recipes, Technology, Ideas and Projects. In Work: Clients, Onboarding and Suppliers.",
        ],
        'faq' => [
            'title' => "A few useful answers.",
            'items' => [
                [
                    'q' => "Can I nest folders?",
                    'a' => "No. Knowledge folders currently sit at a single level. Notes and lists appear inside them.",
                ],
                [
                    'q' => "What happens when I delete a folder?",
                    'a' => "If it contains notes or lists, Monica asks whether to move them to another folder or delete them with it. The last folder is kept so Knowledge still has somewhere to put its documents.",
                ],
                [
                    'q' => "Is Knowledge search a whole-account search?",
                    'a' => "It searches Knowledge within the vault you are using. It is not a claim that every record across your account is searched together.",
                ],
            ],
        ],
        'cta' => [
            'title' => "Start with three folders, or just one.",
            'body' => "The best filing system is the one you can remember without a filing system.",
            'button' => "Start using Monica",
        ],
    ],

    'relationships' => [
        // Words more than one drawing uses.
        'add' => "Add a relationship",
        'sibling' => "Sibling",

        'hero' => [
            'title' => "Understand how people are connected.",
            'intro' => "Her sister. His partner. The friend who introduced you.",
            'lede' => "Keep track of the people around someone, with relationships that make sense from both sides.",
            'cta' => "Create your account",
            'label' => "Ross Geller’s relationships in Monica, 8 of them. Family: Monica Geller, his sister; Jack Geller, his father; Judy Geller, his mother; and Emma Geller-Green, his daughter. Romantic: Rachel Green, his partner. Friends: Chandler Bing, Joey Tribbiani and Phoebe Buffay.",
            'count' => "8 relationships",
            // The people in each group are in the template, in this order.
            'groups' => [
                ['title' => "Family", 'roles' => ["Sister", "Father", "Mother", "Daughter"]],
                ['title' => "Romantic", 'roles' => ["Partner"]],
                ['title' => "Friends", 'roles' => ["Friend", "Friend", "Friend"]],
            ],
        ],

        'sides' => [
            'title' => "Ross’s sister is Monica. Monica’s brother is Ross.",
            'lead' => "Add a relationship once, and Monica shows it on both people’s pages.",
            'body' => "Choose the type, check who holds each role, and link the two people. Family, friends, partners and colleagues all have a place.",
            'label' => "Adding a relationship in Monica. The type is sibling on both sides, Ross Geller is one sibling and Monica Geller is being chosen as the other, with a button to swap the two roles. Below it, the result on both pages: on Ross’s page, Monica Geller, his sister; on Monica’s page, Ross Geller, her brother.",
            'typeLabel' => "Relationship type",
            'type' => "Sibling ↔ Sibling",
            'swap' => "Swap the two roles",
            'cancel' => "Cancel",
            'submit' => "Add relationship",
            // One card per person, Ross's first.
            'pages' => [
                ['title' => "On Ross’s page", 'role' => "Sister"],
                ['title' => "On Monica’s page", 'role' => "Brother"],
            ],
        ],

        'tree' => [
            'title' => "Some connections are easier to see.",
            'body' => [
                "A family tree brings parents, partners and children together, so you can follow the connections without piecing them together from notes.",
                "Open Ross’s page to see where Monica, his parents and Emma fit into the picture. His immediate family is also shown on his overview.",
            ],
            'label' => "Ross Geller’s family tree in Monica: his parents Jack and Judy Geller above him, his sister Monica Geller and his partner Rachel Green beside him, and his daughter Emma Geller-Green below. Only parentage and partnerships are drawn. Beside it, his immediate family on his overview: his parents Jack, 68, and Judy, 66; his sister Monica, 57; his current partner Rachel, 57; and his daughter Emma, 24.",
            'heading' => "Family tree",
            'note' => "Only parentage and partnerships are drawn here. Friends and colleagues stay in the list.",
            'family' => "Immediate family",
            'add' => "Add",
            'groups' => ["Parents", "Siblings", "Current partner", "Children"],
        ],

        'unknown' => [
            'title' => "You do not need to know everybody yet.",
            'lead' => "Joey mentioned a sister. You want to remember the connection, even if you have never met her.",
            'body' => [
                "Choose someone already in Monica, add someone by name, or record an unnamed person when all you know is their role.",
                "You can keep someone as a partial contact, outside your main contact list, when you only need them for the connection.",
            ],
            'label' => "Adding a relationship to Joey Tribbiani in Monica: a sibling, with three ways to say who. I do not know their name is selected, which records the role and nothing else. The others are I know their name, and choose someone already written down. Below, an unticked box to create a contact record for this person.",
            'subtitle' => "Say how somebody is connected to Joey Tribbiani.",
            // The first is the one selected.
            'options' => [
                ['title' => "I do not know their name", 'hint' => "Records the role and nothing else"],
                ['title' => "I know their name", 'hint' => "A first name on its own is enough"],
                ['title' => "Choose someone already written down", 'hint' => "Links two people you already keep"],
            ],
            'record' => [
                'title' => "Create a contact record for this person",
                'hint' => "Leave it off and they stay out of your list of people, with a page of their own all the same.",
            ],
        ],

        'history' => [
            'title' => "Relationships have a history.",
            'lead' => "People get together. They separate. Connections change.",
            'body' => "Record when a relationship started or ended, and keep past relationships alongside current ones. Ross’s former partners remain part of his story.",
            'label' => "Ross Geller’s romantic history in Monica. Current: Rachel Green, his partner since 6 May 2004. Past, both ended: Emily Waltham, his spouse from 1998 to 1999, and Carol Willick, his spouse from 1987 to 1993. Beside it, the dates of his marriage to Emily being entered: started 1998, ended 1999.",
            'heading' => "Romantic history",
            'current' => "Current",
            'past' => "Past",
            // The people are in the template, in this order: Rachel, Emily, Carol.
            'partners' => ["Partner · since 6 May 2004", "Spouse · 1998 to 1999", "Spouse · 1987 to 1993"],
            'ended' => "Ended",
            'started' => "Started",
            'endedLabel' => "Ended",
            'optional' => "optional",
        ],

        'types' => [
            'title' => "Use the words that fit.",
            'lead' => "“Friend” is a start. Sometimes “Roommate” says more.",
            'body' => [
                "Create your own relationship types and organise them into categories. Choose whether the relationship reads the same from both sides, like Monica and Rachel being roommates, or differently, like a godparent and godchild.",
                "You can also adjust the wording and order of existing types, and stop offering ones you no longer use without removing the relationships already recorded.",
            ],
            'label' => "The relationship types in Monica. In Friends, supplied with your account: Friend, supplied; Roommate, your own; and Pen pal, no longer offered. In Godparents, your own category: Godparent and godchild, your own. Beside them, Roommate being edited: it reads the same from both sides, so Monica Geller is Rachel Green’s roommate, and Rachel Green is Monica Geller’s roommate.",
            'heading' => "Relationship types",
            'add' => "Add a type",
            'categories' => [
                ['name' => "Friends", 'note' => "Supplied with your account", 'types' => [
                    ['name' => "Friend", 'pair' => "Friend ↔ Friend", 'badge' => "Supplied"],
                    ['name' => "Roommate", 'pair' => "Roommate ↔ Roommate", 'badge' => "Yours"],
                    ['name' => "Pen pal", 'pair' => "Pen pal ↔ Pen pal", 'badge' => "Not offered"],
                ]],
                ['name' => "Godparents", 'note' => "Your category", 'types' => [
                    ['name' => "Godparent / Godchild", 'pair' => "Godparent → Godchild", 'badge' => "Yours"],
                ]],
            ],
            'reads' => "How it reads",
            // The first is the one selected.
            'options' => [
                ['title' => "The same from both sides", 'hint' => "Both people are described with the same word, as with Sibling or Friend."],
                ['title' => "Different on each side", 'hint' => "Each person is described with a different word, as with Parent and Child."],
            ],
            'roleLabel' => "Role, on both sides",
            'role' => "Roommate",
            'sentences' => ["Monica Geller is Rachel Green’s roommate.", "Rachel Green is Monica Geller’s roommate."],
        ],
    ],

    'vaults' => [
        // Words more than one drawing uses. A vault's tile shows the first
        // letter of its name.
        'personal' => "Personal",
        'work' => "Work",
        'default' => "Default",
        'heading' => "Your vaults",

        'hero' => [
            'title' => "A place for each part of your life.",
            'intro' => "Friends and family. People you know through work. The members of your local club.",
            'lede' => "Keep them together or give each group its own space. Vaults help you organise Monica around your life.",
            'cta' => "Create your account",
            'label' => "Your vaults in Monica. Personal, the default, opened 1 hour ago, with Rachel, Chandler, Ross, Joey and 20 more, no open tasks and 2 dates this month. Work, opened 2 days ago, with Marcel, Inès, Sam and 6 more, 3 open tasks and 1 date this month. And a space to start another vault.",
            'new' => "New vault",
            // Personal first, then Work. The people are in the template.
            'vaults' => [
                ['opened' => "Opened 1 hour ago", 'more' => "and 20 more"],
                ['opened' => "Opened 2 days ago", 'more' => "and 6 more"],
            ],
            'stats' => ["Open tasks", "Dates this month"],
            'another' => [
                'title' => "Start another vault",
                'body' => "Work, a club, the family on the other side. Nothing in it is visible from here.",
            ],
        ],

        'one' => [
            'title' => "One vault might be all you need.",
            'lead' => "Monica starts you with a Personal vault. You can keep everyone there and carry on.",
            'body' => "When you want a separate space, create another vault. Give it a name and a colour so it is easy to recognise.",
            'label' => "Creating a vault in Monica. The name is Work, the description reads: the restaurant, the suppliers and the people I trained with. The colour is teal, chosen from eight, and a preview shows the Work tile in that colour.",
            'create' => "Create a vault",
            'name' => "Name",
            'description' => "Description",
            'optional' => "optional",
            'value' => "The restaurant, the suppliers and the people I trained with.",
            'colour' => "Colour",
            'cancel' => "Cancel",
            'submit' => "Create vault",
        ],

        'split' => [
            'title' => "Central Perk in one. The restaurant in another.",
            'lead' => "Monica Geller might keep Rachel, Chandler and the rest of the group in Personal, with her restaurant colleagues in Work.",
            'body' => "Each vault has its own contact list, relationships, timeline and reminders. A search stays within the vault you are using, so you can focus on that part of your life.",
            'label' => "Two vaults side by side in Monica. In Personal: Rachel Green, roommate; Chandler Bing, partner; Ross Geller, brother; Joey Tribbiani and Phoebe Buffay, friends. In Work, a search for Rachel finds nobody, because search looks in this vault only. Its people are Marcel Duval, sous-chef; Inès Ortega, pastry chef; and Sam Whitfield, restaurant owner.",
            'people' => "People",
            'search' => "Search Personal",
            'query' => "Rachel",
            'empty' => [
                'title' => "Nobody called Rachel in Work",
                'body' => "Search looks in this vault only. Switch to another vault to search there.",
            ],
            // The people are in the template, in this order.
            'personalRoles' => ["Roommate", "Partner", "Brother", "Friend", "Friend"],
            'workRoles' => ["Sous-chef", "Pastry chef", "Restaurant owner"],
        ],

        'templates' => [
            'title' => "Different spaces can keep different details.",
            'lead' => "You probably remember different things about a close friend and a colleague.",
            'body' => "Choose a default contact template for each vault. New contacts start with the structure you selected, whether that means favourite foods and shared memories or a role and an area of expertise.",
            'label' => "Two contacts in Monica, each from a different vault. Rachel Green, in Personal, uses the Friends and family template: her favourite food is trifle, as long as it has no beef in it, and a shared memory is her arriving at Central Perk in a wedding dress in 1994. Marcel Duval, in Work, uses the Colleagues template: his role is sous-chef and his area of expertise is sauces and fish. Below, the default template for Work is set to Colleagues.",
            // Rachel first, then Marcel.
            'cards' => [
                ['template' => "Personal · Friends and family template", 'fields' => [
                    ['label' => "Favourite foods", 'value' => "Trifle, as long as it has no beef in it"],
                    ['label' => "Shared memories", 'value' => "Arrived at Central Perk in a wedding dress, 1994"],
                ]],
                ['template' => "Work · Colleagues template", 'fields' => [
                    ['label' => "Role", 'value' => "Sous-chef"],
                    ['label' => "Area of expertise", 'value' => "Sauces and fish"],
                ]],
            ],
            'defaultFor' => "Default template for Work",
            'choice' => "Colleagues",
        ],

        'switch' => [
            'title' => "Pick up where you need to.",
            'lead' => "Switch vaults to see the people, events and reminders that belong there.",
            'body' => "Choose a default vault to make the space you use most your starting point.",
            'label' => "The vault switcher in Monica, open while in Work. Your vaults: Personal, the default, with 24 people, and Work, selected, with 9 people, then all vaults. Below, the default vault setting, Personal: the vault you land in after signing in.",
            'counts' => ["24 people", "9 people"],
            'all' => "All vaults",
            'defaultLabel' => "Default vault",
            'hint' => "The vault you land in after signing in.",
        ],

        'apart' => [
            'title' => "Separate spaces, still your account.",
            'lead' => "Vaults organise your information within your account. They are yours alone: other people cannot join them or sign in to see what you have recorded.",
            'body' => "Choose where someone belongs before adding them. Contacts cannot currently move between vaults, and relationships connect people within the same vault.",
        ],
    ],

    'sharing' => [
        // Words more than one drawing uses.
        'optional' => "optional",
        'stops' => "Stops working",
        'week' => "In 7 days",
        'password' => "Password",
        'cancel' => "Cancel",
        'address' => "Address",
        'phone' => "Phone",
        // The sections of Joey's page, in the order the selection lists them.
        'sections' => ["Ways to connect", "Food preferences", "Personal details", "Work", "Notes", "Fields you marked sensitive"],

        'hero' => [
            'title' => "Share only what you choose.",
            'intro' => "Someone needs an address, a phone number, or a few useful details.",
            'lede' => "Share selected sections of a contact’s page through a read-only link. Choose what it shows, how long it works, and when to stop access.",
            'cta' => "Create your account",
            'label' => "Sharing Joey Tribbiani’s page in Monica, from the Personal vault. The link is read only, always: whoever opens it needs no account, joins nothing, and can change nothing. The link is named Joey’s birthday, it is for Rachel Green, it stops working in 7 days, and no password is set. Going out: 2 of 6 sections and his name, nothing else.",
            'readOnly' => "Read only, always",
            'heading' => "Share Joey Tribbiani",
            'body' => "A private link to this one page. Whoever opens it needs no account, joins nothing, and can change nothing.",
            'vault' => "Personal · Friends and family",
            'link' => "The link itself",
            'linkBody' => "Both of these are for you. Whoever opens the link never sees them.",
            'name' => "Name this link",
            'nameValue' => "Joey’s birthday",
            'who' => "Who it is for",
            'passwordHint' => "Asked for before the page opens",
            'out' => "Going out",
            'summary' => "2 of 6 sections and his name. Nothing else.",
            'create' => "Create sharing link",
            'note' => "You can change what it shows afterwards, or revoke it.",
        ],

        'visitor' => [
            'title' => "Rachel is organising Joey’s birthday.",
            'lead' => "She needs his address and phone number. Your notes about his auditions can stay with you.",
            'body' => "Create a link to Chandler’s page and select the sections Rachel needs. She can open it without a Monica account and cannot change anything.",
            'label' => "Joey Tribbiani’s page as Rachel sees it, shared with her by Monica Geller, read only, until 20 October 2026. Ways to connect: his address, 495 Grove Street, Apt 19, New York, and his phone number. A note explains that this is a page from somebody’s private records, with nothing to sign in to and nothing to reply to.",
            'by' => "Shared with you by Monica Geller",
            'until' => "Read only · ends 20 October 2026",
            'oldAddress' => "495 Grove Street, Apt 19, New York",
            'notice' => "This is a page from somebody’s private records, shared with you as it stands today. There is nothing to sign in to and nothing to reply to here.",
        ],

        'selection' => [
            'title' => "A little or a little more. You decide.",
            'lead' => "Each link has its own selection of sections. Share contact information with one person and a different set of details with another.",
            'body' => [
                "Fields you marked sensitive are excluded by default. You can choose to include them when needed.",
                "Life events, relationships, reminders, photos, attached files and change history stay out of the shared page.",
            ],
            'label' => "Two links to Chandler’s page, each with its own sections. For Rachel, Joey’s birthday: ways to connect and food preferences, while personal details, work, notes and the fields you marked sensitive are left out. For the agent, headshots and contracts: ways to connect and work. Never on a shared page: life events, relationships, reminders, photos, attached files and change history.",
            // Which sections each link shows, by their place in `sections`,
            // is in the template.
            'links' => [
                ['title' => "For Rachel", 'meta' => "Joey’s birthday · 2 sections"],
                ['title' => "For the agent", 'meta' => "Headshots and contracts · 2 sections"],
            ],
            'sensitive' => "Sensitive",
            'never' => "Never on a shared page",
            'kept' => ["Life events", "Relationships", "Reminders", "Photos", "Attached files", "Change history"],
        ],

        'expiry' => [
            'title' => "Give the link an end date.",
            'lead' => "Let Rachel’s link work for seven days, thirty days, or three months. You can also leave a link open until you revoke it.",
            'body' => "Add a password when you want another layer of protection. Anyone holding an unprotected link can open it, so share it with care.",
            'label' => "Choosing when a link stops working: in 7 days, on 20 October 2026, is selected. The others are in 30 days, on 12 November 2026, in 3 months, on 13 January 2027, and until you revoke it. Below, a password has been set, and is asked for before the page opens.",
            // The first is the one selected.
            'options' => [
                ['label' => "In 7 days", 'date' => "20 October 2026"],
                ['label' => "In 30 days", 'date' => "12 November 2026"],
                ['label' => "In 3 months", 'date' => "13 January 2027"],
            ],
            'forever' => "Until you revoke it",
            'hint' => "Asked for before the page opens.",
        ],

        'send' => [
            'title' => "Send it your way.",
            'lead' => "Copy the link and send it through the conversation you already use.",
            'body' => "Monica does not email the recipient or send an invitation. If you added a password, pass it along separately.",
            'label' => "A new sharing link in Monica: the link is live. Copy it now, because this is the only time it can be shown in full, so a lost link is replaced rather than recovered. Buttons to copy the link and to open it as a visitor. Nothing is emailed: if you set a password, tell Rachel separately from the address.",
            'heading' => "The link is live",
            'warning' => "Copy it now. This is the only time it can be shown in full, so a lost link is replaced rather than recovered.",
            'copy' => "Copy the link",
            'open' => "Open it as a visitor",
            'note' => "Nothing is emailed. If you set a password, tell Rachel separately from the address.",
        ],

        'update' => [
            'title' => "Keep the details up to date.",
            'lead' => "Joey moved. Update his address in Monica, and Rachel sees the new address the next time she opens the shared page.",
            'body' => "You can also change the sections a link shows, its password or its expiry date without changing the address of the link.",
            'label' => "Joey’s address being edited in your Monica, to 90 Bedford Street, Apt 20, New York. Beside it, Rachel’s shared page, at the same link, already shows the new address, with the same phone number.",
            'edit' => "Edit address",
            'where' => "In your Monica",
            'newAddress' => "90 Bedford Street, Apt 20, New York",
            'save' => "Save changes",
            'shared' => "Rachel’s shared page",
            'same' => "Same link",
        ],

        'visits' => [
            'title' => "See when the link was opened.",
            'lead' => "Each link keeps a visit history, including when it was opened and roughly where the visit came from. Failed password attempts appear there too.",
            'body' => "The history records visits, rather than confirming who was behind them. Recipients do not sign in.",
            'label' => "The visits to a sharing link, 3 in total: opened today at 09:42 from New York, United States; a wrong password today at 09:41, a failed attempt, from New York; and opened yesterday at 21:15 from New York. Locations are approximate, and nothing about the visitor is recorded.",
            'heading' => "Visits",
            'total' => "3 in total",
            // Newest first.
            'entries' => [
                ['what' => "Opened", 'when' => "Today at 09:42 · New York, United States"],
                ['what' => "Wrong password", 'when' => "Today at 09:41 · New York, United States", 'badge' => "Failed attempt"],
                ['what' => "Opened", 'when' => "Yesterday at 21:15 · New York, United States"],
            ],
            'note' => "Locations are approximate. Nothing about the visitor is recorded.",
        ],

        'revoke' => [
            'title' => "Stop access when you are done.",
            'lead' => "The birthday is over. Revoke Rachel’s link, and it stops working immediately.",
            'body' => "You can revoke a link at any time, even if you originally gave it no end date. If someone needs access again, create a new one.",
            'label' => "Revoking Rachel’s link in Monica. The link stops working as soon as you press this, and it cannot be undone. Joey’s page stays as it is.",
            'heading' => "Revoke Rachel’s link?",
            'warning' => "The link stops working as soon as you press this, and it cannot be undone. Joey’s page stays as it is.",
            'confirm' => "Revoke this link",
        ],
    ],

    /**
     * The API and MCP page, "Your contacts, connected to your tools". The
     * assistants' names (Claude, ChatGPT, Gemini) are product names and are
     * the same in every language, so they are in the template. So are the
     * tool names and the request in the code sample, which are code.
     */
    'api' => [
        // Words more than one drawing uses.
        'explore' => "Explore the API",

        'hero' => [
            'title' => "Your contacts, connected to your tools.",
            'intro' => "Use Monica with Claude, ChatGPT, Gemini or your own scripts. Look up a contact, record a moment, or set a reminder from the tools you already use.",
            'lede' => "Connect through MCP where your assistant supports it, or build your own connection with the API.",
            'cta' => "Create your account",
            'label' => "A conversation with Claude about the week ahead, with Monica connected. You ask: Chandler has his audition on Wednesday, remind me next Tuesday to ask him how he’s feeling about it. Claude uses Monica’s create_reminder tool, which adds the reminder Ask Joey about his audition, on Tuesday 20 October, in the Personal vault, and replies that Monica will remind you that day.",
            'chat' => "The week ahead",
            'connected' => "Monica connected",
            'ask' => "Chandler has his audition on Wednesday. Remind me next Tuesday to ask him how he’s feeling about it.",
            'reminder' => "Ask Joey about his audition",
            'when' => "Tuesday 20 October · Personal",
            'done' => "Done. Monica will remind you on Tuesday 20 October to ask Joey about his audition.",
        ],

        'conversation' => [
            'title' => "Keep Monica close to the conversation.",
            'lead' => "You are talking to your assistant about the week ahead. Joey’s audition comes up. Set a reminder while you are thinking about it.",
            'body' => [
                "Monica’s MCP server gives compatible assistants tools to work with your account.",
                "The assistant uses Monica’s available tools to carry out your request.",
            ],
            'label' => "Three example requests and the Monica tool each one uses. Find Chandler Bing in my Personal vault: search_contacts. Record dinner with Phoebe yesterday at Central Perk: create_life_event. Remind me next Tuesday to ask Joey about his audition: create_reminder.",
            'examples' => "Example requests",
            // The tool each request uses is in the template, in this order.
            'requests' => [
                "“Find Chandler Bing in my Personal vault.”",
                "“Record dinner with Phoebe yesterday at Central Perk.”",
                "“Remind me next Tuesday to ask Joey about his audition.”",
            ],
        ],

        'assistants' => [
            'title' => "Claude, ChatGPT, Gemini—and room for more.",
            'lead' => "MCP is a shared connection standard. It lets assistants work with applications such as Monica.",
            'body' => [
                "Use a client that supports connecting to Monica’s remote MCP server. Depending on the product, plan and setup, that can mean Claude, ChatGPT, a Gemini-based tool, or another MCP-compatible application.",
                "Support varies between clients: an assistant’s name alone does not guarantee it can connect. Follow Monica’s connection guide to check the requirements.",
            ],
            'guide' => "Read the assistant connection guide",
            'label' => "The assistants that can connect to Monica: Claude, ChatGPT, Gemini-based tools, and other MCP-compatible clients.",
            'gemini' => "Gemini-based tools",
            'others' => "Other MCP-compatible clients",
        ],

        'scripts' => [
            'title' => "Your scripts can join in, too.",
            'lead' => "The JSON API gives your own software a way to work with Monica.",
            'body' => [
                "Create contacts and vaults, record life events, manage reminders, or build templates. Bring contacts from another system or connect Monica to a workflow you already have.",
                "Requests use an API key. Responses come back as JSON.",
            ],
            'label' => "A request to Monica’s API that creates a contact called Gunther in a vault, authorised with an API key, and the response: 201 Created, with the new contact’s id, its first name and its vault.",
        ],

        'coverage' => [
            'title' => "Useful today. Still growing.",
            'lead' => "Here is how much of Monica you can currently reach through these connections:",
            'caption' => "How much of Monica the JSON API and MCP reach",
            'operations' => "Supported user operations",
            'feature' => "Feature coverage",
            // JSON API first, then MCP.
            'operationsValues' => ["55 of 76", "34 of 76"],
            'featureValues' => ["72.4%", "44.7%"],
            'tools' => "Monica provides :tools, covering :endpoints.",
            'toolsCount' => "87 MCP tools",
            'endpoints' => "60.8% of its 143 API endpoints",
            'audit' => "These figures come from a source-code audit dated :date. Feature coverage uses a checklist of 76 user operations; endpoint coverage counts individual API routes. They measure availability, not reliability or an assistant’s success rate.",
            'date' => "13 October 2026",
        ],

        'scope' => [
            'title' => "Know what you can do.",
            'lead' => "Both connections support finding and creating contacts, recording life events, managing manual reminders, and working on templates.",
            'body' => [
                "Some things still happen in the web app: reading or editing a contact’s complete custom information, managing relationships between people, and creating sharing links.",
                "The API also supports managing vaults and template tabs. MCP does not yet offer those operations.",
            ],
            'label' => "What each connection reaches. Through the API and MCP: find contacts, create contacts, record life events, manage manual reminders, and work on templates. Through the API only, for now: manage vaults and manage template tabs. Only in the web app: a contact’s complete custom information, relationships between people, and sharing links.",
            'groups' => [
                ['title' => "API and MCP", 'items' => ["Find contacts", "Create contacts", "Record life events", "Manage manual reminders", "Work on templates"]],
                ['title' => "API only, for now", 'items' => ["Manage vaults", "Manage template tabs"]],
                ['title' => "In the web app", 'items' => ["A contact’s complete custom information", "Relationships between people", "Sharing links"]],
            ],
        ],

        'access' => [
            'title' => "You choose the access.",
            'lead' => "Create and revoke API keys in your settings. Review connected assistants and disconnect them when you are done.",
            'body' => "Connections work within your account through the operations Monica exposes. Information an assistant retrieves is passed to the service running that assistant, so choose a service you trust with those details.",
            'label' => "Your connections in Monica’s settings. Connected assistants: Claude, last used 4 minutes ago, and ChatGPT, last used 3 days ago, each with a button to disconnect it. API keys: one called Import from old address book, ending in 3f9a, with a button to revoke it, and a button to create a new key.",
            'assistants' => "Connected assistants",
            // Claude first, then ChatGPT.
            'used' => ["Last used 4 minutes ago", "Last used 3 days ago"],
            'disconnect' => "Disconnect",
            'keys' => "API keys",
            'newKey' => "New key",
            'keyName' => "Import from old address book",
            'revoke' => "Revoke",
        ],

        'closing' => [
            'title' => "Start with one useful task.",
            'body' => "Record dinner with Phoebe. Set a reminder about Joey’s audition. Add a contact from your own script.",
            'connect' => "Connect an assistant",
        ],
    ],

    'privacyFeatures' => [
        // Words more than one drawing uses.
        'sensitive' => "Sensitive",
        'phone' => "Phone",
        'healthNote' => "Health note",

        'hero' => [
            'title' => "Personal details deserve a private place.",
            'lede' => "You record things about people because they matter to you. Choose what you keep, what you share, and which tools can access it.",
            'cta' => "Create your account",
            'label' => "Rachel Green’s page in Monica, in the Personal vault. Her phone number and birthday are shown. Her health note is marked sensitive, so its contents stay hidden behind a Reveal button.",
            'vault' => "Personal · Friend",
            'birthday' => "Birthday",
            'birthdayValue' => "5 May 1970",
            'reveal' => "Reveal",
        ],

        'audience' => [
            'title' => "Your contacts do not become an audience.",
            'lead' => "Adding Chandler to Monica does not send him an invitation or tell him what you wrote.",
            'body' => "Your account is for you. Nobody joins your vaults, and the people you record cannot open their pages unless you choose to share something with them.",
            'label' => "Chandler Bing was added to the Personal vault. His page holds a note about leaving his job, and has no sharing links, so Chandler cannot open it.",
            // :name is Chandler's name, drawn in bold.
            'added' => ":name was added to Personal.",
            'notes' => "Notes",
            'notesValue' => "Thinking about leaving his job in statistical analysis and data reconfiguration.",
            'links' => "Sharing links",
            'linksValue' => "None. Chandler cannot open this page.",
        ],

        'hidden' => [
            'title' => "Some details should stay out of sight.",
            'lead' => "Rachel’s phone number and a private note about her health deserve different treatment.",
            'body' => [
                "Mark a field as sensitive to keep its contents hidden on screen until you reveal them. Sensitive values are excluded from contact-list columns and left out of sharing links unless you explicitly include them.",
                "This helps prevent accidental exposure. Anyone signed in to your account can still reveal those values.",
            ],
            'label' => "Editing the Health note field with Mark as sensitive ticked: hidden on screen until you reveal it, and left out of list columns and sharing links. Beside it, the contact list shows names and phone numbers, and explains that Health note cannot be added as a column because it is sensitive.",
            'edit' => "Edit field",
            'fieldLabel' => "Label",
            'mark' => "Mark as sensitive",
            'markBody' => "Hidden on screen until you reveal it. Left out of list columns and sharing links.",
            'name' => "Name",
            'column' => "Health note cannot be added as a column because it is sensitive.",
        ],

        'share' => [
            'title' => "Share a little. Keep the rest.",
            'lead' => "Rachel needs Joey’s address for his birthday party. She does not need everything else on his page.",
            'body' => "Create a read-only sharing link with selected sections, an optional password and an expiry date. Change what it shows or revoke it when access is no longer needed.",
            'label' => "A sharing link called Joey’s birthday, for Rachel Green. It shows Ways to connect and hides everything else on Joey’s page. A password is asked for before the page opens, and the link ends on 20 October 2026, in 7 days. Buttons to change it or revoke it.",
            'link' => "Joey’s birthday",
            'change' => "Change",
            'for' => "For",
            'shows' => "Shows",
            'showsValue' => "Ways to connect",
            'hidden' => "Hidden",
            'hiddenValue' => "Everything else on Joey’s page",
            'password' => "Password",
            'passwordValue' => "Asked for before the page opens",
            'ends' => "Ends",
            'endsValue' => "20 October 2026, in 7 days",
            'revoke' => "Revoke this link",
        ],

        'tools' => [
            'title' => "Connect your tools deliberately.",
            'lead' => "An address-book app, a script or an assistant can access information through the connection you give it.",
            'body' => [
                "Choose whether an API key can read sensitive field values, revoke keys you no longer use, and disconnect assistants from your settings.",
                "When an assistant retrieves information, it passes that information to the service running it. Choose your connections with those details in mind.",
            ],
            'label' => "Creating an API key named Phone address book, with Can read sensitive field values left unticked. Below it, Claude is listed as a connected assistant, connected through OAuth, with a button to disconnect it.",
            'create' => "Create key",
            'keyName' => "Name this key",
            'keyValue' => "Phone address book",
            'sensitive' => "Can read sensitive field values",
            'sensitiveBody' => "Leave this off unless the tool needs them.",
            'assistants' => "Connected assistants",
            'via' => "Connected through OAuth",
            'disconnect' => "Disconnect",
        ],

        'protect' => [
            'title' => "Protect the way in.",
            'lead' => "Use a passkey or add two-factor authentication to your account. Keep recovery codes somewhere safe so you have a way back in.",
            'body' => "Passwords are stored as one-way hashes. Two-factor secrets and recovery codes are encrypted. Monica also stores API keys and sharing-link tokens as hashes rather than keeping their readable originals.",
            'label' => "Signing in: a passkey on a MacBook Air, added 2 days ago and active; an authenticator app, ready to turn on; and recovery codes, a way back in if you lose your device. How Monica stores it: passwords as a one-way hash, two-factor secrets and recovery codes encrypted, API keys and sharing-link tokens as a hash.",
            // In the order they are drawn: a passkey, an authenticator app,
            // recovery codes. The first action is a badge, the others buttons.
            'methods' => [
                ['title' => "Passkey", 'body' => "MacBook Air · added 2 days ago", 'action' => "Active"],
                ['title' => "Authenticator app", 'body' => "Ask for a code every time you sign in.", 'action' => "Turn it on"],
                ['title' => "Recovery codes", 'body' => "A way back in if you lose your device.", 'action' => "Show"],
            ],
            'stores' => "How Monica stores it",
            'rows' => [
                ["Passwords", "one-way hash"],
                ["Two-factor secrets", "encrypted"],
                ["Recovery codes", "encrypted"],
                ["API keys", "hash"],
                ["Sharing-link tokens", "hash"],
            ],
        ],

        'admins' => [
            'title' => "Know what administrators can see.",
            'lead' => "Monica’s administration screens show account information such as your name, email address, sign-in activity and storage usage.",
            'body' => [
                "They do not provide access to your contacts, reminders, files or the details inside your vaults.",
                "That distinction matters: it describes the administration screens. It does not mean the service operator is technically unable to access data stored on the server.",
            ],
            'label' => "Monica Geller’s account in the admin space: her email address, her last sign-in today at 08:12, and 48 MB of storage. Contacts, reminders, files and vault details are not shown there.",
            'space' => "Admin space",
            'email' => "Email",
            'signIn' => "Last sign-in",
            'signInValue' => "Today at 08:12",
            'storage' => "Storage",
            'storageValue' => "48 MB",
            'notice' => "Contacts, reminders, files and vault details are not shown here.",
        ],

        'hosting' => [
            'title' => "Choose where Monica lives.",
            'lead' => "Use the hosted service, or run Monica on your own server.",
            'body' => "Self-hosting lets you choose where your information is stored and who operates the service. It also puts updates, server security and backups in your hands.",
            'label' => "Two ways to run Monica. The hosted service is operated by Monica, and updates, security and backups are handled for you. On your own server, it is operated by you or whoever you choose, and updates, security and backups are in your hands.",
            'operated' => "Operated by",
            'upkeep' => "Updates, security, backups",
            'options' => [
                ['title' => "Hosted service", 'operated' => "Monica", 'upkeep' => "Handled for you"],
                ['title' => "Your own server", 'operated' => "You, or whoever you choose", 'upkeep' => "In your hands"],
            ],
        ],

        'logs' => [
            'title' => "See the activity on your account.",
            'lead' => "Your account logs let you review recorded activity, with its time and internet address. You can also see copies of emails Monica sent you.",
            'body' => "These records give you a way to check what happened when something looks unfamiliar.",
            'label' => "The activity log on a Monica account: signed in with a passkey today at 08:12, created an API key yesterday at 19:40, connected an assistant on 11 October 2026 at 21:05 from a different address, and changed the password on 7 October 2026 at 10:31. A second tab lists the emails Monica sent.",
            'activity' => "Activity",
            'emails' => "Emails sent",
            // What happened and when, newest first. The addresses beside them
            // are in the template, because they are not copy.
            'entries' => [
                ["Signed in with a passkey", "Today at 08:12"],
                ["Created an API key", "Yesterday at 19:40"],
                ["Connected an assistant", "11 October 2026 at 21:05"],
                ["Changed your password", "7 October 2026 at 10:31"],
            ],
        ],
    ],

    'languages' => [
        'hero' => [
            'title' => "Your language. Their names.",
            'lede' => "Use Monica in a language you feel at home in. Keep people’s names in the forms they use, and choose how dates, times and numbers appear.",
            'body' => "The people in your life do not all follow the same conventions. Your address book should leave room for that.",
            'cta' => "Create your account",
            'alt' => "A drawing of the world with pandas in every corner of it, surrounded by the flags of many countries.",
        ],

        'language' => [
            'title' => "Make yourself at home.",
            'lead' => "Monica is available in more than 30 languages, including French, Spanish, German, Japanese, Korean and Chinese.",
            'body' => "Choose your language in your preferences. It follows you across the devices you sign in from, and Monica sorts your contacts using that language’s sorting rules.",
            'label' => "The language setting, open on a list of languages each written in its own script, with French selected.",
            'field' => "Language",
            // What each language is called in the reader's language, next to
            // its own name for itself. The keys are language codes.
            'names' => [
                'es' => "Spanish",
                'de' => "German",
                'fr' => "French",
                'ja' => "Japanese",
                'ko' => "Korean",
                'zh' => "Chinese",
            ],
        ],

        'names' => [
            'title' => "A name deserves to be written properly.",
            'lead' => "Not everyone writes their given name first. Not every name fits neatly into two boxes.",
            'body' => [
                "Choose given name first or family name first for each contact, or let it follow your default preference. Add name parts where they help, or enter the full name exactly as it should appear.",
                "There is also room for prefixes, suffixes, nicknames and names before marriage. Ross can keep his “Dr.” Everyone else can decide whether to use it.",
            ],
            'label' => "Two name forms. Ross Geller’s has the prefix Dr., and follows the default name order. Kim Ji-woo’s is set to family name first, with the nickname Jiji.",
            'optional' => "optional",
            'prefix' => "Prefix",
            'prefixValue' => "Dr.",
            'suffix' => "Suffix",
            'suffixPlaceholder' => "Jr, PhD",
            'first' => "First name",
            'last' => "Last name",
            'readsAs' => "Reads as",
            'follow' => "Follow my preference",
            'familyFirst' => "Family name first",
            'nickname' => "Nickname",
            'maiden' => "Name before marriage",
        ],

        'forms' => [
            'title' => "One person. More than one way to write their name.",
            'lead' => "Keep a name in its original writing system alongside another written form, a transliteration or a pronunciation guide.",
            'body' => [
                "A transliteration lets you record the name using another writing system. A pronunciation guide helps you remember how to say it.",
                "These forms belong to the same contact. You enter them yourself, with optional language and writing-system labels to keep them clear.",
            ],
            'label' => "Kim Ji-woo’s name written three ways: 김지우 in Hangul, Kim Ji-woo in Latin letters, and a pronunciation guide.",
            'heading' => "Name",
            'hint' => "Ways of writing the same name.",
            'written' => "Written form · Korean · Hangul",
            'transliteration' => "Transliteration · Latin",
            'pronunciation' => "Pronunciation guide",
            // How Ji-woo's name sounds, spelled for a reader of this language.
            'pronunciationValue' => "kim jee-oo",
            'add' => "Add another way to write this name",
        ],

        'display' => [
            'title' => "Choose the name you want to see.",
            'lead' => "Select one saved form as the contact’s display name. Monica uses it in lists, page titles, notifications and initials.",
            'body' => "The other forms stay on the contact. Changing your interface language does not choose a different name for you.",
            'label' => "The transliteration Kim Ji-woo is chosen as the display name, and appears in the contact list, as the page title and in a birthday notification.",
            'written' => "Written form",
            'transliteration' => "Transliteration",
            'badge' => "Display name",
            'list' => "List",
            'pageTitle' => "Page title",
            'notification' => "Notification",
            'birthday' => ":name’s birthday is tomorrow",
        ],

        'dates' => [
            'title' => "Dates you do not have to decode.",
            'lead' => "Does 04/05 mean April 5 or 4 May? Choose the format you are comfortable reading.",
            'body' => "Set your date format, choose a 12-hour or 24-hour clock, and select the separators used in numbers. These preferences are separate from your language, so you can combine them the way you prefer.",
            'label' => "The dates, times and numbers settings, with day before month, the 24-hour clock and a space between thousands. The preview reads: :preview",
            'heading' => "Dates, times and numbers",
            'format' => "Date format",
            'formatLong' => "13 Oct 2026",
            'clock' => "Clock",
            'twelve' => "12-hour · 6:30 pm",
            'twentyFour' => "24-hour · 18:30",
            'numbers' => "Numbers",
            'preview' => "Preview",
            'previewValue' => "Dinner with Phoebe, 04/05/2026 at 19:00",
        ],

        'timezone' => [
            'title' => "Your day, in your time zone.",
            'lead' => "Choose your time zone by searching for a city, using the map or taking the setting from your device.",
            'body' => "Monica displays dates and times accordingly. Existing reminders keep their own time zones, so changing your preferences does not quietly move a reminder you already set.",
            'label' => "Choosing a time zone by searching for a city: Lisbon is highlighted. Below, a reminder to call Mum on Sundays at 18:00 keeps the New York time zone.",
            'tabs' => ["Search a city", "Map", "From this device"],
            // The first letters of the city typed so far. Both cities below
            // should start with them in this language.
            'query' => "Lis",
            'lisbon' => "Lisbon, Portugal",
            'lismore' => "Lismore, Australia",
            'reminder' => "Call Mum",
            'reminderWhen' => "Sundays at 18:00 · keeps America/New_York",
        ],
    ],

    /**
     * The AI memory page, "One memory for your AI assistants" (route key
     * `aiMemory`). The pictures on it are drawings of the product and of two
     * assistants talking to it, so each carries a `label` that a screen
     * reader reads instead of the drawing itself.
     *
     * The example runs through the page: your copy of The Shining, lent to
     * Chandler, due back on 5 December. Keep the name, the object and the
     * date in step between `how`, `see`, `structure` and `visibility`.
     */
    'aiMemory' => [
        // Words more than one drawing uses.
        // The examples are the demo vault's, as on the homepage: the
        // reader lent Chandler their copy of The Shining, which lives in
        // the freezer, as it does in his and Joey's flat. Chandler rather
        // than Joey because the vault has his photo.
        'borrower' => "Chandler Bing",
        'book' => "The Shining",
        'due' => "Due back 5 December",

        /**
         * Where the illustrations go until they are drawn: the reference, the
         * name and the brief the design gives each one, shown in a dashed
         * frame exactly as the design draws its placeholders.
         */
        'illustrations' => [
            'problem' => [
                'ref' => "I02 · Illustration · Optional",
                'title' => "Islands and a bridge",
                'brief' => "Two islands with separate notebooks, bridged to one central library where a panda organizes them. No suggestion of importing or syncing conversations.",
            ],
        ],

        'hero' => [
            'eyebrow' => "Open-source personal AI memory",
            'title' => "One memory for your AI assistants.",
            'lede' => "Your AI assistants may change. Your memories shouldn’t have to.",
            'body' => "Monica gives compatible AI assistants a shared, persistent personal memory: a place to save your relationships, knowledge, belongings and everyday life. One that you can open, organize and use yourself, even without AI.",
            'cta' => "Get started for free",
            'how' => "See how it works",
            'note' => "Open source. Self-hostable. MCP access included on free accounts.",
        ],

        'problem' => [
            'title' => "Your life doesn’t belong in a single chat.",
            'body' => [
                "You tell your AI assistant about your family, your preferences, your projects and the things you care about. Over time, that information becomes useful context for the conversations that follow.",
                "But you may use more than one assistant. You may switch providers, start a new conversation, or simply want to look something up without asking AI at all.",
                "That’s why Monica gives your personal information a home of its own. Instead of relying exclusively on the memory built into each assistant, you can save information in Monica and retrieve it through compatible assistants whenever you need it.",
            ],
            'closing' => "Less repeating yourself. More continuity across the tools you choose to use.",
        ],

        'how' => [
            'title' => "Tell one assistant. Ask another.",
            'lead' => "With Monica, personal AI memory can persist across conversations and across compatible AI platforms. Save a piece of information today, and ask a different connected assistant to look it up later.",
            'connected' => "Monica connected",
            'steps' => [
                [
                    'title' => "Save something with Claude",
                    'prompt' => "I lent my copy of The Shining to Chandler today. He’s bringing it back on December 5. Save that in Monica.",
                    'body' => "Your assistant records the loan, the borrower and the expected return date in your Monica account.",
                    'label' => "A conversation with Claude, with Monica connected. You ask Claude to save that you lent your copy of The Shining to Chandler, due back on 5 December. Claude uses Monica’s create-possession-loan tool and confirms the loan is saved.",
                    'reply' => "Saved. Monica now shows The Shining on loan to Chandler until 5 December.",
                ],
                [
                    'title' => "See it in Monica",
                    'prompt' => null,
                    'body' => "The loan is a real record in Monica, linked to the book and the person who borrowed it. You can open it directly and review or update it yourself.",
                    'label' => "The page of your copy of The Shining in Monica, stored in the freezer. Its loans section shows it lent to Chandler Bing, due back on 5 December.",
                    'reply' => null,
                ],
                [
                    'title' => "Retrieve it with ChatGPT",
                    'prompt' => "Check Monica. Who has my copy of The Shining?",
                    'body' => "Your connected assistant can look up the recorded loan and tell you who has the book and when it is expected back.",
                    'label' => "A new conversation with ChatGPT, with Monica connected. You ask who has your copy of The Shining. ChatGPT uses Monica’s list-possession-loans tool and answers that Chandler has it, due back on 5 December.",
                    'reply' => "Chandler has your copy of The Shining. It’s due back on 5 December.",
                ],
            ],
            'garage' => "Stored in the freezer",
            'loans' => "Loans",
            'onLoan' => "On loan",
            'closing' => "The conversation changed. The memory stayed.",
            'note' => "This example uses two assistants connected to the same Monica account. Assistant compatibility and access may depend on their configuration and subscription. Saving and retrieving information requires the assistant to use Monica’s tools.",
        ],

        'remember' => [
            'title' => "A personal AI memory for everyday life.",
            'lead' => "Your life is more than a collection of conversations. Monica gives your assistants places to store different kinds of personal information, from the people you know to the things you own.",
            'try' => "Try asking",
            // The glyph, the page each item links to and the colour of its
            // vignette are in the template, in this order. `chips` are the two
            // labels drawn in the vignette: what Monica would record.
            'items' => [
                [
                    'title' => "People and relationships",
                    'body' => "Keep track of the people in your life, how they are related to each other and the moments you share. Record new connections and family relationships, and retrieve information before your next conversation.",
                    'ask' => "Ross and Rachel just had a baby girl named Emma. Record that she’s their daughter in Monica.",
                    'chips' => ["Emma", "Ross and Rachel’s daughter"],
                ],
                [
                    'title' => "Personal knowledge",
                    'body' => "Create a personal knowledge base with folders, notes and lists. Save useful instructions, recommendations, ideas and reference information so you can find them again.",
                    'ask' => "Save Phoebe’s grandmother’s chocolate chip cookie recipe in my Recipes notes.",
                    'chips' => ["Recipes", "Grandma’s cookies"],
                ],
                [
                    'title' => "Your belongings",
                    'body' => "Keep a record of what you own, what it cost, where it is, when it was serviced and who borrowed it.",
                    'ask' => "Record our new recliner in Monica. We paid $1,200 for it and it’s in the living room, facing the TV.",
                    'chips' => ["Recliner", '$1,200'],
                ],
                [
                    'title' => "Life events",
                    'body' => "Build a timeline of the experiences, milestones and moments that matter, including the people you shared them with.",
                    'ask' => "Log our trip to London for Ross’s wedding, with Chandler and Joey.",
                    'chips' => ["London", "Ross’s wedding"],
                ],
                [
                    'title' => "Your preferences",
                    'body' => "Keep a note of your tastes, habits and preferences that your assistants can look up when helping you make decisions.",
                    'ask' => "Save in my preferences note that I’m vegetarian and always sit on the orange couch at Central Perk.",
                    'chips' => ["Orange couch", "Vegetarian"],
                ],
                [
                    'title' => "Things to remember",
                    'body' => "Create reminders for important commitments and recurring occasions. Monica can remind you through its own reminder system, independently of your assistant.",
                    'ask' => "Create a reminder in Monica to feed the chick and the duck every morning.",
                    'chips' => ["Chick and duck", "Every morning"],
                ],
            ],
        ],

        'see' => [
            'title' => "A memory you can actually see.",
            'body' => [
                "Monica is a personal AI memory app you can use directly. The information your assistants save doesn’t disappear into a conversation. It becomes part of your personal records in Monica.",
                "Open a contact. Review a life event. Update a note. Find something you own. Correct information that is no longer accurate.",
                "You don’t need to talk to an AI assistant every time you want to consult your own information. Monica works as a standalone application, with or without a connected assistant.",
            ],
            'closing' => "Your assistants can use Monica. But Monica is built for you.",
            // The drawing: the Maintenance section of the recliner's page, as
            // the application draws it (possessions/maintenance.blade.php).
            'label' => "The maintenance section of a recliner’s page in Monica. The recliner is furniture, kept in the living room. Two jobs are recorded. A cleaning, Leather cleaned, cost $80: done by Central Perk Upholstery on 12 September 2026, condition used to like new, next due 12 March 2027. A repair, Footrest repaired, cost $45: done by Joey Tribbiani on 2 May 2026, condition damaged to used, no next date scheduled.",
            'type' => "Furniture",
            'keptIn' => "kept in",
            'place' => "Living room",
            'item' => "Recliner",
            'title' => "Maintenance",
            'lead' => "The work done on this copy over time, with the condition before and after each job.",
            'costLabel' => "cost",
            'parts' => ["Performed by", "Performed", "Condition", "Next due"],
            'records' => [
                ['type' => "Cleaning", 'title' => "Leather cleaned", 'cost' => '$80', 'parts' => [["Central Perk Upholstery", true], ["12 September 2026", true], ["Used → Like new", true], ["12 March 2027", true]]],
                ['type' => "Repair", 'title' => "Footrest repaired", 'cost' => '$45', 'parts' => [["Joey Tribbiani", true], ["2 May 2026", true], ["Damaged → Used", true], ["Not scheduled", false]]],
            ],
        ],

        'structure' => [
            'title' => "More than a list of memories.",
            'lead' => "Your life has structure. Your memory should too.",
            'body' => [
                "Monica stores information in meaningful records. People can have family relationships. Life events can involve several people. Belongings can have locations, maintenance records and loans. Notes and lists can organize useful information by topic.",
                "When a compatible assistant looks something up, it can retrieve these records and follow supported relationships to understand more of the context. When something changes, it can update supported records rather than simply adding another version of the same fact.",
                "And when you want to organize information in your own way, Monica offers customizable templates and record types.",
            ],
            'label' => "Diagram: Chandler Bing is linked to your copy of The Shining through a loan, and to Thanksgiving dinner through participation, with Monica, Rachel and Ross",
            'belonging' => "Belonging",
            'garage' => "Stored in the freezer",
            'loan' => "Loan",
            'dueShort' => "due 5 December",
            'person' => "Person",
            'tookPart' => "Took part",
            'withYou' => "with you and three others",
            'event' => "Life event · 27 November 2025",
            'dinner' => "Thanksgiving dinner",
            'caption' => "How records connect in Monica. A diagram, not an application screen.",
            'closing' => "A personal database for real life, not just a collection of chat summaries.",
        ],

        'retrieval' => [
            'title' => "Useful today. Still useful months from now.",
            'lead' => "Persistent AI memory becomes valuable when you need information again. Ask your connected assistant to check Monica, whether you’re preparing for a meeting, looking after your home or making plans.",
            'badge' => "Example",
            'ask' => "Ask",
            'items' => [
                [
                    'title' => "Before a meeting",
                    'ask' => "Check Monica. When did I last see Janice, and what did we talk about?",
                    'body' => "Retrieve previous life events and available contact information to prepare for your next conversation.",
                ],
                [
                    'title' => "Before a service appointment",
                    'ask' => "Look up the Porsche’s maintenance history in Monica. When was its last service?",
                    'body' => "Find recorded maintenance dates, costs and next due dates without digging through old conversations.",
                ],
                [
                    'title' => "Before planning a trip",
                    'ask' => "Check my travel preferences note in Monica before booking my flight to Paris.",
                    'body' => "Bring your saved preferences into a new conversation, even if you’re using a different compatible assistant.",
                ],
            ],
            'note' => "Examples of requests you can make once the relevant information has been saved in Monica.",
        ],

        'visibility' => [
            'title' => "See what your AI assistants actually do.",
            'body' => [
                "Connecting an assistant to your personal information is a meaningful decision. You should be able to review what it does with that access.",
                "Monica records calls made by connected assistants. You can review which assistant made a request, when it happened, the tool it used and the recorded request and response, with sensitive values masked. The assistant call history is available for 90 days.",
                "You can disconnect individual assistants or revoke their API keys without deleting your saved information or disconnecting your other assistants.",
            ],
            'warningTitle' => "Know what you’re granting access to.",
            'warning' => "A connected assistant generally has access across your account, rather than only to a selected vault or a read-only view. Fields marked sensitive are withheld from assistants connected through OAuth sign-in. Only connect assistants you trust.",
            'label' => "Monica’s assistant call history. Three calls are listed: ChatGPT used list-possession-loans today at 09:14, Claude used create-possession-loan yesterday at 18:02, and Claude used search-records yesterday at 17:58. The ChatGPT call is expanded, showing its request and response, with a sensitive value masked. Below, the connected assistants, Claude and ChatGPT, each with a Disconnect button.",
            'history' => "Assistant call history",
            'kept' => "Last 90 days",
            'calls' => [
                ['ChatGPT', 'list-possession-loans', "Today at 09:14"],
                ['Claude', 'create-possession-loan', "Yesterday at 18:02"],
                ['Claude', 'search-records', "Yesterday at 17:58"],
            ],
            'request' => "Request",
            'response' => "Response",
            'assistants' => "Connected assistants",
            'used' => ["Last used yesterday", "Last used today"],
            'disconnect' => "Disconnect",
        ],

        'start' => [
            'title' => "Connect your AI assistant in three steps.",
            'lead' => "You don’t need to build your own memory infrastructure. Monica provides a ready-to-use personal information app and a remote AI memory MCP server.",
            'step' => "Step :number",
            'steps' => [
                [
                    'title' => "Create your Monica account",
                    'body' => "Start with a free hosted account, or run Monica on your own infrastructure if you prefer to self-host.",
                ],
                [
                    'title' => "Connect your assistant",
                    'body' => "Monica uses the Model Context Protocol (MCP), an open standard that allows compatible assistants to interact with external applications. Follow the setup guide for your client. Supported connection methods include OAuth sign-in and API keys.",
                ],
                [
                    'title' => "Save your first memory",
                    'body' => "Ask your assistant to save something in Monica. Then open Monica to see the record, or ask your assistant to retrieve it in another conversation.",
                ],
            ],
            'starter' => "Starter prompt",
            'starterPrompt' => "Add Phoebe to Monica and record that she played Smelly Cat at Central Perk tonight.",
            'clientsTitle' => "Looking for AI memory for ChatGPT and Claude?",
            'clients' => [
                "Monica provides setup guides for ChatGPT, Claude Desktop, Claude Code, Cursor, Codex and VS Code. You can connect multiple compatible remote MCP clients to the same account and access the same saved information from each of them.",
                "Client support, available operations and setup requirements depend on the assistant and its plan. Monica uses remote MCP over Streamable HTTP, so clients must support that transport and a compatible authentication method.",
            ],
            'guides' => "Read the MCP setup guides",
            'account' => "Create a free account",
            'clientsLabel' => "Clients with a setup guide",
        ],

        'open' => [
            'title' => "Open-source AI memory. On your terms.",
            'lead' => "Your choice of AI assistant shouldn’t determine where your personal information lives.",
            'body' => [
                "Monica is open source under the AGPL-3.0 license. You can use the hosted service or set up your own instance with Docker. The MCP server is available on self-hosted instances too, so you can build a self-hosted AI memory on infrastructure you manage.",
                "Monica doesn’t run its own AI model. Its job is to store and organize your information and make it accessible to the compatible assistants you connect.",
                "If you change assistants or providers, the information you’ve saved in Monica stays there. Connect another compatible assistant when you need it. And if you stop using AI altogether, you can still use Monica directly.",
            ],
            'closing' => "The assistants may change. Your life doesn’t.",
            'github' => "Explore Monica on GitHub",
            'selfHosting' => "Learn about self-hosting",
        ],

        'compare' => [
            'title' => "How Monica fits into the world of AI memory.",
            'lead' => "Different approaches to memory solve different problems. Monica is designed to give your personal information a home that exists outside any individual conversation or assistant.",
            'items' => [
                [
                    'title' => "Built-in assistant memory",
                    'body' => "Built-in memory can help an assistant personalize its responses. Its behavior depends on the provider, the settings and the information available to that assistant. Monica offers a separate place to keep personal records that compatible assistants can access on request.",
                ],
                [
                    'title' => "Developer-oriented memory infrastructure",
                    'body' => "AI memory infrastructure often focuses on helping developers build applications and agent workflows. Monica is a finished personal information management app with a human-facing interface and a native MCP server. It does not require you to build your own application to get started.",
                ],
                [
                    'title' => "Monica’s personal AI memory",
                    'body' => "Monica combines structured personal records, an interface you can use yourself, multiple assistant connections and a history of assistant calls. It is designed for people who want to keep useful personal information independently of any one AI provider.",
                ],
            ],
            'goodToKnow' => "Good to know",
            'notice' => "Monica complements an assistant’s existing memory. It does not automatically import, replace or synchronize that memory, and it does not perform automatic memory extraction or semantic retrieval itself.",
        ],

        'faq' => [
            'title' => "Frequently asked questions about AI memory.",
            'items' => [
                ['q' => "What is AI memory?", 'a' => "AI memory is a way for an assistant to use information beyond the current conversation. With Monica, that information is stored in a separate personal database. A connected assistant can save supported information there and retrieve it through Monica’s tools later."],
                ['q' => "Can I share AI memory across platforms?", 'a' => "Yes. Multiple compatible assistants can connect to the same Monica account. Information saved by one assistant can then be retrieved by another, provided it has access and uses Monica’s tools. This is independent of each assistant’s built-in memory."],
                ['q' => "Can I use Monica as AI memory for ChatGPT or Claude?", 'a' => "Monica provides setup guides for ChatGPT and Claude, as well as other remote MCP clients. The available connection options and supported operations depend on your assistant’s capabilities, configuration and subscription. See the MCP documentation for setup instructions."],
                ['q' => "Does Monica automatically remember everything I tell my assistant?", 'a' => "No. Monica does not read or monitor your conversations. Information is saved when your assistant calls a Monica tool to save it. You can explicitly ask your assistant to save something in Monica or check Monica when answering a question. Whether it does so automatically depends on the assistant."],
                ['q' => "What information can an assistant save in Monica?", 'a' => "Assistants can create supported records such as people by name, family relationships, life events, reminders, Knowledge notes and lists, belongings, loans and locations. Some operations are currently limited through MCP, including writing contact details such as phone numbers, birthdays and contact notes. Those details can be managed directly in Monica."],
                ['q' => "How does Monica search my personal memory?", 'a' => "Assistants can use keyword search for supported records, find notes and lists, and browse or filter other information. Monica does not provide semantic or vector search. The assistant determines which tools and search terms to use."],
                ['q' => "What is an AI memory MCP server?", 'a' => "An MCP server exposes tools that compatible AI assistants can call. Monica’s remote MCP server lets assistants read and write supported personal records, so Monica can act as a persistent personal memory outside the assistant itself."],
                ['q' => "Can I use Monica without AI?", 'a' => "Yes. Monica is a standalone personal information management application. You can create, view, edit and organize records directly without connecting an assistant."],
                ['q' => "Can I self-host my AI memory?", 'a' => "Yes. Monica is open source under AGPL-3.0 and can be deployed on your own infrastructure using Docker. Its MCP server is also available on self-hosted instances. You are responsible for securing and maintaining your own deployment."],
                ['q' => "Does Monica use my personal information to train AI models?", 'a' => "Monica does not operate or train AI models. When a connected assistant retrieves information, that information is sent to the assistant. Its provider’s privacy, retention and training policies then apply."],
                ['q' => "Can I control which information an assistant accesses?", 'a' => "You can revoke each assistant connection independently. Fields marked sensitive are hidden from assistants connected through OAuth sign-in. Connections otherwise generally have account-wide access; per-vault and read-only access are not currently available."],
                ['q' => "Can I export my personal memory?", 'a' => "Monica supports account and vault JSON exports and individual contact Markdown exports. Knowledge and possession records are not currently included in the account or vault JSON export."],
                ['q' => "Is Monica’s AI memory free?", 'a' => "MCP access is included on free hosted accounts, subject to standard free-plan limits. Self-hosted instances have no Monica-imposed plan limits. An AI assistant provider may have its own subscription requirements or usage limits."],
                ['q' => "What happens if I switch AI assistants?", 'a' => "The information you’ve saved in Monica stays in your account. You can disconnect the previous assistant and connect another compatible one, without moving your Monica records into a different memory system."],
            ],
        ],

        'closing' => [
            'title' => "Give your memories a home of their own.",
            'body' => "One place for the people, knowledge and everyday details that matter to you. Accessible to you and the compatible AI assistants you choose.",
            'lead' => "Start building your personal AI memory with Monica.",
            'cta' => "Get started for free",
            'selfHosting' => "Explore self-hosting",
            'note' => "Open source. Independent of any single AI assistant. Built for humans.",
        ],
    ],

    /**
     * The personal data management page, "Your life. Beautifully organized."
     * (route key `personalData`). English only, like the AI memory page.
     *
     * Its examples come from the demo vault, as the homepage's do, with the
     * same dry asides: Chandler, Joey's recliner Rosita, Monica's hall
     * closet, the Moist Maker. The drawings of the product each carry a
     * `label` that a screen reader reads instead of the drawing itself.
     */
    'personalData' => [
        'hero' => [
            'eyebrow' => "Personal information management, made human",
            'title' => "Your life. Beautifully organized.",
            'lede' => "The people you care about. The things you own. The moments worth remembering. The useful details you can never quite find when you need them.",
            'body' => "Monica brings your personal information together in one place, so your life doesn’t have to live across scattered notes, spreadsheets and your memory.",
            'cta' => "Get started for free",
            'organize' => "See what you can organize",
            'note' => "Open source · Self-hostable · Built for everyday life",
        ],

        'problem' => [
            'eyebrow' => "Sound familiar?",
            'title' => "The little details are everywhere.",
            'body' => "You know you wrote down that recommendation. Somewhere. The model number of your washing machine might be in an old email. The name of the guy who always brings your coffee is buried in a conversation (it’s Gunther). And the date of that important moment? You’re pretty sure you remember it.",
            'lead' => "Your life is full of information worth keeping, but it rarely comes with a good filing system.",
            'items' => [
                ['title' => "In too many places", 'body' => "Notes, messages, spreadsheets and half-forgotten documents all hold different pieces of your life."],
                ['title' => "Hard to find later", 'body' => "Saving something is easy. Remembering where you saved it six months later is the difficult part."],
                ['title' => "Missing the bigger picture", 'body' => "A name, a place and an event might be connected in real life, even when they’re stored separately."],
            ],
            'closing' => "You don’t need another complicated system.",
            'closingMuted' => "You need one personal place that makes sense.",
        ],

        'organize' => [
            'eyebrow' => "One place for real life",
            'title' => "Everything important, in its place.",
            'lead' => "Monica is personal information management software built around the things people actually want to remember. Not just documents. Not just tasks. Your people, your knowledge, your possessions and the moments that connect them.",
            'example' => "Example",
            'crm' => "Explore Monica’s personal CRM",
            // The glyph, the colour and the drawing of each item are in the
            // template, in this order.
            'items' => [
                [
                    'title' => "People and relationships",
                    'body' => "Keep the people in your life close, even when life gets busy. Save contact details, understand family and other relationships, and revisit the moments you’ve shared.",
                    'example' => "Remember who introduced you, how you met, and that Ross and Rachel were on a break.",
                ],
                [
                    'title' => "Notes and knowledge",
                    'body' => "Give useful information a home. Create folders, write notes in Markdown, and keep lists for recommendations, ideas, reference material and the things you want to return to.",
                    'example' => "Keep a list of books to read, and the one recipe for Thanksgiving leftovers that matters.",
                ],
                [
                    'title' => "Belongings and purchases",
                    'body' => "Keep track of what you own, where it lives, what it cost and what happened to it over time. Record purchases, maintenance, insurance details and things you’ve lent to others.",
                    'example' => "Find what you paid for the recliner, or remember who borrowed your Holiday Armadillo costume.",
                ],
                [
                    'title' => "Moments and milestones",
                    'body' => "Remember more than dates. Keep a personal history of visits, trips, conversations, achievements and important changes, with the people involved.",
                    'example' => "Look back at the trip to London, or at every Thanksgiving since the one with the turkey on Monica’s head.",
                ],
                [
                    'title' => "Places and spaces",
                    'body' => "Organize the places where your belongings live, from a home to a room, a cupboard or a shelf. When something moves, update its location.",
                    'example' => "Know which shelf holds the Christmas lights, and what is really in the hall closet.",
                ],
                [
                    'title' => "Dates and reminders",
                    'body' => "Some things are worth remembering at the right time. Set one-time or recurring reminders connected to people, and keep track of whether you followed through.",
                    'example' => "Remember Rachel’s birthday every 5 May, or to call your mom back every Sunday.",
                ],
            ],
            // What the six small drawings show.
            'screens' => [
                'contact' => [
                    'label' => "Chandler Bing’s page in Monica. He lives across the hall in apartment 19, you met when he moved in, his roommate is Joey Tribbiani and his partner is Monica Geller. His last life event is Thanksgiving dinner on 27 November.",
                    'name' => "Chandler Bing",
                    'meta' => "Apartment 19, across the hall",
                    'rows' => [
                        ['who' => "Joey Tribbiani", 'what' => "Roommate"],
                        ['who' => "Monica Geller", 'what' => "Partner"],
                    ],
                    'last' => "Last seen at Thanksgiving dinner",
                ],
                'knowledge' => [
                    'label' => "A Knowledge folder in Monica called Apartment 20, holding a note named The Moist Maker and a list named Books to read.",
                    'folder' => "Apartment 20",
                    'entries' => [
                        ['kind' => 'note', 'name' => "The Moist Maker", 'meta' => "Note · edited yesterday"],
                        ['kind' => 'list', 'name' => "Books to read", 'meta' => "List · 2 items"],
                        ['kind' => 'note', 'name' => "Thanksgiving seating plan", 'meta' => "Note · edited in 1997"],
                    ],
                ],
                'possession' => [
                    'label' => "A recliner named Rosita in Monica, in the living room facing the TV, bought for $1,200. It has never been lent.",
                    'name' => "Rosita",
                    'kind' => "Recliner",
                    'facts' => [['Location', "Living room"], ['Price', '$1,200']],
                    'status' => "Never lent",
                ],
                'event' => [
                    'label' => "A life event in Monica: Thanksgiving dinner on 27 November, with Monica, Rachel, Ross and Chandler. Its note says the turkey arrived late.",
                    'name' => "Thanksgiving dinner",
                    'date' => "27 November",
                    'note' => "The turkey arrived late. So did Ross.",
                ],
                'places' => [
                    'label' => "Nested locations in Monica: apartment 20, then the hall closet, which holds the Holiday Armadillo costume and the Christmas lights.",
                    'path' => ["Apartment 20", "Hall closet"],
                    'items' => ["Holiday Armadillo costume", "Christmas lights", "Do not ask"],
                ],
                'reminder' => [
                    'label' => "A reminder in Monica for Rachel Green’s birthday, every year on 5 May, by email, next in 23 days.",
                    'who' => "Rachel Green",
                    'what' => "Birthday",
                    'when' => "Every year on 5 May",
                    'next' => "In 23 days",
                    'channel' => "By email",
                ],
            ],
        ],

        'questions' => [
            'eyebrow' => "Built for the questions you actually ask",
            'title' => "The little things you’ll be glad you kept.",
            'lead' => "A good personal organization app isn’t about collecting information for its own sake. It’s about being able to find the answer when everyday life asks for it.",
            'items' => [
                ['q' => "Who has my Holiday Armadillo costume?", 'a' => "Keep your belongings and loans connected to the people who borrowed them, including the expected return date."],
                ['q' => "When did I last catch up with Gunther?", 'a' => "Look back at shared moments and get a clearer picture of how you’ve stayed in touch. Even with the people who mostly bring you coffee."],
                ['q' => "What did we pay for the foosball table?", 'a' => "Keep purchases, identifying details and maintenance history together with the item itself."],
                ['q' => "Where did I put those London recommendations?", 'a' => "Save ideas and reference notes in organized Knowledge folders and lists, ready when you need them."],
            ],
            'closing' => "Not every detail needs to live in your head. Some things just need a reliable place to stay.",
        ],

        'structure' => [
            'eyebrow' => "A real app, not just a folder of notes",
            'title' => "Give your information some structure.",
            'body' => [
                "A plain note is useful. But a person isn’t just a note. A possession isn’t just a line in a spreadsheet. And a meaningful event often involves more than one person.",
                "Monica gives different kinds of personal information their own place. Relationships connect people. Life events have dates and participants. Belongings can carry purchases, insurance records, maintenance history and locations.",
            ],
            'closing' => "That structure is what makes Monica a personal database, not merely another place to write things down.",
            'caption' => "A place for the details, the history and the context behind the things in your life.",
            'benefits' => [
                ['title' => "Connected information", 'body' => "Keep the relationships between people, experiences, belongings and places where they naturally belong."],
                ['title' => "Useful history", 'body' => "See what changed over time, from time spent with a friend to maintenance performed on an item."],
                ['title' => "Details that make sense", 'body' => "Use the fields and record types that fit the information you’re keeping."],
            ],
            // The large drawing: the Timeline section of Rosita's page, as
            // the application draws it (possessions/timeline.blade.php).
            'screen' => [
                'label' => "The timeline of a recliner named Rosita in Monica, a piece of furniture kept in the living room and tagged Do not lend. Beside it, the sections of its page: overview, timeline, transactions, insurance, valuations, provenance, maintenance, loans, locations and documents. The timeline gathers four entries. In 2001, the footrest was repaired by Joey. In 1998, Rosita was kept in the living room of apartment 19, where it still is, insured against accidental damage, and purchased together with the other recliner.",
                'type' => "Furniture",
                'keptIn' => "kept in",
                'place' => "Living room",
                'name' => "Rosita",
                'tag' => "Do not lend",
                'sections' => [
                    'overview' => "Overview",
                    'timeline' => "Timeline",
                    'transactions' => "Transactions",
                    'insurance' => "Insurance",
                    'valuations' => "Valuations",
                    'provenance' => "Provenance",
                    'maintenance' => "Maintenance",
                    'loans' => "Loans",
                    'locations' => "Locations",
                    'documents' => "Documents",
                ],
                'title' => "Timeline",
                'lead' => "Everything that happened to this possession, gathered from its other sections and kept in order.",
                'all' => "All",
                'groups' => [
                    [
                        'year' => '2001',
                        'count' => "1 entry",
                        'entries' => [
                            ['section' => 'maintenance', 'noun' => "Maintenance", 'date' => "2 May 2001", 'title' => "Footrest repaired", 'detail' => "Joey Tribbiani · The lever stuck halfway up"],
                        ],
                    ],
                    [
                        'year' => '1998',
                        'count' => "3 entries",
                        'entries' => [
                            ['section' => 'locations', 'noun' => "Location", 'date' => "14 March 1998", 'badge' => "Here now", 'title' => "Kept in Apartment 19 › Living room", 'detail' => "Facing the TV"],
                            ['section' => 'insurance', 'noun' => "Insurance", 'date' => "14 March 1998", 'title' => "Covered by Greenwich Mutual", 'detail' => "Accidental damage"],
                            ['section' => 'transactions', 'noun' => "Transaction", 'date' => "14 March 1998", 'badge' => "Acquisition", 'title' => "Purchase", 'detail' => "Bought together with the other recliner"],
                        ],
                    ],
                ],
            ],
        ],

        'yours' => [
            'eyebrow' => "Your life isn’t a template",
            'title' => "Organize your information your way.",
            'body' => "Some people want to keep a record of their family and friends. Others care more about their home, their collections or the knowledge they’ve accumulated over the years.",
            'closing' => "Monica gives you room for all of it.",
            'items' => [
                ['title' => "Separate the different parts of your life", 'body' => "Use vaults to organize distinct areas, such as personal life or work, within your account."],
                ['title' => "Keep the fields that matter", 'body' => "Choose templates and customize fields to match the people and other records you’re managing."],
                ['title' => "Create your own kinds of records", 'body' => "Your information doesn’t always fit a predefined category. Monica supports custom record types, so you can shape a personal information manager around what matters to you."],
            ],
            // The drawing: Settings, Contacts and more, as the application
            // draws it (settings/account/entity-types/index.blade.php).
            'screen' => [
                'label' => "The Contacts and more settings in Monica. Besides contacts, which are built in and hold 84 profiles, the account has created three kinds of profile of its own: apartments with 2 profiles, pets with 2 profiles and holiday costumes with 3 profiles. Each can be edited, and the rows can be dragged to change their order in the vault navigation.",
                'title' => "Contacts and more",
                'description' => "You already have profiles for people. Create other kinds of profiles for the pets, companies, or things you want to remember. Each has its own information, organized into sections, just like a contact.",
                'create' => "Create a profile type",
                'createNote' => "Start with a kind, such as “Pets.” You’ll add individual pets, such as “Garfield,” afterward.",
                'list' => "Your profile types",
                'listNote' => "Drag a row to change the order in the vault navigation.",
                'contacts' => "Contacts",
                'builtIn' => "Built in",
                'contactsCount' => "84 profiles",
                'locked' => "Can’t be deleted",
                'edit' => "Edit",
                'types' => [
                    ['name' => "Apartments", 'count' => "2 profiles"],
                    ['name' => "Pets", 'count' => "2 profiles"],
                    ['name' => "Holiday costumes", 'count' => "3 profiles"],
                ],
            ],
        ],

        'knowledge' => [
            'eyebrow' => "A home for what you know",
            'title' => "Keep knowledge worth coming back to.",
            'lead' => "A list of favorite books. Directions for taking care of the house. A collection of places to visit. A few notes you wish you’d saved years ago.",
            'body' => [
                "Personal knowledge management doesn’t have to mean building an elaborate second brain. Sometimes it simply means writing something down in a place where you know you’ll find it again.",
                "With Monica, you can organize notes and lists into folders, search their contents and keep your reference information alongside the rest of your personal life.",
            ],
            'cta' => "Get started for free",
            'caption' => "Your notes and lists, organized so they’re useful when you need them.",
            'screen' => [
                'label' => "Monica’s Knowledge area. The sidebar lists four folders: Apartment 20, Recipes, Travel ideas and Books. The Recipes folder is open on a note called The Moist Maker, the recipe for Ross’s Thanksgiving leftover sandwich, and a list called Books to read, with Little Women checked and The Shining not yet.",
                'title' => "Knowledge",
                'folders' => ["Apartment 20", "Recipes", "Travel ideas", "Books"],
                'open' => 1,
                'note' => "The Moist Maker",
                'noteMeta' => "Note · Markdown",
                'noteBody' => [
                    "Ross’s Thanksgiving leftover sandwich.",
                    "Turkey, cranberry sauce, and an extra slice of gravy-soaked bread in the middle.",
                    "Do not leave it in the office fridge.",
                ],
                'list' => "Books to read",
                'listItems' => [
                    ['done' => true, 'name' => "Little Women"],
                    ['done' => false, 'name' => "The Shining (keep it in the freezer)"],
                ],
            ],
        ],

        'ownership' => [
            'eyebrow' => "Your information, your choice",
            'title' => "Personal information deserves a personal home.",
            'lead' => "Your digital life is yours. The software you use to organize it should respect that.",
            'body' => [
                "Monica is an open-source personal information manager that you can use as a hosted application or self-host on your own infrastructure.",
                "There are no ads built into Monica, and the application works without an AI assistant. You can simply open it, review your information and keep it up to date yourself.",
            ],
            'github' => "Explore the open-source project",
            'items' => [
                ['title' => "Open source", 'body' => "Inspect the code, contribute to the project, or run an instance yourself."],
                ['title' => "Self-hostable", 'body' => "Prefer to manage your own infrastructure? Monica can run on your server."],
                ['title' => "Made for people", 'body' => "Use the app directly, without depending on a chatbot or automation to access your information."],
            ],
        ],

        'ai' => [
            'eyebrow' => "And when you want a little help",
            'title' => "Your information can work with AI, too.",
            'body' => [
                "Monica is useful on its own. But if you use AI assistants, you can also connect compatible assistants to your Monica account through the Model Context Protocol (MCP).",
                "Ask an assistant to save a note, record a life event or look up something you’ve already stored. The information remains in Monica, where you can see and manage it yourself.",
            ],
            'link' => "Discover personal AI memory",
        ],

        'faq' => [
            'title' => "A few things you might be wondering.",
            'items' => [
                ['q' => "What is personal information management software?", 'a' => "Personal information management software helps you store, organize and find information related to your everyday life. Monica brings together contacts, relationships, notes, lists, belongings, life events, locations and reminders in one application."],
                ['q' => "How is Monica different from a notes app?", 'a' => "A notes app is a good place to write things down. Monica also gives people, relationships, events and belongings their own structured records. You can still create ordinary notes and lists in Monica’s Knowledge area."],
                ['q' => "Can Monica help me organize my personal life?", 'a' => "Yes. You can use Monica as a personal organization app to keep track of people, important moments, useful knowledge, possessions, locations and reminders. You choose what to record and how to organize it."],
                ['q' => "Is Monica a personal database?", 'a' => "Yes. Monica stores different types of personal information as structured records rather than treating everything as a single text document. It also supports customizable templates and custom record types."],
                ['q' => "Can I use Monica for personal knowledge management?", 'a' => "Yes. Monica includes Knowledge folders, Markdown notes and lists. You can use them to organize reference information, recommendations, instructions and other things you want to remember."],
                ['q' => "Can I keep track of my belongings?", 'a' => "Yes. Monica can record possessions, purchase transactions, maintenance, insurance information, loans to other people and where items are stored."],
                ['q' => "Can I use Monica to keep track of friends and family?", 'a' => "Yes. Monica started as a personal CRM, and people and relationships remain central to the application. You can save contact information, relationships, reminders and life events."],
                ['q' => "Is Monica a family organizer or a shared household account?", 'a' => "Monica can store information about your household and the people in your life, but an account is currently designed for one person. It does not provide a shared multi-user family workspace."],
                ['q' => "Is Monica open source?", 'a' => "Yes. Monica is open source under the AGPL-3.0 license."],
                ['q' => "Can I self-host Monica?", 'a' => "Yes. You can run Monica on your own infrastructure instead of using the hosted service. Self-hosting requires you to manage your own server and its security, backups and configuration."],
                ['q' => "Do I need an AI assistant to use Monica?", 'a' => "No. Monica is a complete application you can use directly. AI connectivity is optional."],
                ['q' => "Can I connect ChatGPT or Claude to Monica?", 'a' => "Monica includes an MCP server and setup guides for compatible AI clients, including ChatGPT and Claude. Availability can depend on the client and its plan. See the AI memory page and the MCP documentation for details."],
                ['q' => "Is Monica free?", 'a' => "Monica offers a free hosted tier with limits, as well as paid options. You can also self-host the open-source software. See the pricing page for plan details."],
                ['q' => "Does Monica import all my contacts and documents automatically?", 'a' => "No. Monica does not currently offer a general-purpose import from Google Contacts, Apple Contacts, CSV files or arbitrary document libraries. You can enter information directly, and certain Monica-format imports are supported."],
            ],
        ],

        'closing' => [
            'eyebrow' => "Keep what matters close",
            'title' => "A place for everything you don’t want to forget.",
            'body' => "Your life is made of people, places, things, moments and countless little details. They deserve more than a handful of scattered notes.",
            'lead' => "Give them a home in Monica.",
            'cta' => "Get started for free",
            'crm' => "Explore Monica’s personal CRM",
            'note' => "Open source · Self-hostable · Made for humans",
        ],
    ],

    /**
     * The MCP server page, "Your personal data, connected to your AI agents"
     * (route key `mcpServer`). English only, like the AI memory page. The
     * technical sibling of that page: endpoints, tools, authentication.
     *
     * Its examples come from the demo vault, as the homepage's do: the
     * reader lent Ross their Holiday Armadillo costume, due back on 28
     * December. Keep the object, the person and the date in step between
     * `workflow` and `visibility`. Tool names are the product's own.
     */
    'mcpServer' => [
        'endpoint' => "https://my.monicahq.com/mcp",
        'selfHosted' => "https://YOUR-MONICA-HOST/mcp",
        'copy' => "Copy",
        'copied' => "Copied",
        'costume' => "Holiday Armadillo costume",
        'borrower' => "Ross Geller",
        'due' => "Due back 28 December",

        'hero' => [
            'eyebrow' => "Built-in Model Context Protocol support",
            'title' => "Your personal data, connected to your AI agents.",
            'lede' => "Monica comes with a built-in MCP server that lets compatible AI assistants work with your personal data, from contacts and relationships to knowledge, reminders, life events and belongings.",
            'body' => "A real personal database. A real application. And a direct connection for your agents through the Model Context Protocol.",
            'connect' => "Connect an AI assistant",
            'start' => "Get started for free",
            'tools' => "Explore MCP tools",
            'trust' => ["Open source", "Remote MCP", "OAuth and API keys", "Self-hostable"],
            'endpointLabel' => "Hosted MCP endpoint",
        ],

        'unlocks' => [
            'title' => "Give your AI assistants something useful to work with.",
            'body' => [
                "The Model Context Protocol (MCP) lets AI assistants call tools exposed by other applications.",
                "With Monica, those tools connect directly to your personal information. An assistant can look up a relationship, create a dated life event, maintain a knowledge note, track a possession or check upcoming reminders, while Monica keeps the records in a structured database you can access yourself.",
            ],
            'closing' => "No separate memory service to build. No custom bridge to maintain. The MCP server is part of Monica.",
            'flow' => [
                ['title' => "Your AI assistant", 'body' => "Sends an MCP tool request, when it decides to."],
                ['title' => "Monica MCP server", 'body' => "Authenticates and executes the supported operation."],
                ['title' => "Your Monica data", 'body' => "Stores and returns structured personal records."],
            ],
        ],

        'workflow' => [
            'title' => "From a conversation to something you can find again.",
            'steps' => [
                [
                    'title' => "Ask your assistant",
                    'prompt' => "I lent my Holiday Armadillo costume to Ross. He’ll bring it back on December 28. Save this in Monica.",
                    'body' => "Your assistant uses Monica’s MCP tools to record the loan, connect it to the person and track the expected return date.",
                    'caption' => "A natural-language request becomes a structured MCP action.",
                    'label' => "A conversation with Claude, with Monica connected. You ask Claude to save that you lent your Holiday Armadillo costume to Ross, due back on 28 December. Claude calls Monica’s create-possession-loan tool and confirms the loan is saved.",
                    'reply' => "Saved. Monica shows the costume on loan to Ross until 28 December.",
                ],
                [
                    'title' => "See it in Monica",
                    'prompt' => null,
                    'body' => "Open the costume in Monica and see its loan history alongside the rest of the information about that belonging.",
                    'caption' => "The same record is visible and editable in Monica.",
                    'label' => "The Holiday Armadillo costume’s page in Monica, stored in the hall closet. Its loans section shows it lent to Ross Geller, due back on 28 December, and an earlier loan to Ross, returned last year.",
                    'reply' => null,
                ],
                [
                    'title' => "Ask later",
                    'prompt' => "Check Monica. Who has my armadillo costume, and when should I get it back?",
                    'body' => "The assistant reads Monica’s records and returns the details you saved.",
                    'caption' => "Your assistant can retrieve the information in a later conversation.",
                    'label' => "A new conversation with ChatGPT, with Monica connected. You ask who has your armadillo costume. ChatGPT calls Monica’s list-possession-loans tool and answers that Ross has it, due back on 28 December, and that he has borrowed it before.",
                    'reply' => "Ross has it, due back on 28 December. It’s the second year running.",
                ],
            ],
            'closet' => "Stored in the hall closet",
            'loans' => "Loans",
            'onLoan' => "On loan",
            'returned' => "Returned last January",
            'connected' => "Monica connected",
            'closing' => "The assistant handles the conversation.",
            'closingMuted' => "Monica keeps the record.",
        ],

        'tools' => [
            'title' => "236 MCP tools. One personal database.",
            'lead' => "Monica exposes 236 registered MCP tools across personal information, relationships, knowledge, everyday events and things you own. Agents can perform supported operations through the same application rules as Monica’s JSON API.",
            // The glyph and the colour of each card are in the template.
            'items' => [
                [
                    'title' => "People and relationships",
                    'body' => "Find people, read their profiles, create contacts by name and manage connections between them.",
                    'prompt' => "Who is Ross related to? Keep it short, he’s been married three times.",
                    'names' => ['search-records', 'get-contact-markdown', 'create-contact-relationship'],
                ],
                [
                    'title' => "Life events and history",
                    'body' => "Record calls, meetings, trips, milestones and moments, then retrieve the details later.",
                    'prompt' => "Log my coffee with Phoebe at Central Perk, and that she played a new song about a cat.",
                    'names' => ['create-life-event', 'list-life-events', 'get-life-event'],
                ],
                [
                    'title' => "Knowledge and notes",
                    'body' => "Create and update Markdown notes, organize folders and maintain lists of information worth keeping.",
                    'prompt' => "Save the Moist Maker recipe in my Recipes notes.",
                    'names' => ['create-knowledge-note', 'search-knowledge', 'update-knowledge-note'],
                ],
                [
                    'title' => "Belongings and possessions",
                    'body' => "Keep track of purchases, maintenance, insurance records, locations and loans.",
                    'prompt' => "Record that the footrest on Rosita was repaired today. Don’t tell Joey who broke it.",
                    'names' => ['create-possession-maintenance-record', 'list-possessions'],
                ],
                [
                    'title' => "Reminders",
                    'body' => "Create recurring or one-time reminders, look up upcoming dates and record whether you remembered.",
                    'prompt' => "Remind me to feed the chick and the duck every morning.",
                    'names' => ['create-contact-reminder', 'list-vault-reminder-occurrences'],
                ],
                [
                    'title' => "Custom structures",
                    'body' => "Define and work with custom entity types, templates and structured fields that reflect how you organize your life.",
                    'prompt' => "Create a record type for my holiday costumes.",
                    'names' => ['create-entity', 'create-entity-type'],
                ],
            ],
            'stats' => [
                ['value' => "236", 'label' => "registered MCP tools"],
                ['value' => "Streamable HTTP", 'label' => "remote transport"],
                ['value' => "OAuth + API keys", 'label' => "connection methods"],
                ['value' => "One account", 'label' => "shared across multiple assistants"],
            ],
            'docs' => "Browse the complete MCP documentation",
        ],

        'connect' => [
            'title' => "Connect with OAuth or an API key.",
            'lead' => "Monica’s remote MCP server supports two authentication methods, so you can connect through an interactive authorization flow or configure a developer-oriented client with a dedicated key.",
            'endpoint' => "Endpoint",
            'firstPrompt' => "First prompt",
            'oauth' => [
                'eyebrow' => "Option A · OAuth",
                'title' => "Connect without copying a secret.",
                'body' => "For MCP clients that support the interactive OAuth flow, add the Monica MCP endpoint, sign in to your account and approve the connection.",
                'steps' => [
                    "Add the Monica remote MCP endpoint in your assistant’s connector settings.",
                    "Sign in to Monica when prompted.",
                    "Review the application name and redirect destination.",
                    "Approve access, then try a first read-only query.",
                ],
                'prompt' => "List my Monica vaults.",
                'caption' => "Authorize each connection through Monica.",
                'screen' => [
                    'label' => "Monica’s authorization screen. Claude asks to connect to your Monica account and will be redirected to claude.ai. Two buttons: Deny and Allow.",
                    'title' => "Claude wants to connect to your Monica account",
                    'body' => "It will be able to read and change the records in your account, through Monica’s MCP tools.",
                    'redirect' => "Redirects to",
                    'host' => "claude.ai",
                    'deny' => "Deny",
                    'allow' => "Allow",
                ],
            ],
            'key' => [
                'eyebrow' => "Option B · API key",
                'title' => "For developer tools and custom MCP clients.",
                'body' => "Create a dedicated API key for your assistant in Monica’s account settings. Configure that key as a bearer credential for the remote MCP endpoint, using the instructions for your chosen client.",
                'header' => "Authorization header concept",
                'headerNote' => "This is the HTTP header concept, not a universal copy-paste client configuration. The exact syntax depends on the client.",
                'prompt' => "Find Gunther in my Personal vault.",
                'caption' => "One key per assistant, each revocable on its own.",
                'screen' => [
                    'label' => "Monica’s API keys settings. Two keys are listed: My AI assistant, created today and last used a minute ago, and Cursor on the work laptop, created in October. Each has a Revoke button.",
                    'title' => "API keys",
                    'keys' => [
                        ['name' => "My AI assistant", 'meta' => "Created today · used a minute ago"],
                        ['name' => "Cursor on the work laptop", 'meta' => "Created 12 October · used yesterday"],
                    ],
                    'revoke' => "Revoke",
                    'create' => "Create a key",
                ],
            ],
            'selfHosted' => "Using your own server? Replace the hosted endpoint with",
            'guides' => "Read the step-by-step setup guides",
        ],

        'clients' => [
            'title' => "Bring the assistant you already use.",
            'body' => "Monica uses the Model Context Protocol, not a proprietary integration tied to one AI provider. It can be connected to compatible remote MCP clients, and the documentation includes setup instructions for:",
            'label' => "Clients with a setup guide",
            'note' => "Different clients support different ways to configure MCP servers, and access may depend on the client or subscription plan. Follow the guide for your setup.",
            'cta' => "See client setup instructions",
        ],

        'structured' => [
            'title' => "Give your agents more than a pile of text.",
            'body' => [
                "Monica stores information in records that reflect everyday life. People have relationships and histories. Life events have dates and participants. Possessions can have purchases, maintenance records, locations and loans. Knowledge lives in notes, folders and lists.",
                "This structure gives your assistant concrete information to look up and update, and gives you a familiar interface to review it yourself.",
                "An assistant can find a person, open their broader profile as Markdown, follow their relationships, read their life events and return a link to the corresponding Monica page.",
            ],
            'callout' => "Structured personal data, available to humans and AI assistants.",
            'caption' => "Structured records are not locked inside a chat.",
            'screen' => [
                'label' => "Ross Geller’s page in Monica. His relationships: Monica Geller, sister; Rachel Green, it’s complicated; Emma, daughter. His life events: became a paleontology professor in 2001, and his third wedding, in Las Vegas, in 1999. He has your Holiday Armadillo costume.",
                'name' => "Ross Geller",
                'meta' => "Paleontologist · friend",
                'relationships' => "Relationships",
                'rows' => [
                    ['who' => "Monica Geller", 'what' => "Sister"],
                    ['who' => "Rachel Green", 'what' => "It’s complicated"],
                    ['who' => "Emma Geller-Green", 'what' => "Daughter"],
                ],
                'events' => "Life events",
                'entries' => [
                    ['what' => "Became a professor of paleontology", 'when' => "2001"],
                    ['what' => "Got married in Las Vegas (third time)", 'when' => "1999"],
                ],
                'has' => "Has your Holiday Armadillo costume",
            ],
        ],

        'visibility' => [
            'title' => "Know what your agents accessed.",
            'lead' => "When you connect an assistant to personal information, visibility matters.",
            'body' => [
                "Monica provides a dedicated MCP history showing tool calls made by connected assistants. Review the assistant, the operation, the result and the request and response details available in the history.",
                "Each connected assistant can be disconnected independently. Revoking one connection does not erase the information already stored in Monica or disconnect your other assistants.",
            ],
            'points' => [
                "Review MCP call history for up to 90 days.",
                "See actions grouped and filterable by assistant, date, outcome and tool.",
                "Revoke individual OAuth connections or API keys.",
                "Mark selected template fields as sensitive; OAuth-connected assistants cannot read those field values.",
            ],
            'warning' => "Connected assistants have account-wide access. Monica does not currently offer read-only or per-vault MCP permissions. Review each connection before approving it.",
            'caption' => "See the calls your assistants make, and disconnect them individually.",
            'screen' => [
                'label' => "Monica’s MCP call history, filtered to the last 7 days. Four calls: ChatGPT used list-possession-loans today at 09:14, Claude used create-possession-loan yesterday at 18:02, Cursor used search-knowledge yesterday at 11:30, and Claude used get-contact-markdown on Monday, which failed. The first call is expanded, with a sensitive value masked.",
                'title' => "MCP history",
                'filters' => ["All assistants", "Last 7 days", "All outcomes"],
                'calls' => [
                    ['ChatGPT', 'openai', 'list-possession-loans', "Today at 09:14", true],
                    ['Claude', 'claude', 'create-possession-loan', "Yesterday at 18:02", true],
                    ['Cursor', 'cursor', 'search-knowledge', "Yesterday at 11:30", true],
                    ['Claude', 'claude', 'get-contact-markdown', "Monday at 22:47", false],
                ],
                'request' => "Request",
                'response' => "Response",
                'failed' => "Failed",
            ],
        ],

        'reference' => [
            'title' => "Built on an open protocol. Ready for your setup.",
            'lead' => "Monica exposes a remote MCP endpoint over HTTPS using Streamable HTTP. MCP tools use Monica’s existing application API behavior and account rules, so you work with the same personal records you see in the web application.",
            'head' => ["Capability", "Monica MCP server"],
            'rows' => [
                ["Protocol", "Model Context Protocol (MCP)"],
                ["Transport", "Remote Streamable HTTP over HTTPS"],
                ["Endpoint", "/mcp on your hosted or self-hosted Monica instance"],
                ["Authentication", "OAuth or bearer API key"],
                ["Tool catalogue", "236 registered tools"],
                ["MCP primitives", "Tools only; no published MCP resources or prompts"],
                ["Data", "People, relationships, life events, reminders, notes, lists, possessions, places and more"],
                ["Hosted request limit", "60 MCP calls per minute per connection"],
                ["Self-hosted", "Available; no application MCP rate limit"],
                ["Documentation", "/docs/mcp and /docs/mcp.md"],
            ],
            'hosted' => "Remote MCP endpoint",
            'pattern' => "Self-hosted endpoint pattern",
            'note' => "Monica is not an MCP framework or an autonomous memory extraction service. Your assistant decides when to invoke a tool and what information to send.",
            'docs' => "Open MCP documentation",
            'github' => "Explore the open-source code",
        ],

        'selfHosting' => [
            'title' => "Your server. Your personal data. Your choice.",
            'body' => [
                "Monica is open source under the AGPL-3.0 license and can be self-hosted. Run the personal database and its built-in MCP server on infrastructure you control, or use Monica’s hosted service and connect to its remote endpoint.",
                "The same core MCP integration is available to free hosted accounts and self-hosted installations. If you self-host, you manage your server’s deployment, security, backups and availability.",
            ],
            'cta' => "Explore self-hosting",
        ],

        'compare' => [
            'title' => "Not just an MCP endpoint. A home for the data behind it.",
            'lead' => "An MCP server is useful when the information behind it stays understandable and manageable. Monica provides the application, the database and the agent connection together.",
            'head' => ["A standalone MCP integration", "Monica"],
            'rows' => [
                ["Connects an assistant to tools", "Yes", "Yes"],
                ["Includes a usable personal information app", "Depends on implementation", "Yes"],
                ["Structured people, events and belongings", "Depends on backend", "Built in"],
                ["Human-readable records", "Depends on backend", "Yes"],
                ["Individual assistant connection history", "Depends on implementation", "Yes"],
                ["Open source and self-hostable", "Depends on project", "Yes"],
            ],
            'caption' => "What a standalone MCP integration and Monica each provide",
            'closing' => "Built for the people whose data it stores, not only for the agents that access it.",
        ],

        'faq' => [
            'title' => "Frequently asked questions",
            'items' => [
                ['q' => "What is the Monica MCP server?", 'a' => "It is Monica’s built-in Model Context Protocol (MCP) server, which lets compatible AI assistants use tools to read and modify supported personal data stored in Monica."],
                ['q' => "Is Monica an open-source MCP server?", 'a' => "Yes. Monica is an open-source application under the AGPL-3.0 license, and its MCP server is included in the application. You can use the hosted service or self-host Monica."],
                ['q' => "What is the MCP endpoint URL?", 'a' => "On the hosted service, the remote MCP endpoint is https://my.monicahq.com/mcp. A self-hosted instance exposes /mcp on its own public address."],
                ['q' => "Does Monica support remote MCP connections?", 'a' => "Yes. Monica uses Streamable HTTP over HTTPS. It does not provide a separate local stdio MCP server. Your client needs remote MCP support."],
                ['q' => "Can I connect Claude or ChatGPT to Monica?", 'a' => "Monica provides setup instructions for Claude Desktop and ChatGPT, as well as developer-oriented clients. Availability and setup requirements depend on the client and, in some cases, subscription plan. Consult the current MCP documentation for the supported flow."],
                ['q' => "Does Monica support OAuth authentication?", 'a' => "Yes. Supported clients can use an interactive OAuth authorization flow. Monica also supports bearer API keys for clients that require manual configuration."],
                ['q' => "Can I use the same Monica data with multiple AI assistants?", 'a' => "Yes. You can connect multiple assistants to a single Monica account. Each connection can be managed and revoked independently, and the assistants can access the same account data within the permissions of their connection."],
                ['q' => "How many MCP tools does Monica offer?", 'a' => "Monica registers 236 MCP tools. Tool availability varies by account permissions, administrator access and enabled features."],
                ['q' => "What kinds of data can MCP tools work with?", 'a' => "Supported tools cover people, relationships, life events, reminders, knowledge notes and lists, possessions, places, templates and other personal record types. Not every operation supported by the web application is available through MCP."],
                ['q' => "Can an assistant save someone’s phone number or birthday in Monica?", 'a' => "Not through the current MCP tools. Assistants can create people by name and manage many related records, but editing a person’s detailed profile fields requires the Monica web interface or JSON API."],
                ['q' => "Can I give an AI assistant read-only access?", 'a' => "Not currently. Standard connected assistants have broad account-wide access. Monica does not yet provide a read-only or per-vault MCP access setting. Some template fields can be marked sensitive, which prevents OAuth-connected assistants from reading those values."],
                ['q' => "Does Monica automatically remember everything I tell an assistant?", 'a' => "No. Monica does not listen to your conversations or automatically extract memories. Information is stored or retrieved when your AI assistant calls Monica’s MCP tools."],
                ['q' => "Is MCP access available on the free plan?", 'a' => "Yes. The MCP server is available on free hosted accounts, subject to the usual account limits and any server-side rate limits. Self-hosting is also available."],
                ['q' => "Can I see what my AI agent did?", 'a' => "Yes. Monica provides a history of MCP tool calls, including request and response details, retained for up to 90 days. You can also disconnect assistants individually."],
                ['q' => "Can I use Monica MCP with my self-hosted instance?", 'a' => "Yes. Replace the hosted MCP endpoint with the /mcp endpoint on your instance. You are responsible for making it securely reachable from your MCP client."],
                ['q' => "Does Monica provide semantic search or automatic memory extraction?", 'a' => "No. Monica provides structured records and keyword search. Any automatic decision to store or retrieve information depends on the connected assistant."],
            ],
        ],

        'closing' => [
            'title' => "Your personal database is ready for your AI agents.",
            'body' => "Connect a compatible assistant, explore Monica’s MCP tools, and start building a personal information system that works for both you and the agents you choose.",
            'connect' => "Connect an AI assistant",
            'start' => "Get started for free",
            'aiMemory' => "Looking for the human side of AI memory?",
            'note' => "Open source · Self-hostable · MCP included",
        ],
    ],

    'footer' => [
        // The closing line ends every page, so it is two short sentences rather
        // than a pitch. Each one is its own line.
        'closing' => ["Monica remembers.", "You go outside."],
        'start' => "Start using Monica",
        'github' => "View on GitHub",

        'tagline' => "Your open-source personal database. AGPL-3.0.",
        'productLabel' => "Product",
        'developersLabel' => "Developers",
        'companyLabel' => "Company",
        'comparisonsLabel' => "Comparisons",
        'toolsLabel' => "Free tools",
        'vcardToCsv' => "vCard to CSV converter",
        'csvToVcard' => "CSV to vCard converter",
        'vcardViewer' => "vCard viewer",
        'vcardMerger' => "vCard merger",
        'compareDex' => "Monica vs Dex",
        'compareFolk' => "Monica vs folk",
        'compareMesh' => "Monica vs Mesh",
        'changes' => "Website changes",
        'personalCrm' => "What is a personal CRM?",
        'aiMemory' => "AI memory",
        'personalData' => "Personal data management",
        'mcpServer' => "MCP server",
        'changelog' => "Changelog",
        'mcp' => "MCP",
        'api' => "API",
        // The API and MCP feature page, beside the two reference links above.
        'apiFeature' => "API and MCP overview",
        'contactSales' => "Contact sales",
        'privacy' => "Privacy",
        'terms' => "Terms",
        'team' => "Team",
        'press' => "Press & mentions",
        'support' => "Support",
        'status' => "Status",
        'about' => "About",

        'art' => "A meadow by a lake, with pandas lounging in the grass and napping in the trees",
        'copyright' => "© :year Monica. No pandas were tracked. We wish we could say that Monica is trademarked, but it’s not. Please be nice.",
        'languageLabel' => "Change language",
        // Under the copyright, on a page that is also published as Markdown.
        'markdown' => "View as Markdown",
    ],

    'blog' => [
        'title' => "Blog",
        'lede' => "Notes on building Monica, keeping personal data private, and the small mechanics of staying in touch.",

        'morePosts' => "More posts",
        'previousPost' => "Previous post",
        'nextPost' => "Next post",
        'latestPost' => "This is the latest post",
        'firstPost' => "This is the first post",
        'seeAllPosts' => "See all posts",
        'onThisPage' => "On this page",

        'readingTime' => ":count min read",

        // Every post so far has the same author. Kept in lang/ rather than in
        // each post's front matter for that reason: it is a label on the site,
        // and it has to be translated like one.
        'authorRole' => "Founder",

        'copyLink' => "Copy link",
        'copyLinkDone' => "Copied",

        // Above the body of a post flagged `outdated: true` in its front matter.
        'outdated' => [
            'title' => "This post is from :year",
            'body' => "Monica has changed a lot since it was written, so what it describes may no longer match the app.",
            'link' => "See what Monica does today",
        ],

        // A post about a feature that just shipped (`category: feature` in its
        // front matter): the badge beside its date, the links and similar
        // features under its body, and the full-screen view of its screenshots.
        'feature' => [
            'badge' => "New feature",
            'viewFullScreen' => "View full screen",

            'links' => [
                'title' => "Useful links",
                'docs' => [
                    'title' => "Documentation",
                    'description' => "How the feature works, step by step, in the help centre",
                ],
                'pullRequest' => [
                    'title' => "Pull request",
                    'description' => "The code change behind this feature, with the discussion",
                ],
                'report' => [
                    'title' => "Report a problem",
                    'description' => "Something does not work as described? Tell us on GitHub",
                ],
            ],

            'related' => "Similar features",

            'lightbox' => [
                'label' => "Screenshot, full screen",
                'position' => ":position of :total",
                'close' => "Close",
                'previous' => "Previous screenshot",
                'next' => "Next screenshot",
            ],
        ],

        'rssFeed' => "RSS feed",
        'olderPosts' => "Older posts",

        // The blog index's groups and rows. Month names are spelled out for a heading and
        // abbreviated for a row's date; the order of day, month and year is the language's.
        'months' => ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
        'monthsShort' => ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        'monthHeading' => ":month :year",
        'shortDate' => ":month :day",
        'shortDateYear' => ":month :day, :year",

        'tryMonica' => [
            'title' => "Try Monica",
            'body' => "A private, open-source personal database for your contacts, everything you own, and everything you need to remember. Self-host it, or let us run it.",
            'bodyPost' => "Keep track of the people in your life without handing them to an advertising database.",
            'cta' => "Get started",
        ],


        'openSource' => [
            'title' => "Open source",
            'body' => "Monica has been open source since the beginning. Read the code, run your own instance, send a patch.",
        ],
    ],

    /**
     * Started as the terms published at monicahq.com/terms, then updated in
     * November 2026 to allow the API, the MCP server and the integrations and
     * plugins Monica publishes. This is the authoritative wording; the other
     * locales are translations of it. Change it here first.
     */
    'terms' => [
        'title' => "Our terms of use",
        'updated' => "Last update: :date",
        'updatedOn' => "November 20, 2026",

        'sections' => [
            [
                'title' => "Scope of service",
                'blocks' => [
                    ['text' => "Monica supports the following browsers:"],
                    ['items' => [
                        "Edge (latest)",
                        "Firefox (latest)",
                        "Chrome (latest)",
                        "Safari (latest)",
                    ]],
                    ['text' => "I do not guarantee that the site will work with other browsers, but it's very likely that it will just work."],
                ],
            ],
            [
                'title' => "Rights",
                'blocks' => [
                    ['text' => "You don't have to provide your real name when you register to an account. You do however need a valid email address if you want to upgrade your account to the paid version, or receive reminders by email."],
                    ['text' => "You have the right to close your account at any time."],
                    ['text' => "You have the right to export your data at any time, in the JSON format."],
                    ['text' => "Your data will not be intentionally shown to other users or shared with third parties."],
                    ['text' => "Your personal data will not be shared with anyone without your consent."],
                    ['text' => "Your data is backed up every day."],
                    ['text' => "If the site ceases operation, you will receive an opportunity to export all your data before the site dies."],
                    ['text' => "Any new features that affect privacy will be strictly opt-in."],
                ],
            ],
            [
                'title' => "Responsibilities",
                'blocks' => [
                    ['text' => "You will not use the site to store illegal information or data under the Canadian law (or any law)."],
                    ['text' => "You have to be at least 18+ to create an account and use the site."],
                    ['text' => "You must not abuse the site by knowingly posting malicious code that could harm you or the other users."],
                    ['text' => "You must only use the site to do things that are widely accepted as morally good."],
                    ['text' => "You may not make automated requests to the site, with one exception: you may use Monica's API, its MCP server, and the integrations and plugins published by Monica for Claude, ChatGPT, Gemini and other compatible assistants and agents, as their documentation describes. That access remains subject to these terms, and to reasonable limits that keep the service available to everyone."],
                    ['text' => "You may not abuse the invitation system."],
                    ['text' => "You are responsible for keeping your account secure."],
                    ['text' => "I reserve the right to close accounts that abuse the system (thousands of contacts with hundred of thousands of reminders for instance) or use it in an unreasonable manner."],
                ],
            ],
            [
                'title' => "Other important legal stuff",
                'blocks' => [
                    ['text' => "Though I want to provide a great service, there are certain things about the service I cannot promise. For example, the services and software are provided “as-is”, at your own risk, without express or implied warranty or condition of any kind. I also disclaim any warranties of merchantability, fitness for a particular purpose or non-infringement. Monica will have no responsibility for any harm to your computer system, loss or corruption of data, or other harm that results from your access to or use of the Services or Software."],
                    ['text' => "These Terms can change at any time, but I'll never be a dick about it. Running this site is a dream come true to me, and I hope I'll be able to run it as long as I can."],
                ],
            ],
        ],
    ],

    /**
     * Started as the policy published at monicahq.com/privacy, then updated in
     * November 2026 for the new hosting and for connecting an external
     * assistant. This is the authoritative wording; the other locales are
     * translations of it. Change it here first.
     *
     * One untitled section: the published policy is a flat run of paragraphs
     * with no headings, and inventing some would be editing a legal document.
     */
    'privacy' => [
        'title' => "Our privacy policy",
        'updated' => "Last update: :date",
        'updatedOn' => "November 26, 2026",

        'sections' => [
            [
                'blocks' => [
                    ['text' => "Monica is an open-source project. The hosted version has a premium plan that lets us collect money so we can pay for the servers and additional services, but the main goal is not to make money (otherwise we wouldn't have open-sourced it)."],
                    ['text' => "Monica comes in two flavors: you can either use our hosted version, or download it and run it yourself. In the latter case, we do not track anything at all. We don't know that you've even downloaded the product. Do whatever you want with it (but respect your local laws)."],
                    ['text' => "When you create your account on our hosted version, you are giving the site information about yourself that we collect. This includes your name, your email address and your password, that is encrypted before being stored. We do not store any other personal information."],
                    ['text' => "When you login to the service, we are using cookies to remember your login credentials. This is the only purpose of the cookies."],
                    ['text' => "The hosted version of Monica runs on Laravel Cloud. Apart from us, only Laravel Cloud and the infrastructure providers it relies on have access to those servers."],
                    ['text' => "We do daily backups of the database."],
                    ['text' => "Your password is encrypted with bcrypt, a password hashing algorithm that is highly secure. You can also activate two factor authentication on your account if you need an extra layer of security. Apart from those encryption mechanisms, your data is not encrypted in the database. If someone gets access to the database, they will be able to read your data. We do our best to make sure that this never happens, but it can happen."],
                    ['text' => "If a data breach happens, we will contact the users who are affected to warn them about the breach."],
                    ['text' => "Transactional emails are sent through Resend."],
                    ['text' => "We use Sentry to track errors that happen in production. It records the errors along with the account ID, which lets us debug what's going on."],
                    ['text' => "We also use Laravel Nightwatch, a service of Laravel Holdings Inc., to monitor the application and to find and diagnose errors and performance problems. Nightwatch processes this data on our behalf. It receives technical information about the requests made to Monica (your IP address, the HTTP headers and your browser's user agent), your account ID, and the subject and recipient of the notifications we send. It identifies you by your account ID, not by your name. We rely on our legitimate interest in keeping the service secure and working well: detecting bugs, diagnosing errors and improving performance. This data is stored in the United States and deleted after 30 days."],
                    ['text' => "The site does not currently and will never show ads. It also does not, and don't intend to, sell data to a third party, with or without your consent. We are just against this. Fuck ads."],
                    ['text' => "We do not use any tracking third parties, like Google Analytics or Intercom, that track user behaviours or data on the hosted version. We are deeply against their principles as they would use those data to profile you, which we are totally against."],
                    ['text' => "On this marketing site, we measure visits with Pirsch, a privacy-friendly analytics service hosted in Germany. It sets no cookie and stores nothing in your browser. Each time a page is viewed, your browser sends a request to api.pirsch.io. Pirsch combines your IP address, your browser's user agent, the date of the day and a secret salt that is specific to our site into a hash. The IP address is only used in memory to compute that hash, and is then discarded, never stored. The hash lets us tell that the same visitor viewed several pages on the same day, and it expires at midnight, so nobody can be followed from one day to the next, or from our site to another one. We use it to count visits and see which pages are read, not to profile you."],
                    ['text' => "All the data you put on Monica belongs to you. We do not have any rights on it. Please don't put illegal stuff on it, otherwise we'd be in trouble."],
                    ['text' => "All the information about the contacts you put on Monica are private to you. We do not cross link information between accounts or use one information in an account to populate another account (unlike Facebook for instance)."],
                    ['text' => "You can connect your account to an external assistant or agent, such as Claude, ChatGPT, Gemini or any other application that supports MCP, through Monica's MCP server, the API, or one of the integrations and plugins we publish. Nothing is connected unless you set it up yourself: an assistant only gets access after you approve it from your Monica account, and an API key only works once you have created it. When you create an API key, you also choose whether it can read the values of fields marked sensitive."],
                    ['text' => "Once connected, an assistant works within your account through the operations Monica makes available, to carry out what you ask of it. Depending on your request, it can retrieve the information it needs, such as names, contact details, notes, life events, reminders, templates or vaults, and it can create or change information in your account on your behalf. We never send your data to an assistant ourselves: it only receives what it retrieves while acting on your requests."],
                    ['text' => "Information an assistant retrieves leaves Monica and is processed by the company that runs it (Anthropic for Claude, OpenAI for ChatGPT, Google for Gemini, or the provider of whichever tool you chose), under that company's own terms and privacy policy, not this one. That company may keep it, for instance in your conversation history. Choose an assistant you trust with these details."],
                    ['text' => "You can revoke this access at any time. Your settings list every connected assistant and let you disconnect it, and let you revoke any API key you created. Once you do, that assistant or key can no longer reach your account. You can also remove the connection from the assistant's own settings. Information it already retrieved stays with the company that runs it: delete it there, for instance by deleting the conversation."],
                    ['text' => "We use Stripe to collect payments made to access the paid version. We do not store credit card information or anything concerning the transactions themselves on our servers. However, as per the open-source library we use to process the payments (Laravel Cashier), we store the last 4 digits of the credit card, the brand name (VISA or MasterCard). As a user, you are identified on Stripe by a random number that they generate and use."],
                    ['text' => "Regarding the payments, you can downgrade or cancel your subscription whenever you like, and delete your account too. When you cancel, Stripe is automatically updated and we have no way to charge you again, even if we would like to. The less we deal with payment information, the happier we are."],
                    ['text' => "You can export your data at any time. You can also use the API to export all your data if you know how to do it. You can also request that we process this ourselves and send it to you. Your data will be exported in the JSON format."],
                    ['text' => "When you close your account, we immediately destroy all your personal information from the production database, but your information is kept in the backups that we keep for 30 days. After 30 days, your information will be completely destroyed. While you have control over this, we can delete an account for you if you ask us."],
                    ['text' => "In certain situations, we may be required to disclose personal data in response to lawful requests by public authorities, including to meet national security or law enforcement requirements. We just hope that this never happens."],
                    ['text' => "If you violate the terms of use we will terminate your account and notify you about it. However if you follow the \"don't be a dick\" policy, nothing should ever happen to you and we'll all be happy."],
                    ['text' => "Monica uses only open-source projects that are mainly hosted on Github."],
                    ['text' => "We will update this privacy policy as soon as we introduce new information practices. If we do, we will send an email to the email address specified in your account. We will never be a dick about it and will never, ever, introduce something in what we do that will affect your right to the absolute privacy."],
                ],
            ],
        ],
    ],


    /**
     * The mission text is the copy published at monicahq.com/team, word for
     * word, including its grammar. This is the canonical wording; the other
     * three locales are translations of it.
     *
     * The two stat values that were numbers on the old page are words here.
     * Nothing in this build can count contributors across a repository whose
     * history was reset, or contacts on a server it never talks to, and a
     * figure that is wrong a week after it ships is worse than an honest
     * magnitude.
     */
    'team' => [
        'eyebrow' => "Team",
        'title' => "Monica is a team of 2. With hundreds of contributors.",

        'stats' => [
            ['value' => "2016", 'label' => "First line of code"],
            ['value' => "Montreal", 'label' => "Headquarters"],
            ['value' => "2", 'label' => "Official members"],
            ['value' => "Hundreds", 'label' => "Open source contributors"],
            ['value' => "Millions", 'label' => "Contacts managed"],
        ],

        'missionLabel' => "Our mission",
        'mission' => [
            "Our mission is to use technology in a way that does not harm human relationships, like big social networks can do.",
            "In an age where people have thousands of virtual friends, we want to provide a tool that helps people strengthen the relationships with only a few of these friends. Make each friendship matter a lot.",
            "Monica is born out of a personal need to keep track of what friends living in other countries were doing with their lives. After having built the first version of the tool, I decided to open sourced it, promote it on Hacker News and the rest is history.",
            "Monica is now an healthy open source project. We've been fortunate enough to have a great community, with dozens of contributors and hundreds of code contributions. It also generates a bit of money - every dollar we make on this project is reinvested in the project, to pay the bills and help further development.",
            "Thanks for checking out the project.",
        ],
        'art' => "A globe seen from above the Atlantic: a panda under the Québec flag, another by the Eiffel Tower in France, and a paper plane flying the dotted line between them",
    ],

    // The press page, and the words its catalogue needs. What others wrote is
    // not here: it is in source/_press/, titles as published.
    'press' => [
        'title' => "Monica around the world",
        'lede' => "Since 2017, people around the world have been writing about Monica, sharing their experiences and helping others discover it.",

        // Each goes after its number.
        'figures' => ['mentions' => "mentions", 'sources' => "sources", 'languages' => "languages", 'countries' => "countries"],

        'selected' => "Selected coverage",
        'all' => "Explore all mentions",

        'search' => "Search titles, sources, authors and descriptions",
        'filters' => [
            'category' => ['label' => "Category", 'all' => "All categories"],
            'language' => ['label' => "Language", 'all' => "All languages"],
            'country' => ['label' => "Country", 'all' => "All countries"],
            'year' => ['label' => "Year", 'all' => "All years"],
            'version' => ['label' => "Version of Monica", 'all' => "All versions"],
        ],
        'count' => ":count mentions",
        'countFiltered' => ":count of :total mentions",
        'clear' => "Clear search and filters",
        'emptyTitle' => "Nothing matches",
        'emptyBody' => "Try another word, or remove a filter.",

        'categories' => [
            'press' => "Press & media",
            'reviews' => "Reviews & comparisons",
            'personal-stories' => "Personal stories",
            'tutorials' => "Tutorials & guides",
            'videos' => "Videos",
            'podcasts-talks' => "Podcasts & talks",
            'community' => "Community discussions",
            'directories' => "Directories & listings",
            'open-source' => "Open-source ecosystem",
            'archives' => "Archives",
        ],

        // One publication of each category, on the selected cards.
        'types' => [
            'press' => "Article",
            'reviews' => "Review",
            'personal-stories' => "Personal story",
            'tutorials' => "Tutorial",
            'videos' => "Video",
            'podcasts-talks' => "Podcast or talk",
            'community' => "Discussion",
            'directories' => "Listing",
            'open-source' => "Open source",
            'archives' => "Archive",
        ],

        'relations' => ['team' => "By the Monica team", 'partner' => "By a partner", 'competitor' => "By a competitor", 'sponsored' => "Sponsored"],
        'access' => ['paywalled' => "Subscribers only", 'restricted' => "Sign in to read"],

        // Another address of the same publication, and its language.
        'kinds' => ['reprint' => "Also published here", 'translation' => "Translation", 'recording' => "Recording", 'page' => "Related page"],
        'kindLanguage' => ":kind (:language)",

        'contribute' => [
            'title' => "Have you written about Monica?",
            'body' => "Let us know and we’ll add your publication to this page.",
            'button' => "Suggest a publication",
        ],

        'kit' => [
            'title' => "Press kit",
            'lede' => "For journalists and anybody making something about Monica. For a question, :link.",
            'contact' => "write to us",
            'short' => "In one sentence",
            'long' => "In a paragraph",
            'longText' => "Monica is a personal CRM and database. It stores the people you know, the things you own, and everything you want to remember. Régis wrote the first version in 2017 to keep track of his own friends and family, and put the code on GitHub. He builds it with Alexis. Monica is open source under the AGPL: you can run it on your own server, or use the hosted version.",
            'history' => "History and founders",
            'historyText' => "Read :story and meet :team.",
            'story' => "the story of Monica",
            'team' => "Régis and Alexis",
            'logoAlt' => "The Monica logo, a panda’s face",
            'screenshotAlt' => "The dashboard of a Monica vault, with its timeline",
            'files' => "Files to download",
            'logo' => "Logo",
            'pandas' => "Panda illustration",
            'screenshots' => "Screenshots, sample data only",
            'day' => "Day",
            'night' => "Night",
            'dashboard' => "Dashboard",
            'list' => "Smart list",
            'terms' => "Use them to talk about Monica. Please do not change them or suggest that we endorse what you publish.",
        ],

        // Codes of ISO 639 and ISO 3166, named as Unicode does. A code the
        // catalogue uses and this list lacks fails the build.
        'languages' => [
            'de' => "German", 'en' => "English", 'es' => "Spanish", 'fr' => "French", 'id' => "Indonesian",
            'ja' => "Japanese", 'nl' => "Dutch", 'pl' => "Polish", 'ru' => "Russian", 'sl' => "Slovenian",
            'sv' => "Swedish", 'zh' => "Chinese",
        ],
        'countries' => [
            'AE' => "United Arab Emirates", 'AT' => "Austria", 'AU' => "Australia", 'BE' => "Belgium",
            'BR' => "Brazil", 'CA' => "Canada", 'CH' => "Switzerland", 'CN' => "China", 'CO' => "Colombia",
            'CY' => "Cyprus", 'DE' => "Germany", 'EE' => "Estonia", 'ES' => "Spain", 'FR' => "France",
            'GB' => "United Kingdom", 'HU' => "Hungary", 'ID' => "Indonesia", 'IE' => "Ireland", 'IL' => "Israel",
            'IN' => "India", 'IT' => "Italy", 'JP' => "Japan", 'KE' => "Kenya", 'KH' => "Cambodia",
            'LT' => "Lithuania", 'MA' => "Morocco", 'MT' => "Malta", 'MX' => "Mexico", 'NL' => "Netherlands",
            'NO' => "Norway", 'NZ' => "New Zealand", 'PE' => "Peru", 'PL' => "Poland", 'RO' => "Romania",
            'RS' => "Serbia", 'RU' => "Russia", 'SE' => "Sweden", 'SG' => "Singapore", 'SI' => "Slovenia",
            'SV' => "El Salvador", 'TR' => "Türkiye", 'TW' => "Taiwan", 'US' => "United States", 'VE' => "Venezuela",
        ],
    ],

    /**
     * The about page: who makes Monica, how it started, and what it will never
     * do. The two people are Régis and Alexis in every language, and their
     * photos are the blog's author photos.
     */
    'about' => [
        'hero' => [
            'eyebrow' => "About",
            'title' => "Built by two people.",
            'lede' => "One wrote the first line. The other made sure it kept running.",
            'body' => [
                "Monica is an open-source personal CRM, made by Régis and Alexis. There is no company of fifty behind it, no investors and no growth target written on a whiteboard. There are two people who would like to remember their friends a little better.",
                "Everything else is the people who use it: the ones who host it themselves, report what broke, translate it into their language and pay for hosting so the two of us can keep working on it.",
            ],
            'team' => "Meet the two of us",
            'history' => "How it started",
        ],

        'team' => [
            'title' => "Meet the team",
            'lede' => "The whole of it.",
            'people' => [
                [
                    'name' => "Régis Freyd",
                    'where' => "Co-founder",
                    'role' => "Started Monica, writes most of the bugs",
                    'bio' => "Wrote the first version in 2017 to keep track of his own friends and family. Still writes features, answers support and argues for fewer settings.",
                    'facts' => [
                        ['k' => "Usually working on", 'v' => "Product and the app"],
                        ['k' => "Favourite part", 'v' => "Deleting code"],
                        ['k' => "Least favourite part", 'v' => "Timezones"],
                    ],
                ],
                [
                    'name' => "Alexis Saettler",
                    'where' => "Co-founder",
                    'role' => "Keeps Monica running, everywhere",
                    'bio' => "Works on the infrastructure and the really hard things: the Docker images, the releases, and everything that only breaks on somebody else’s server. Fixes what Régis ships.",
                    'facts' => [
                        ['k' => "Usually working on", 'v' => "Infrastructure and releases"],
                        ['k' => "Favourite part", 'v' => "A green build"],
                        ['k' => "Least favourite part", 'v' => "Also timezones"],
                    ],
                ],
            ],
        ],

        'facts' => [
            'title' => "The company, in numbers",
            'lede' => "Small ones, mostly. We are fond of them.",
            'items' => [
                ['k' => "Started", 'v' => "2017"],
                ['k' => "People", 'v' => "2"],
                ['k' => "Offices", 'v' => "None"],
                ['k' => "Investors", 'v' => "None"],
                ['k' => "Funded by", 'v' => "Subscriptions"],
                ['k' => "Licence", 'v' => "AGPL"],
                ['k' => "Ads shown", 'v' => "0"],
                ['k' => "Data sold", 'v' => "0"],
                ['k' => "Birthdays forgotten", 'v' => "Fewer each year"],
            ],
        ],

        'history' => [
            'title' => "The road to Monica",
            'lede' => "A personal CRM usually starts with a forgotten birthday.",
            'items' => [
                ['year' => "2017", 'title' => "The first version.", 'body' => "Régis builds a small app to remember things about the people around him, and puts the code on GitHub."],
                ['year' => "2017", 'title' => "Hosted Monica opens.", 'body' => "People who would rather not run a server can pay for one. That revenue is still what keeps the project going."],
                ['year' => "2018", 'title' => "Alexis joins.", 'body' => "First as a contributor, then as the person who keeps Monica installable, upgradable and running on other people’s machines."],
                ['year' => "Later", 'title' => "Thousands of contributors and translators.", 'body' => "Monica is translated by its users into dozens of languages, and patched by people who wanted one thing to work differently."],
                ['year' => "2026", 'title' => "The new Monica.", 'body' => "A rewrite: calmer, faster, easier to host, and built on everything learned from the first version."],
            ],
        ],

        'why' => [
            'title' => "Why Monica exists",
            'body' => [
                "I wanted somewhere to write down what I know about the people I care about: the name of a friend’s new partner, when someone’s mother had surgery, what we talked about last time. Contacts apps store phone numbers. Note apps forget who a note is about.",
                "I also did not want any of that sitting in a company’s database that might be sold, shut down or mined for advertising. What you write about your family is the most private data you have.",
                "So Monica is open source and self-hostable, and the hosted version is paid for by the people who use it. Nobody else is in the room.",
            ],
            'signature' => "Régis",
            'promises' => [
                ['t' => "Open source", 'b' => "The full source is public under the AGPL."],
                ['t' => "Self-hostable", 'b' => "One Docker command and it runs on hardware you control."],
                ['t' => "Funded by users", 'b' => "No investors, no advertising, nobody to answer to but the people who use it."],
                ['t' => "Your data is yours", 'b' => "Export everything, any time, in full. Delete it and it is gone."],
            ],
        ],

        'nos' => [
            'title' => "Not on the roadmap",
            'lede' => "Saying no is most of the work.",
            'items' => [
                ['t' => "Advertising", 'b' => "Nobody needs an ad next to their grandmother’s birthday."],
                ['t' => "Selling your data", 'b' => "Not at any price."],
                ['t' => "A social network", 'b' => "Monica is private. Nobody you add is told about it."],
                ['t' => "Per-contact pricing", 'b' => "Meeting someone new should not cost you money."],
                ['t' => "A sales pipeline", 'b' => "There are plenty of CRMs for that. This one is for your life."],
                ['t' => "Streaks and badges", 'b' => "Calling your mother is not a game."],
            ],
        ],

        'openSource' => [
            'eyebrow' => "Open source",
            'title' => "The code is public. Including the parts we would rather rewrite.",
            'body' => "Every commit happens in the open. Read the source, see what happens to your data, file an issue, send a patch, or fork it and run your own. Contributions are welcome, and so is a well-argued disagreement.",
            'github' => "View on GitHub",
            'docs' => "Documentation",
            'items' => [
                ['t' => "Read the code", 'b' => "Every line, including the server side."],
                ['t' => "Contribute", 'b' => "Issues, patches and translations are welcome."],
                ['t' => "Self-host it", 'b' => "Install it, run it, keep the data on your own server."],
                ['t' => "Built in public", 'b' => "Releases and changes are published on GitHub."],
            ],
        ],

        'signOff' => [
            'title' => "Monica is the address book we always wanted to have.",
            'body' => "We hope it helps you call someone you have been meaning to call.",
            'names' => ["Régis", "Alexis"],
        ],
    ],

    // The contribute page, at /en/contribute/. The links are in `links` in config.php.
    'contribute' => [
        'imageAlt' => "A panda in a top hat pointing at you, above the words: I need you to improve me",
        'badge' => "Open source",
        'since' => "Nights and weekends, since 2017.",
        'title' => "Help us keep Monica going.",
        'lede' => "In the age of AI, it’s difficult to know where open source will go. Since you can now basically replace any software with a few prompts, what does it mean to maintain open source projects these days?",
        'body' => [
            "Honestly, we don’t know. It’s still our passion, and that’s why we want to work on it during nights and weekends. It gives us a sense of contributing something good to the world.",
            "Your reasons might be different, but you still might want to contribute to Monica somehow.",
        ],
        // :sponsor is replaced by a link whose text is `sponsorLink`.
        'sponsor' => "While you can :sponsor, you can also contribute in other ways.",
        'sponsorLink' => "contribute to the project financially",

        'docs' => [
            'title' => "Review our documentation to make sure it’s accurate.",
            'body' => "Submit an issue or even a pull request for any changes you would like to make.",
            'link' => "Read our guidelines for pull requests",
        ],

        'translate' => [
            'title' => "Help us translate the app and the marketing site.",
            'body' => "All translations are directly in the code. We do support many languages, but full disclosure: they are all done by AI. So they might not be super accurate, and obviously, we don’t understand most of them. If you need to add a new language, open an issue, and we will make it happen.",
        ],

        // :tracker and :skills are replaced by links whose text is
        // `trackerLink` and `skillsLink`.
        'tokens' => [
            'eyebrow' => "This one is big",
            'title' => "Spend your own tokens.",
            'body' => "We do believe that the future of open source contributions revolves around tokens. We have many open bugs in our :tracker. We also have many features we would like to implement. So, point Claude or ChatGPT to one of these issues. Please do use our skills in the :skills to strictly follow our guidelines.",
            'trackerLink' => "bug tracker",
            'skillsLink' => "skills folder",
            'closing' => "Spending your own tokens instead of ours will be a tremendous help. We believe this is what will help us the most.",
            'issues' => "Browse open issues",
            'skillsButton' => "Open the skills folder",
        ],
    ],

    // The sign-in chooser (route key `signIn`): while the new Monica and
    // Monica classic run side by side, each with its own accounts.
    'signIn' => [
        'title' => "Choose your version of Monica",
        'back' => "Back to the website",
        'new' => [
            'eyebrow' => "New version",
            'title' => "Sign in to the new Monica",
            'body' => "For accounts created after October 2026",
            'cta' => "Sign in",
        ],
        'classic' => [
            'eyebrow' => "Previous version",
            'title' => "Sign in to Monica classic",
            'body' => "For accounts created before October 2026",
            'cta' => "Sign in",
        ],
        'note' => "The two versions have separate accounts. Sign in where you first signed up.",
    ],

    /**
     * The support page. The address itself is not here: it lives in
     * config.php and never reaches the HTML in readable form. See
     * _partials/support/email.blade.php.
     *
     * `docs` is in the same order as `supportDocs` in config.php, which
     * holds each entry's URL and icon.
     */
    'support' => [
        'eyebrow' => "Support",
        'title' => "Help with Monica, from the people who build it",
        'lede' => "Write to us about anything that does not work the way you expect, or start with the documentation that ships inside the app.",

        'contactTitle' => "Contact support",
        'emailLabel' => "Email",
        'emailHelp' => "Tell us what you were doing, what you expected and what happened instead. A screenshot helps more than you think.",
        'emailButton' => "Write to support",
        'hoursLabel' => "Opening hours",
        'hours' => "8:00 to 18:00",
        'days' => "Monday to Friday",
        'hoursHelp' => "A message sent outside these hours is read on the next working day.",

        'docsTitle' => "Documentation",
        'docsLede' => "Four guides and references, available inside the app once you sign in.",
        'docs' => [
            ['kind' => "Guide", 'title' => "Using Monica", 'description' => "What each part of the product is for, from your first contact to reminders, templates and sharing a contact with someone."],
            ['kind' => "Reference", 'title' => "API", 'description' => "Read and write your contacts from your own scripts. Every endpoint, with examples in cURL, JavaScript and PHP."],
            ['kind' => "Reference", 'title' => "MCP", 'description' => "Point an assistant at your instance so it can read your directory and record people in it, with the access you have."],
            ['kind' => "Guide", 'title' => "CardDAV and CalDAV", 'description' => "Keep the contacts and calendar apps on your phone and computer in step with Monica."],
        ],
    ],

    /**
     * The Monica vs Dex comparison (route key `compareDex`), written in English
     * only, so it exists in no other locale.
     *
     * `refs` holds every link: a `url` for another site, or a `page` (a route
     * key) for a page of this one. A section names the refs it cites by key.
     */
    'compareDex' => [
        'name' => "Dex",
        'title' => "Monica vs Dex",
        'by' => "Written by the Monica team.",
        'verified' => "Last verified November 25, 2026.",
        'vs' => "vs",
        'intro' => "Dex brings professional contacts and interactions together and uses that history to help you decide when to follow up. Monica gives you structured records for the people in your life, their relationships and the events you want to remember. Both offer reminders, notes and contact timelines. How information reaches that timeline is one of the biggest differences.",
        'introRefs' => ['dexTimeline', 'monicaTimeline'],
        'toc' => "On this page",

        'fit' => [
            'title' => "Which one fits what you need?",
            'cards' => [
                [
                    'who' => "Dex",
                    'title' => "Choose Dex if staying in touch is the main job",
                    'items' => [
                        "You keep much of your network on LinkedIn and want new connections and profile updates to feed into your CRM.",
                        "You want follow-up reminders that can move when you interact with someone, and native mobile or desktop apps.",
                        "The subscription tier determines your LinkedIn connection limit. Outlook is listed under Professional.",
                    ],
                    'refs' => ['dexPlans' => "Dex plans", 'dexLinkedin' => "LinkedIn sync", 'dexTimeline' => "Interaction guide"],
                    'cta' => "Visit Dex",
                    'ctaRef' => 'dexHome',
                ],
                [
                    'who' => "Monica",
                    'title' => "Choose Monica if you want to keep a structured personal record",
                    'items' => [
                        "You want to record how people are related and keep important dates, family events and details you choose to add.",
                        "You want your contacts alongside a record of your possessions and notes, or you want to run the software on your own server.",
                        "Monica’s documented sync covers compatible address books and read-only dates and deadlines. Plan for manual entry if you want to record inbox or LinkedIn interactions.",
                    ],
                    'refs' => ['monicaRelationships' => "Monica relationships", 'monicaPossessions' => "Monica possessions", 'monicaDav' => "Monica sync guide"],
                    'cta' => "Explore Monica",
                    'ctaRef' => 'monicaHome',
                ],
            ],
        ],

        'glance' => [
            'title' => "Monica and Dex at a glance",
            'what' => "What matters",
            'sources' => "Sources:",
            'rows' => [
                ["LinkedIn", "Ongoing connection sync. Premium lists up to 2,500 connections and Professional up to 9,000. Setup uses the mobile or desktop app according to the sync guide.", "The documented integrations do not include LinkedIn sync."],
                ["Email, calendar and contacts", "Email and calendar integrations, with Outlook listed under Professional. Dex documents two-way contact sync, with behaviour depending on the source.", "CardDAV can sync contacts in both directions. CalDAV can show dates and reminder deadlines in a compatible app, in read-only mode. DAV depends on the instance."],
                ["Follow-up reminders", "Keep-in-touch frequency can reschedule the next reminder when a qualifying interaction changes the last interaction date. Dex also documents birthday reminders.", "One-off and recurring reminders, including those tied to recorded dates. In-app and email notifications are documented. Telegram and SMS depend on the instance."],
                ["Contact history", "A timeline for notes, emails, meetings, reminders and LinkedIn updates. Some messages affect the last interaction date without appearing as timeline entries.", "A timeline of recorded events with participants. A shared event can appear on each participant’s timeline."],
                ["Visualising relationships", "Related contacts, a Network view and a geographic map.", "Typed relationships and a family view showing close relatives around one contact."],
                ["Mobile and desktop", "iOS, Android, Mac and Windows apps, plus web.", "Web app usable on a phone, with DAV for compatible contact and calendar apps."],
                ["AI and integrations", "Copilot, research credits that vary by plan, and an external-assistant connection via MCP.", "API and MCP for authorised external tools."],
                ["Hosting and ownership", "Managed service. The privacy policy describes what Dex accesses for connected tools.", "Self-hosted software under AGPL-3.0 and a managed offering advertised by Monica."],
                ["Data export", "CSV export for contacts, notes and network updates.", "Contact-level vCard and Markdown, plus an API-documented JSON export for supported vault data."],
                ["Advertised entry price", "Premium is $144 USD per year at the annual rate. Professional is $240 USD per year at the annual rate. A seven-day trial requires a card.", "No software licence fee when self-hosting. Managed hosting is advertised at $90 USD per year or $9 USD monthly."],
            ],
            'refs' => ['dexPlans', 'dexLinkedin', 'dexContacts', 'dexChangelog', 'dexTimeline', 'dexCopilot', 'dexDesktop', 'monicaNotifications', 'monicaDav', 'monicaMcp', 'monicaPricing'],
        ],

        'scenarios' => [
            'title' => "Two ways to use these tools",
            'items' => [
                [
                    'who' => "Start with Dex",
                    'title' => "You want a reminder when a professional relationship goes quiet",
                    'body' => "You connect LinkedIn and your calendar, then set a keep-in-touch frequency for people you want to check in with. When Dex records a qualifying interaction, it can move the next reminder. Start with Dex if you rely on the date of the last interaction and want the CRM to do some of that tracking for you. Check the interaction rules for the channels you use. A message can count towards the last interaction date without becoming a separate timeline entry.",
                    'refs' => ['dexTimeline', 'dexLinkedin'],
                ],
                [
                    'who' => "Start with Monica",
                    'title' => "You want to remember the people and events around a family gathering",
                    'body' => "You record the gathering once in Monica, add the people who attended, and link family members using relationship types. The event can appear on each participant’s timeline. You can set a reminder for a specific date or on a repeating schedule. Start with Monica if those relationships, details and dated records are what you want to preserve and you’re comfortable entering the context.",
                    'refs' => ['monicaTimelineHow', 'monicaLink', 'monicaReminders'],
                ],
            ],
        ],

        'moving' => [
            'title' => "If you’re moving between Dex and Monica",
            'items' => [
                [
                    'title' => "From Dex to Monica.",
                    'body' => "Dex documents CSV exports for contacts, notes and network updates. Monica documents CardDAV sync and contact-level vCard and Markdown exports. A CSV export may need a compatible address book or a conversion step to get basic contact fields into Monica. Try a few records first and check which notes, reminders and contact links need to be recreated.",
                    'refs' => ['dexExport', 'monicaVcard', 'monicaDav'],
                ],
                [
                    'title' => "From Monica to Dex.",
                    'body' => "Dex documents CSV import and contact sync. Monica offers contact-level vCard and Markdown and documents JSON exports through the API. Confirm whether your address book or a CSV conversion can bring across the fields you need. Test family relationships, events and reminder cadences separately.",
                    'refs' => ['dexCsv', 'monicaSharing', 'monicaApi'],
                ],
            ],
            'note' => "In the version of Monica’s code we reviewed, the JSON export includes records such as contacts, relationships, life events and reminders. It excludes possessions and the separate notes and lists in Knowledge. If you use those areas, check how you’ll keep or transfer that information before switching.",
            'noteRefs' => ['monicaSharing', 'monicaApi'],
        ],

        'questions' => [
            'title' => "Questions worth answering before you choose",
            'items' => [
                [
                    'q' => "Does Dex update reminders automatically?",
                    'a' => "Dex’s keep-in-touch cadence can update when an eligible interaction changes the last interaction date. Dex documents how each source affects that date and the timeline. Monica supports recurring reminders on a schedule you set.",
                    'refs' => ['dexTimeline' => "Dex interaction guide", 'monicaReminders' => "Monica reminder guide"],
                ],
                [
                    'q' => "Which Dex plan should I check for Outlook or a large LinkedIn network?",
                    'a' => "Dex lists Outlook, multi-account email sync and up to 9,000 LinkedIn connections under Professional. Premium lists up to 2,500 LinkedIn connections. Check the plan page if your choice depends on a particular integration or quota.",
                    'refs' => ['dexPlans' => "Dex plans"],
                ],
                [
                    'q' => "Can I use either product without connecting my inbox?",
                    'a' => "Both document ways to add contacts and notes directly. If you connect Google or another account to Dex, check what the connection can read and write. If you self-host Monica, you manage the server and can choose which integrations to enable.",
                    'refs' => ['dexContacts' => "Dex contact guide", 'dexPrivacy' => "Dex privacy policy", 'monicaPeople' => "Monica people features", 'monicaSelf' => "Monica self-hosting"],
                ],
            ],
        ],

        'method' => [
            'title' => "How we checked this comparison",
            'body' => "The Monica team wrote this comparison using Dex’s public pricing, help centre and changelog, and Monica’s public documentation and code. Prices are in USD before applicable taxes. Paid Dex features, connected-account behaviour and full migrations weren’t tested with a signed-in account.",
        ],

        'refs' => [
            'dexHome' => ['label' => "Dex", 'url' => 'https://getdex.com/'],
            'dexPlans' => ['label' => "Dex pricing", 'url' => 'https://getdex.com/pricing/'],
            'dexLinkedin' => ['label' => "Dex LinkedIn sync", 'url' => 'https://getdex.com/docs/faq/linkedin'],
            'dexTimeline' => ['label' => "Dex interaction guide", 'url' => 'https://getdex.com/docs/workflows/interactions-and-the-timeline'],
            'dexContacts' => ['label' => "Dex contact and network views", 'url' => 'https://getdex.com/docs/workflows/manage-your-contacts'],
            'dexChangelog' => ['label' => "Dex changelog", 'url' => 'https://getdex.com/docs/changelog/2026'],
            'dexDesktop' => ['label' => "Dex desktop app", 'url' => 'https://getdex.com/docs/desktop-app'],
            'dexCopilot' => ['label' => "Dex Copilot", 'url' => 'https://getdex.com/docs/ai/copilot'],
            'dexExport' => ['label' => "Dex export guidance", 'url' => 'https://getdex.com/docs/ai/copilot'],
            'dexCsv' => ['label' => "Dex CSV import", 'url' => 'https://getdex.com/docs/integrationsandfeatures/import/csv'],
            'dexPrivacy' => ['label' => "Dex privacy policy", 'url' => 'https://getdex.com/privacypolicy/'],
            'monicaHome' => ['label' => "Monica", 'page' => 'home'],
            'monicaPricing' => ['label' => "Monica pricing", 'page' => 'pricing'],
            'monicaPeople' => ['label' => "Monica people features", 'page' => 'people'],
            'monicaPossessions' => ['label' => "Monica possessions", 'page' => 'possessions'],
            'monicaSelf' => ['label' => "Monica self-hosting", 'handbook' => 'self-hosting'],
            'monicaRelationships' => ['label' => "Monica relationships", 'url' => 'https://my.monicahq.com/docs/en/relationships-and-life-events'],
            'monicaLink' => ['label' => "Link two people", 'url' => 'https://my.monicahq.com/docs/en/relationships-and-life-events/link-two-people'],
            'monicaTimeline' => ['label' => "Monica timeline guide", 'url' => 'https://my.monicahq.com/docs/en/relationships-and-life-events/the-timeline'],
            'monicaTimelineHow' => ['label' => "How Monica’s timeline works", 'url' => 'https://my.monicahq.com/docs/en/relationships-and-life-events/the-timeline'],
            'monicaReminders' => ['label' => "Set a reminder", 'url' => 'https://my.monicahq.com/docs/en/reminders-and-notifications/set-a-reminder'],
            'monicaNotifications' => ['label' => "Monica notifications", 'url' => 'https://my.monicahq.com/docs/en/reminders-and-notifications/notification-channels'],
            'monicaSharing' => ['label' => "Monica sharing and export guide", 'url' => 'https://my.monicahq.com/docs/en/sharing-export-and-sync'],
            'monicaVcard' => ['label' => "Monica vCard guidance", 'url' => 'https://my.monicahq.com/docs/en/sharing-export-and-sync/export-a-vcard'],
            'monicaDav' => ['label' => "Monica DAV", 'url' => 'https://my.monicahq.com/docs/carddav'],
            'monicaMcp' => ['label' => "Monica MCP", 'url' => 'https://my.monicahq.com/docs/mcp'],
            'monicaApi' => ['label' => "Monica API reference", 'url' => 'https://my.monicahq.com/docs/api'],
        ],
    ],

    /**
     * The Monica vs folk comparison (route key `compareFolk`), English only.
     * Same shape as `compareDex` above.
     */
    'compareFolk' => [
        'name' => "folk",
        'title' => "Monica vs folk",
        'by' => "Written by the Monica team.",
        'verified' => "Last verified November 25, 2026.",
        'vs' => "vs",
        'intro' => "If your team needs to assign follow-ups and run a shared pipeline, folk is the better fit. If you mainly want a record of the people in your life, how they’re related and what you want to remember about them, Monica is designed around that use. Both organise contacts and notes. They give other people different ways to access and work with that information.",
        'introRefs' => ['folkPricing' => "folk plans", 'monicaPeople' => "Monica people features", 'monicaSharing' => "Monica sharing guide"],
        'toc' => "On this page",

        'fit' => [
            'title' => "Which one fits what you need?",
            'cards' => [
                [
                    'who' => "folk",
                    'title' => "Choose folk if several people will manage the same relationships",
                    'items' => [
                        "Your team needs to see who owns the next step, assign tasks and move contacts through a pipeline.",
                        "You want connected email, calendar or WhatsApp interactions, or to capture LinkedIn profiles with folkX.",
                        "Budget by user. Premium adds dedicated Deals and custom objects, sequences, workspace roles and access to the full interaction history.",
                    ],
                    'refs' => ['folkPricing' => "folk plans", 'folkTasks' => "folk tasks", 'folkIntegrations' => "folk integrations"],
                    'cta' => "Visit folk",
                    'ctaRef' => 'folkHome',
                ],
                [
                    'who' => "Monica",
                    'title' => "Choose Monica if you’re keeping a record for yourself",
                    'items' => [
                        "You want to organise friends and family, record life events and track dates and reminders.",
                        "You want to keep personal notes and possessions alongside your contacts, share selected details by link or run the software on your own server.",
                        "Vaults belong to an individual account. A recipient can read the contact details you share. That person can’t edit your record or take ownership of a task inside your vault.",
                    ],
                    'refs' => ['monicaRelationships' => "Monica relationships", 'monicaPossessions' => "Monica possessions", 'monicaSharing' => "Monica sharing guide"],
                    'cta' => "Explore Monica",
                    'ctaRef' => 'monicaHome',
                ],
            ],
        ],

        'glance' => [
            'title' => "Monica and folk at a glance",
            'what' => "What matters",
            'sources' => "Sources:",
            'rows' => [
                ["Working together", "A shared workspace with groups and pipelines, assignments and plan-dependent roles or permissions.", "Individual vaults. Contacts can be shared in read-only form through revocable links."],
                ["Follow-ups", "Tasks can be assigned, linked to records and set to repeat.", "Reminders can be one-off or recurring, including reminders tied to dates you’ve recorded."],
                ["Sales pipeline", "Standard includes pipeline views and campaigns. Premium adds Deals, custom objects and sequences.", "Contact groups, typed relationships and timelines. The documented workflows focus on keeping personal records and reminders."],
                ["Email, calendars and messaging", "Email, calendar and WhatsApp integrations. Full interaction history is listed under Premium.", "CardDAV can sync contacts in both directions. CalDAV can publish dates and reminder deadlines in read-only form."],
                ["LinkedIn", "Capture profiles using folkX, log messages with the extension or import a LinkedIn export file. folk distinguishes these workflows from automatic sync of all LinkedIn connections.", "The documented integrations do not include a LinkedIn connector."],
                ["Mobile", "Contacts by folk is available on iOS and Android. Its mobile help lists which features are supported.", "Web app usable on a phone, plus DAV for compatible contact and calendar apps where enabled."],
                ["AI and integrations", "Assistants and AI fields. folk also documents a hosted MCP connection. Its pricing lists API access under Premium.", "API and MCP for authorised external tools and assistants."],
                ["Data export", "CSV export by group view for contacts and notes. Interactions and tasks are excluded.", "Contact-level vCard and Markdown, plus an API-documented JSON export for supported vault data."],
                ["Hosting and price", "Managed service billed per user. Standard is $24 USD per user per month billed annually, and Premium is $48. The trial is 14 days without a card.", "No software licence fee when self-hosting. Managed hosting is advertised at $90 USD per year or $9 USD monthly."],
            ],
            'refs' => ['folkPricing' => "folk pricing", 'folkIntegrations' => "folk integration help", 'folkLinkedin' => "folk LinkedIn messages", 'folkMobile' => "folk mobile", 'folkMcp' => "folk MCP", 'monicaReminders' => "Monica reminders", 'monicaPricing', 'monicaDav', 'monicaMcp'],
        ],

        'scenarios' => [
            'title' => "Two ways to use these tools",
            'items' => [
                [
                    'who' => "Start with folk",
                    'title' => "Three colleagues are following up with the same partners",
                    'body' => "A colleague records the last conversation, assigns the next action and updates the partner’s stage. The rest of the team can see where that relationship stands, subject to workspace permissions and the visibility of the interaction. Start with folk if this is the work you’re trying to organise. Check the Standard pipeline against your needs and consider Premium if you need dedicated Deals or workspace roles. At the listed annual rate, three Standard seats total $864 USD per year before taxes.",
                    'refs' => ['folkTasks' => "folk tasks", 'folkPricing' => "folk pricing", 'folkProfiles' => "folk interaction visibility"],
                ],
                [
                    'who' => "Start with Monica",
                    'title' => "You’re keeping track of family details and sharing one contact",
                    'body' => "You record a family relationship and an upcoming date, then make a link with selected details for someone who needs a phone number or address. That person can open the link in a browser. The link gives them read-only access and excludes relationships, life events and reminders. Check which sections of the contact page are selected before sending it. Start with Monica if the ongoing record is for your own use and this level of sharing is enough.",
                    'refs' => ['monicaLink' => "Link two people in Monica", 'monicaShareContact' => "Share a contact", 'monicaLinkScope' => "What a contact link shows"],
                ],
            ],
        ],

        'moving' => [
            'title' => "If you’re moving between folk and Monica",
            'items' => [
                [
                    'title' => "From folk to Monica.",
                    'body' => "folk documents exports from a group view. A ZIP contains CSV files for contacts and notes for that view, with the displayed columns and filters. The export excludes interactions and tasks, among other items. Try a sample with a compatible address book if you want to bring basic contacts into Monica through CardDAV. Plan separately for assignments, history and deal stages you need to retain.",
                    'refs' => ['folkExport' => "folk export guide", 'monicaVcard' => "Monica vCard and import help", 'monicaDav'],
                ],
                [
                    'title' => "From Monica to folk.",
                    'body' => "Monica offers vCard and Markdown contact exports and documents JSON exports through its API. folk accepts CSV imports. A conversion or manual step may be needed, especially for custom fields. Decide how you’ll represent family relationships and life events, and which personal notes belong in a team workspace.",
                    'refs' => ['monicaSharing', 'monicaApi', 'folkPricing' => "folk pricing and CSV features"],
                ],
            ],
            'note' => "In the version of Monica’s code we reviewed, the JSON export includes records such as contacts, relationships, life events and reminders. It excludes possessions and the separate notes and lists in Knowledge. If you use those areas, check how you’ll keep or transfer that information before switching.",
            'noteRefs' => ['monicaSharing', 'monicaApi'],
        ],

        'questions' => [
            'title' => "Questions worth answering before you choose",
            'items' => [
                [
                    'q' => "Can I run a shared pipeline in Monica?",
                    'a' => "Monica’s documented sharing flow lets a recipient read selected information about a contact. If teammates need to change records, assign next steps and move deals through a pipeline, folk is the better fit.",
                    'refs' => ['monicaShareContact' => "Monica contact sharing", 'folkPricing' => "folk pricing"],
                ],
                [
                    'q' => "Does folk automatically sync my LinkedIn network?",
                    'a' => "folk documents three workflows with different scope. You can capture a profile with folkX, log a LinkedIn conversation through the extension, or export your LinkedIn connections and import the file. Its integration FAQ describes the limits of automatic syncing.",
                    'refs' => ['folkIntegrations' => "folk integrations", 'folkLinkedin' => "Track LinkedIn interactions"],
                ],
                [
                    'q' => "Will I get the whole folk workspace when I export?",
                    'a' => "folk’s help describes export by group view. The fields and filters in that view shape the output. The guide lists exclusions, including tasks and interactions. If exporting a workspace matters to you, test a small group with the kinds of records you need before relying on the export.",
                    'refs' => ['folkExport' => "folk export guide"],
                ],
            ],
        ],

        'method' => [
            'title' => "How we checked this comparison",
            'body' => "The Monica team wrote this comparison using folk’s public pricing and help centre, and Monica’s public documentation and code. Prices are in USD before applicable taxes. Paid workspace features, permissions and full migrations weren’t tested with a signed-in account.",
        ],

        'refs' => [
            'folkHome' => ['label' => "folk", 'url' => 'https://www.folk.app/'],
            'folkPricing' => ['label' => "folk pricing", 'url' => 'https://www.folk.app/pricing'],
            'folkTasks' => ['label' => "folk tasks", 'url' => 'https://help.folk.app/en/articles/15869200-tasks'],
            'folkIntegrations' => ['label' => "folk integrations", 'url' => 'https://help.folk.app/en/articles/8170484-faq-sources-integrations'],
            'folkLinkedin' => ['label' => "folk LinkedIn messages", 'url' => 'https://help.folk.app/en/articles/7177488-track-linkedin-interactions'],
            'folkMobile' => ['label' => "folk mobile", 'url' => 'https://help.folk.app/en/articles/15178507-download-the-folk-mobile-app'],
            'folkMcp' => ['label' => "folk MCP", 'url' => 'https://help.folk.app/en/articles/16760382-mcp-connect-folk-to-other-mcps'],
            'folkProfiles' => ['label' => "folk interaction visibility", 'url' => 'https://help.folk.app/en/articles/15179426-people-company-profiles-on-mobile'],
            'folkExport' => ['label' => "folk export guide", 'url' => 'https://help.folk.app/en/articles/5007388-export-data'],
            'monicaHome' => ['label' => "Monica", 'page' => 'home'],
            'monicaPricing' => ['label' => "Monica pricing", 'page' => 'pricing'],
            'monicaPeople' => ['label' => "Monica people features", 'page' => 'people'],
            'monicaPossessions' => ['label' => "Monica possessions", 'page' => 'possessions'],
            'monicaRelationships' => ['label' => "Monica relationships", 'url' => 'https://my.monicahq.com/docs/en/relationships-and-life-events'],
            'monicaReminders' => ['label' => "Monica reminders", 'url' => 'https://my.monicahq.com/docs/en/reminders-and-notifications/set-a-reminder'],
            'monicaLink' => ['label' => "Link two people in Monica", 'url' => 'https://my.monicahq.com/docs/en/relationships-and-life-events/link-two-people'],
            'monicaSharing' => ['label' => "Monica sharing and export guide", 'url' => 'https://my.monicahq.com/docs/en/sharing-export-and-sync'],
            'monicaShareContact' => ['label' => "Share a contact", 'url' => 'https://my.monicahq.com/docs/en/sharing-export-and-sync/share-a-contact'],
            'monicaLinkScope' => ['label' => "What a contact link shows", 'url' => 'https://my.monicahq.com/docs/en/sharing-export-and-sync/what-a-link-shows'],
            'monicaVcard' => ['label' => "Monica vCard and import help", 'url' => 'https://my.monicahq.com/docs/en/sharing-export-and-sync/export-a-vcard'],
            'monicaDav' => ['label' => "Monica DAV", 'url' => 'https://my.monicahq.com/docs/carddav'],
            'monicaMcp' => ['label' => "Monica MCP", 'url' => 'https://my.monicahq.com/docs/mcp'],
            'monicaApi' => ['label' => "Monica API reference", 'url' => 'https://my.monicahq.com/docs/api'],
        ],
    ],

    /**
     * The Monica vs Mesh comparison (route key `compareMesh`), English only.
     * Same shape as `compareDex` above.
     */
    'changes' => [
        'eyebrow' => "Website changelog",
        'title' => "Changes to this website",
        'lede' => "Every change made to monicahq.com, newest first. Changes to the application itself are in the :link.",
        'productChangelog' => "product changelog",
        'pages' => "Pages affected:",
        'allPages' => "Every page",
        'utc' => "Times are in UTC.",
        'note' => "Entries are written in English.",
    ],

    'compareMesh' => [
        'name' => "Mesh",
        'title' => "Monica vs Mesh (formerly Clay)",
        'by' => "Written by the Monica team.",
        'verified' => "Last verified November 25, 2026.",
        'vs' => "vs",
        'intro' => "Clay.earth, the personal CRM, became Mesh in March 2026. Mesh brings contacts together from the accounts you connect and helps keep their profiles up to date. Monica gives you structured records for people, family relationships, possessions and notes, with the option to run it on your own server. Clay.com is a separate service for sales and marketing data.",
        'introRefs' => ['meshRename' => "Mesh’s announcement", 'clayCom' => "Clay.com"],
        'toc' => "On this page",

        'fit' => [
            'title' => "Which one fits what you need?",
            'cards' => [
                [
                    'who' => "Mesh",
                    'title' => "Choose Mesh if you want a contact list that builds itself",
                    'items' => [
                        "You want to bring together people from email, calendars and supported social accounts, with updates when contacts change jobs or move.",
                        "You want a native mobile app or a hosted free plan. Mesh Personal covers up to 1,000 contacts and requires a card.",
                        "Some profile information supplied by Mesh is excluded from its CSV export.",
                    ],
                    'refs' => ['meshPricing' => "Mesh plans", 'meshApps' => "Mesh apps", 'meshExport' => "Mesh export guide"],
                    'cta' => "Visit Mesh",
                    'ctaRef' => 'meshHome',
                ],
                [
                    'who' => "Monica",
                    'title' => "Choose Monica if you want to keep a more detailed personal record",
                    'items' => [
                        "You want to record how people are related, set reminders and keep notes about events you took part in together.",
                        "You want to organise possessions and notes alongside your contacts, or run the software on your own server.",
                        "You’ll enter or sync the details you want to keep. Monica’s documented integrations don’t include a LinkedIn or inbox connector that collects those details for you.",
                    ],
                    'refs' => ['monicaRelationships' => "Monica relationships", 'monicaPossessions' => "Monica possessions", 'monicaDav' => "Monica sync guide"],
                    'cta' => "Explore Monica",
                    'ctaRef' => 'monicaHome',
                ],
            ],
        ],

        'glance' => [
            'title' => "Monica and Mesh at a glance",
            'what' => "What matters",
            'sources' => "Sources:",
            'rows' => [
                ["Where contacts come from", "Imports people from connected sources such as email, calendars, LinkedIn and other supported services. Mesh can enrich their profiles.", "Add people directly or use a compatible CardDAV address book for two-way contact sync where enabled."],
                ["LinkedIn", "An integration can import contacts and refresh profiles. The help centre describes device-specific limits.", "You can record profile details yourself. The documented integrations do not include a LinkedIn connector."],
                ["Dates and follow-ups", "Birthday notifications, reminders and prompts to reconnect.", "Birthdays and recurring reminders. CalDAV can show dates and reminder deadlines in compatible apps in read-only mode where enabled."],
                ["Relationships and history", "Notes, contact timelines, groups and network updates. Mesh also offers a network visualisation on Vision Pro.", "Typed relationships, a family view around a contact, and life events that can appear on several contact timelines."],
                ["Mobile and desktop", "iOS, Android, macOS and Windows apps, plus a web app.", "Web app usable on a phone. Compatible phone and desktop apps can display synced contacts and dates through DAV."],
                ["AI", "Mesh offers Nexus and a connection for external assistants via MCP.", "Monica can connect to an authorised external assistant via MCP. Its documented workflows use the connected assistant for model responses."],
                ["Working with other people", "A paid Team plan supports a shared workspace.", "Individual vaults. You can share selected details of a contact through a revocable, read-only link."],
                ["Hosting", "Managed service.", "Self-hosted software under AGPL-3.0 and a managed offering advertised by Monica."],
                ["Data export", "CSV for data you put into Mesh, with some licensed information excluded.", "Contact-level vCard and Markdown, plus an API-documented JSON export for supported vault data."],
                ["Advertised entry price", "Personal is free for up to 1,000 contacts, with a card required. Pro is $120 USD per year or $20 USD monthly.", "No software licence fee when self-hosting. Managed hosting is advertised at $90 USD per year or $9 USD monthly."],
            ],
            'refs' => ['meshSetup' => "Mesh setup guide", 'meshRefresh' => "Mesh LinkedIn help", 'meshPricing' => "Mesh plans", 'meshApps' => "Mesh apps", 'meshVision' => "Mesh Vision Pro", 'meshMcp' => "Mesh MCP", 'monicaDav' => "Monica sync guide", 'monicaSharing' => "Monica sharing guide", 'monicaMcp' => "Monica MCP guide", 'monicaPricing' => "Monica pricing"],
        ],

        'scenarios' => [
            'title' => "Two ways to use these tools",
            'items' => [
                [
                    'who' => "Start with Mesh",
                    'title' => "You want to know when people in your professional network change jobs",
                    'body' => "You’ve met people across several roles and events, and many are already in your inbox or on LinkedIn. In Mesh, you connect the sources you’re comfortable sharing, review the profiles it builds and use updates or reminders to decide who to contact. Mesh is the better fit if keeping a network current with less manual work is the reason you’re switching. Check what each connection imports. Mesh documents that deleting a contact in an external source leaves the Mesh record in place.",
                    'refs' => ['meshSetup' => "Mesh setup guide", 'meshDelete' => "What happens after deletion at the source"],
                ],
                [
                    'who' => "Start with Monica",
                    'title' => "You want one place for the details you choose to remember",
                    'body' => "You want to record how two people are related, remember an important date and keep a note from a gathering that appears on each participant’s timeline. In Monica, you create or sync the people, add the relationships and record the event. You can keep items you own and general notes in the same application. Monica fits if those records are the point of the tool and you’re comfortable adding the context yourself.",
                    'refs' => ['monicaLink' => "Link two people in Monica", 'monicaTimeline' => "How the timeline works", 'monicaKnowledge' => "Monica knowledge features"],
                ],
            ],
        ],

        'moving' => [
            'title' => "If you’re moving between Mesh and Monica",
            'items' => [
                [
                    'title' => "From Mesh to Monica.",
                    'body' => "Mesh can send you a CSV export. It includes data you put into Mesh and excludes certain licensed fields. Monica documents contact sync through CardDAV, and its transfer flow uses supported Monica JSON formats. Test a small sample in a compatible address book and check what reaches Monica. Verify notes, groups and relationships individually before moving the rest.",
                    'refs' => ['meshExport' => "Mesh export guide", 'monicaVcard' => "Monica vCard and import guidance", 'monicaDav' => "Monica sync guide"],
                ],
                [
                    'title' => "From Monica to Mesh.",
                    'body' => "Mesh Pro supports CSV imports. Monica provides contact exports in vCard and Markdown, and documents a JSON export through its API. These formats may require conversion or manual copying before they can be imported into Mesh. Check birthdays, custom fields and notes on a few contacts first. Keep a separate copy of information such as family links, life events or possessions that you need to retain.",
                    'refs' => ['monicaSharing', 'monicaApi', 'meshImport' => "Mesh CSV import"],
                ],
            ],
            'note' => "In the version of Monica’s code we reviewed, the JSON export includes records such as contacts, relationships, life events and reminders. It excludes possessions and the separate notes and lists in Knowledge. If you use those areas, check how you’ll keep or transfer that information before switching.",
            'noteRefs' => ['monicaSharing', 'monicaApi'],
        ],

        'questions' => [
            'title' => "Questions worth answering before you choose",
            'items' => [
                [
                    'q' => "Can I try Mesh without paying?",
                    'a' => "Mesh advertises a free Personal plan for up to 1,000 contacts and requires a payment card. Its help centre says signup starts on a Pro trial and describes how to downgrade to Personal. Check that selection when signing up.",
                    'refs' => ['meshPlans' => "Mesh plans and trial terms"],
                ],
                [
                    'q' => "Can Mesh or Monica keep my phone contacts up to date?",
                    'a' => "Mesh offers iOS and Android apps and imports contacts from supported sources. Monica documents two-way CardDAV for compatible address-book apps. Changes, including deletions, can travel in both directions with Monica’s CardDAV. Its CalDAV dates and reminder deadlines are read-only.",
                    'refs' => ['meshApps' => "Mesh apps", 'monicaDav' => "Monica sync guide"],
                ],
                [
                    'q' => "What does self-hosting change?",
                    'a' => "With Monica you can choose where to run the software. You handle updates, backups and server access. If you connect an external service or assistant, the data it receives depends on the access you grant. For Mesh, review the information each connected account makes available and which data the service can export.",
                    'refs' => ['monicaSelf' => "Monica self-hosting", 'monicaPrivacy' => "Monica privacy guide", 'meshPrivacy' => "Mesh security and privacy"],
                ],
            ],
        ],

        'method' => [
            'title' => "How we checked this comparison",
            'body' => "The Monica team wrote this comparison using Mesh’s public pricing, help centre and product documentation, and Monica’s public documentation and code. Prices are in USD before applicable taxes. Paid Mesh features and full migrations weren’t tested with a signed-in account. Plan limits, signup availability and the scope of an export can change.",
        ],

        'refs' => [
            'meshHome' => ['label' => "Mesh", 'url' => 'https://me.sh/'],
            'meshRename' => ['label' => "Mesh’s announcement", 'url' => 'https://me.sh/stories/mesh'],
            'meshPricing' => ['label' => "Mesh plans", 'url' => 'https://me.sh/pricing'],
            'meshApps' => ['label' => "Mesh apps", 'url' => 'https://me.sh/start'],
            'meshSetup' => ['label' => "Mesh setup guide", 'url' => 'https://library.me.sh/knowledge-base/getting-started/'],
            'meshRefresh' => ['label' => "Mesh LinkedIn help", 'url' => 'https://library.me.sh/knowledge-base/editing-a-contact/'],
            'meshDelete' => ['label' => "Mesh deletion", 'url' => 'https://library.me.sh/knowledge-base/what-happens-when-i-delete-a-contact-outside-of-mesh/'],
            'meshMcp' => ['label' => "Mesh MCP", 'url' => 'https://github.com/mesh/mesh-mcp'],
            'meshVision' => ['label' => "Mesh Vision Pro", 'url' => 'https://me.sh/apple-vision-pro'],
            'meshExport' => ['label' => "Mesh export guide", 'url' => 'https://library.me.sh/knowledge-base/export-to-csv/'],
            'meshImport' => ['label' => "Mesh CSV import", 'url' => 'https://library.me.sh/knowledge-base/csv-import/'],
            'meshPlans' => ['label' => "Mesh plans", 'url' => 'https://library.me.sh/knowledge-base/subscription-plans/'],
            'meshPrivacy' => ['label' => "Mesh security and privacy", 'url' => 'https://library.me.sh/knowledge-base/security-and-privacy/'],
            'clayCom' => ['label' => "Clay.com", 'url' => 'https://www.clay.com/'],
            'monicaHome' => ['label' => "Monica", 'page' => 'home'],
            'monicaPricing' => ['label' => "Monica pricing", 'page' => 'pricing'],
            'monicaPossessions' => ['label' => "Monica possessions", 'page' => 'possessions'],
            'monicaSelf' => ['label' => "Monica self-hosting", 'handbook' => 'self-hosting'],
            'monicaRelationships' => ['label' => "Monica relationships", 'url' => 'https://my.monicahq.com/docs/en/relationships-and-life-events'],
            'monicaLink' => ['label' => "Link two people in Monica", 'url' => 'https://my.monicahq.com/docs/en/relationships-and-life-events/link-two-people'],
            'monicaTimeline' => ['label' => "How the timeline works", 'url' => 'https://my.monicahq.com/docs/en/relationships-and-life-events/the-timeline'],
            'monicaKnowledge' => ['label' => "Monica knowledge features", 'url' => 'https://my.monicahq.com/docs/en/knowledge'],
            'monicaSharing' => ['label' => "Monica sharing and export guide", 'url' => 'https://my.monicahq.com/docs/en/sharing-export-and-sync'],
            'monicaVcard' => ['label' => "Monica vCard and import guidance", 'url' => 'https://my.monicahq.com/docs/en/sharing-export-and-sync/export-a-vcard'],
            'monicaDav' => ['label' => "Monica sync guide", 'url' => 'https://my.monicahq.com/docs/carddav'],
            'monicaMcp' => ['label' => "Monica MCP guide", 'url' => 'https://my.monicahq.com/docs/mcp'],
            'monicaApi' => ['label' => "Monica API reference", 'url' => 'https://my.monicahq.com/docs/api'],
            'monicaPrivacy' => ['label' => "Monica privacy guide", 'url' => 'https://my.monicahq.com/docs/en/your-account-and-security/privacy'],
        ],
    ],

    /**
     * The sales page (route key `sales`), about the sales team Monica does
     * not have. The homepage's "Contact sales" button lands here.
     *
     * Every `art` is the alt text of one of the page's illustrations: the
     * three members of the team, and the panda building software in `why`.
     *
     * A link in the copy is a `:placeholder` plus a label and a destination:
     * `page` is a route key, `external` a key of `links` in config.php.
     */
    'sales' => [
        'hero' => [
            'eyebrow' => "Sales",
            'title' => "Our sales team is looking forward to never contacting you.",
            'lede' => "No sales representatives. No discovery calls. No quarterly targets. No one named Brad asking if you have 15 minutes next Tuesday.",
            'aside' => "We’re just here to build software.",
            'cta' => "Don’t contact sales",
        ],

        'team' => [
            'title' => "Our world-class sales team",
            'lede' => "Meet the people responsible for our commercial success.",
            'members' => [
                ['role' => "Head of sales", 'description' => "Currently unavailable. Permanently.", 'art' => "A panda asleep in an office chair"],
                ['role' => "Account executive", 'description' => "Focused on bamboo acquisition.", 'art' => "A panda peacefully eating bamboo"],
                ['role' => "Business development", 'description' => "Developing absolutely nothing.", 'art' => "A young panda lying in the grass"],
            ],
            'note' => "None of them are on LinkedIn.",
        ],

        'process' => [
            'title' => "Our carefully designed sales process",
            'lede' => "We’ve spent years perfecting our frictionless, human-centric, zero-touch sales methodology.",
            'steps' => [
                ['stage' => "Discovery", 'description' => "You discover Monica. We don’t discover you."],
                ['stage' => "Qualification", 'description' => "You decide whether Monica is useful to you. We have no opinion on your budget."],
                ['stage' => "Product demonstration", 'description' => "You :link yourself. Revolutionary, we know.", 'link' => ['label' => "try the product", 'external' => "getStarted"]],
                ['stage' => "Negotiation", 'description' => "There is nothing to negotiate. Our :link are on the website.", 'link' => ['label' => "prices", 'page' => "pricing"]],
                ['stage' => "Closing", 'description' => "You close your browser tab. Or you don’t."],
                ['stage' => "Follow-up", 'description' => "There isn’t one."],
            ],
            'note' => "Our entire sales process is designed to take place without our involvement.",
        ],

        'numbers' => [
            'title' => "Our performance in numbers",
            'lede' => "We’re incredibly proud of what our sales department has accomplished.",
            'kpis' => [
                "Cold calls made",
                "Sales meetings booked",
                "Sales representatives",
                "Unsolicited LinkedIn messages",
                "Sales commissions paid",
                "Sales presentations",
            ],
            'chartTitle' => "Annual sales activity",
            'chartRange' => "Q1 to Q4",
            'quarters' => ["Q1", "Q2", "Q3", "Q4"],
            'chartDescription' => "Line chart of sales activity for each quarter of the year. All four values are zero, so the line stays flat along the bottom of the chart.",
            'chartCaption' => "Consistently meeting our targets, quarter after quarter.",
            'note' => "We expect similar results next year.",
        ],

        'why' => [
            'title' => "Good software shouldn’t need a salesperson.",
            'paragraphs' => [
                "Monica is an independent, open-source project. We build software because we enjoy building it, and because we believe people deserve better tools to document their lives.",
                "We don’t want to convince you to use Monica. We want to make Monica good enough that you choose to use it.",
                "You can :explore, read our :docs, inspect our :source, :selfHost, or use our :hosted.",
                "The decision is yours. It always will be.",
            ],
            'explore' => "explore the product",
            'docs' => "documentation",
            'source' => "source code",
            'selfHost' => "host it yourself",
            'hosted' => "hosted version",
            'art' => "A panda quietly building software, with a laptop, books and a cup of tea",
            'closing' => "We’d rather spend our time improving Monica than convincing you to buy it.",
        ],

        'faq' => [
            'title' => "Frequently asked sales questions",
            'items' => [
                [
                    'q' => "Can I book a demo?",
                    'a' => "No, but you can :link at your own pace. Nobody will watch you do it.",
                    'link' => ['label' => "explore Monica", 'page' => "home"],
                ],
                ['q' => "Can I speak to an account executive?", 'a' => "We would need to hire one first. That is not currently on our roadmap."],
                [
                    'q' => "Do you offer custom enterprise pricing?",
                    'a' => "Our :link is already public. We thought that was easier.",
                    'link' => ['label' => "pricing", 'page' => "pricing"],
                ],
                ['q' => "Will someone follow up with me?", 'a' => "Not a chance."],
                [
                    'q' => "Can I self-host Monica without paying you?",
                    'a' => "Absolutely. We actively encourage it. Our sales department is understandably devastated.",
                    'link' => ['label' => "Self-hosting instructions", 'external' => "selfHostingGuide"],
                ],
                [
                    'q' => "How can I support Monica financially?",
                    'a' => "Use our :hosted, :sponsor, or :contribute. We appreciate it, but it’s entirely optional.",
                    'links' => [
                        'hosted' => ['label' => "hosted version", 'page' => "pricing"],
                        'sponsor' => ['label' => "sponsor the project", 'external' => "sponsor"],
                        'contribute' => ['label' => "contribute to it", 'page' => "contribute"],
                    ],
                ],
                ['q' => "Are you hiring salespeople?", 'a' => "Please don’t send us your résumé."],
            ],
        ],

        'meeting' => [
            'title' => "Let’s not talk.",
            'lede' => "Our sales team has cleared its entire calendar for absolutely no one.",
            'fields' => [
                ['label' => "Full name", 'placeholder' => "None of our business"],
                ['label' => "Work email", 'placeholder' => "We don’t need it"],
                ['label' => "Company size", 'placeholder' => "Irrelevant"],
                ['label' => "Annual budget", 'placeholder' => "Keep it to yourself"],
            ],
            'privacy' => "Your information is safe with us because we never collected it.",
            'button' => "Don’t book a meeting",
            'doneTitle' => "Congratulations.",
            'done' => [
                "Your meeting has successfully not been scheduled.",
                "You will not receive a confirmation email.",
            ],
        ],

        'closing' => [
            'title' => "Still interested in Monica?",
            'lede' => "That’s wonderful. You don’t need our permission.",
            'explore' => "Explore Monica",
            'source' => "View source code",
            'selfHost' => "Self-host Monica",
            'credit' => "No salespeople were employed in the making of this page.",
        ],
    ],

    // The free vCard to CSV converter (route key `vcardToCsv`). `converter`
    // is handed to the page's script whole, through one json_encode: an
    // entry with `one` and `other` is a plural, chosen with Intl.PluralRules,
    // and `:name` placeholders are filled in by the script. The CSV's own
    // column headers are not here: they stay English in every language,
    // because that is what spreadsheets and the import screens expect.
    'vcardToCsv' => [
        'hero' => [
            'eyebrow' => "Free tool",
            'title' => "Free vCard to CSV converter",
            'lede' => "Convert your VCF files into spreadsheets or contact lists. Free, private, and entirely on your device.",
            'chips' => [
                ['icon' => 'lock', 'label' => "Nothing is uploaded"],
                ['icon' => 'profile', 'label' => "No account needed"],
                ['icon' => 'layers', 'label' => "vCard 2.1, 3.0 and 4.0"],
            ],
        ],
        'noscript' => "The converter needs JavaScript to read your files on your device. Everything below explains how it works.",
        'converter' => [
            'heading' => "Converter",
            'choose' => "Choose vCard files",
            'drop' => [
                'title' => "Drag and drop your vCard files here",
                'over' => "Drop to add your files",
                'or' => "or choose them from your device",
                'browse' => "Browse files",
                'supports' => "Supports .vcf and .vcard files, up to 50 files and 50 MB in total",
            ],
            'private' => "Your contacts never leave your device.",
            'sample' => [
                'before' => "No file to hand?",
                'action' => "Try it with a sample file",
                'name' => "sample-contacts.vcf",
                'failed' => "The sample file could not be loaded. Check your connection and try again.",
            ],
            'reading' => [
                'title' => "Reading your contacts",
                'opening' => "Opening :name",
                'progress' => ['one' => ":name, :count contact so far", 'other' => ":name, :count contacts so far"],
                'bar' => "Conversion progress",
                'cancel' => "Cancel",
            ],
            'files' => [
                'title' => "Your files",
                'summary' => ":files, :contacts ready",
                'fileCount' => ['one' => ":count file", 'other' => ":count files"],
                'add' => "Add files",
                'clear' => "Clear all",
                'remove' => "Remove :name",
                'versions' => "vCard :versions",
                'contacts' => ['one' => ":count contact", 'other' => ":count contacts"],
                'failed' => "Could not be read",
                'skipped' => ['one' => ":count skipped", 'other' => ":count skipped"],
                'notes' => ['one' => ":count note", 'other' => ":count notes"],
            ],
            'issues' => [
                'none' => "No contacts could be read",
                'noneBody' => "Check that the file was exported as a vCard (.vcf), then add it again. Other files you add will still be converted.",
                'skipped' => ['one' => ":count contact could not be read. You can still download the others.", 'other' => ":count contacts could not be read. You can still download the others."],
                'skippedBody' => "The details list each card that was skipped and why.",
                'notes' => ['one' => "Ready, with :count note", 'other' => "Ready, with :count notes"],
                'notesBody' => "A CSV file cannot hold photos, and fields without a column are left out. The details say which, card by card.",
                'show' => "Show details",
                'hide' => "Hide details",
                'caption' => "Issues found while reading your files",
                'result' => "Result",
                'file' => "File",
                'record' => "Card",
                'property' => "Field",
                'what' => "What happened",
                'error' => "Skipped",
                'warning' => "Note",
                'more' => "The first :shown of :total issues are listed.",
                'messages' => [
                    'file-not-vcard' => "This file holds no vCard. Check that it was exported as .vcf.",
                    'file-too-large' => "Adding this file would go over 50 MB in total, so it was not read.",
                    'too-many-files' => "Only 50 files can be converted at once, so this one was not read.",
                    'too-many-contacts' => "Only the first 50,000 contacts are converted. This card and the ones after it were left out.",
                    'card-unterminated' => "This card has no END:VCARD line. Everything it held was kept.",
                    'card-empty' => "This card holds nothing that can be exported, so it was skipped.",
                    'line-unreadable' => "A line of this card could not be read and was left out.",
                    'encoding-assumed' => "The file does not say how its text is encoded, so Windows Western was assumed. Check accented letters in the preview.",
                    'charset-unsupported' => "A value uses a character set this browser cannot read. It was read with the file’s own encoding.",
                    'photo-skipped' => "A CSV file cannot hold images, so this one was left out.",
                    'property-unmapped' => "This field has no column in the CSV, so it was left out.",
                    'date-unreadable' => "This date could not be understood, so it was left out.",
                    'version-missing' => "This card does not say which vCard version it uses, so it was read as vCard 3.0.",
                ],
            ],
            'format' => [
                'legend' => "Export format",
                'standard' => ['label' => "Standard CSV", 'description' => "For Excel, Google Sheets, Numbers and any app that reads CSV. You choose the columns."],
                'google' => ['label' => "Google Contacts", 'description' => "The columns Google Contacts expects when you import a file."],
                'outlook' => ['label' => "Microsoft Outlook", 'description' => "The columns Outlook expects when you import a file."],
            ],
            'options' => [
                'title' => "CSV options",
                'delimiter' => "CSV delimiter",
                'comma' => "Comma",
                'semicolon' => "Semicolon",
                'delimiterHelp' => "Choose semicolon if Excel puts everything in one column.",
                'bom' => "UTF-8 BOM (Excel compatibility)",
                'columns' => "Choose columns",
                'columnCount' => ":selected of :total fields",
                'columnsHelp' => "Columns keep a fixed order. Repeated values get numbered columns.",
                'all' => "Select all",
                'reset' => "Reset defaults",
                'none' => "Select none",
            ],
            'groups' => [
                'name' => "Name",
                'contact' => "Contact",
                'work' => "Work",
                'dates' => "Dates",
                'places' => "Places",
                'other' => "Other",
            ],
            'fields' => [
                'firstName' => "First name",
                'lastName' => "Last name",
                'additionalNames' => "Middle name",
                'prefix' => "Prefix",
                'suffix' => "Suffix",
                'fullName' => "Full name",
                'nickname' => "Nickname",
                'emails' => "Email addresses",
                'phones' => "Phone numbers",
                'urls' => "Websites",
                'company' => "Company",
                'department' => "Department",
                'title' => "Job title",
                'role' => "Role",
                'birthday' => "Birthday",
                'anniversary' => "Anniversary",
                'addresses' => "Postal addresses",
                'notes' => "Notes",
                'categories' => "Categories",
                'uid' => "Unique identifier",
            ],
            'preset' => [
                'google' => "Google Contacts reads its own column names, separated by commas, in UTF-8. These options are fixed so that the import works.",
                'outlook' => "Outlook reads its own English column names, separated by commas, in UTF-8. These options are fixed so that the import works. Import it with Outlook set to English.",
                'dropped' => ['one' => ":count contact has values :format cannot hold", 'other' => ":count contacts have values :format cannot hold"],
                'droppedBody' => [
                    'google' => "A second job title, and dates with a year but no day, will not be in this file. Standard CSV keeps all of them.",
                    'outlook' => "Extra email addresses, phone numbers, addresses and websites, and nicknames, will not be in this file. Standard CSV keeps all of them.",
                ],
                'useStandard' => "Use Standard CSV instead",
            ],
            'preview' => [
                'title' => "Preview",
                'showing' => ['one' => "Previewing :shown of :count contact", 'other' => "Previewing :shown of :count contacts"],
                'matching' => ['one' => ":count contact matches in the preview. Every contact will be exported.", 'other' => ":count contacts match in the preview. Every contact will be exported."],
                'search' => "Search the preview",
                'placeholder' => "Name, email or phone",
                'searchHelp' => "Search only filters this preview. Your CSV includes every contact.",
                'region' => "Preview table, scrolls sideways",
                'empty' => "Empty",
                'noMatches' => "No contact in the preview matches “:query”.",
                'emptyNote' => "Empty values appear as — here and stay empty in your file.",
                'previous' => "Previous",
                'next' => "Next",
                'page' => "Page :page of :pages",
            ],
            'download' => [
                'button' => ['one' => "Download CSV, :count contact", 'other' => "Download CSV, :count contacts"],
                'nothing' => "Nothing to download",
                'noFields' => "Choose at least one column",
                'columns' => ['one' => ":count column", 'other' => ":count columns"],
                'comma' => "comma separated",
                'semicolon' => "semicolon separated",
                'utf8' => "UTF-8",
                'utf8Bom' => "UTF-8 with BOM",
                'preset' => ":format format",
                'tooManyColumns' => "This file would need :count columns, more than the 500 it can hold. Choose fewer columns, or export to Google Contacts or Outlook.",
                'failed' => "Something went wrong while converting. Your files were not changed. Start over and try again.",
                'memory' => "This browser ran out of memory. Try fewer files at once.",
            ],
            'done' => [
                'title' => "Your CSV is ready",
                'meta' => ":filename, :contacts, :columns. Check your downloads folder.",
                'again' => "Download again",
                'over' => "Start over",
                'cta' => "Your contacts deserve more than a spreadsheet.",
                'ctaBody' => "Remember birthdays, stay in touch, and keep track of the people who matter to you with Monica.",
                'ctaLink' => "Discover Monica",
            ],
            'live' => [
                'reading' => "Reading your files",
                'ready' => ['one' => ":count contact is ready to export", 'other' => ":count contacts are ready to export"],
                'cancelled' => "Conversion cancelled. No file was kept.",
                'cleared' => "All files removed",
                'removed' => ":name removed",
                'downloaded' => "Your CSV was downloaded",
            ],
        ],
        'how' => [
            'eyebrow' => "How it works",
            'title' => "From a contact file to a spreadsheet in three steps",
            'steps' => [
                ['title' => "Add your vCard files", 'body' => "Drop one file or several, exported from your phone, iCloud, Google Contacts or Outlook."],
                ['title' => "Choose where they are going", 'body' => "A spreadsheet, Google Contacts or Outlook. Pick the columns you need and check the preview."],
                ['title' => "Download your CSV", 'body' => "Every phone number, email address and postal address keeps its label, in its own column."],
            ],
            'file' => "iCloud export.vcf",
            'fileMeta' => "241 contacts, vCard 3.0",
        ],
        'formats' => [
            'eyebrow' => "Supported formats",
            'title' => "One card becomes one row",
            'body' => "Each contact in your vCard file turns into a row. Names, emails, phone numbers and addresses are split into columns you can sort and filter.",
            'cardCaption' => "vCard 3.0",
            'csvCaption' => "1 row, 10 columns",
            'tableCaption' => "The same contact as CSV columns",
            'versions' => [
                'title' => "vCard versions",
                'items' => [
                    ['version' => "2.1", 'label' => "Older phones and Outlook"],
                    ['version' => "3.0", 'label' => "Apple Contacts, iCloud, Google"],
                    ['version' => "4.0", 'label' => "CardDAV servers and newer apps"],
                ],
                'mixed' => "Files that mix versions work too.",
            ],
            'from' => [
                'title' => "Where your file can come from",
                'items' => ["iPhone, Apple Contacts and iCloud", "Google Contacts and Android", "Microsoft Outlook and Thunderbird", "Samsung phones and CardDAV servers"],
            ],
            'to' => [
                'title' => "Where your CSV can go",
                'items' => ["Excel, Google Sheets and Numbers", "Google Contacts import", "Microsoft Outlook import", "Any app that reads CSV"],
            ],
        ],
        'privacy' => [
            'title' => "Your contacts never leave your device.",
            'body' => "An address book holds other people’s phone numbers, addresses and birthdays. This converter reads your files inside your browser, so none of it is sent anywhere.",
            'points' => [
                ['title' => "Converted in your browser", 'body' => "Your files are read by this page, on your computer or phone. They are not uploaded to Monica or to anyone else."],
                ['title' => "Nothing is kept", 'body' => "Contacts are held in the page while you work, and cleared when you start over or close the tab. Your original files are not changed."],
                ['title' => "No account, no limits behind a sign-up", 'body' => "The converter is free. You never need to give an email address to download your file."],
            ],
        ],
        'faq' => [
            'title' => "Questions people ask",
            'items' => [
                ['q' => "What is a vCard file?", 'a' => "A vCard is a plain text file, ending in .vcf or .vcard, that stores contact details: names, phone numbers, email addresses, postal addresses, birthdays and notes. Apple Contacts, iCloud, Google Contacts, Android and Outlook can all export one."],
                ['q' => "How do I convert VCF to CSV?", 'a' => "Add your files to the converter at the top of this page, choose an export format, check the preview, then download. There is nothing to install and no account to create."],
                ['q' => "Can I open the result in Excel?", 'a' => "Yes. Standard CSV includes a UTF-8 byte order mark by default, so Excel shows accented and non-Latin names correctly. If Excel puts everything in one column, choose the semicolon delimiter, which many European versions of Excel expect."],
                ['q' => "Can I convert multiple files at once?", 'a' => "Yes. Add up to 50 files, 50 MB in total. Contacts keep the order they had in your files, and duplicates are kept as they are."],
                ['q' => "Which vCard versions are supported?", 'a' => "vCard 2.1, 3.0 and 4.0, including batches that mix versions."],
                ['q' => "Are my contacts uploaded?", 'a' => "No. The conversion runs in your browser. Your files are not sent to Monica or anywhere else, and nothing is stored after you start over or close the page."],
                ['q' => "What happens to photos and custom fields?", 'a' => "A CSV file cannot hold images, so photos are left out. Custom fields that do not match a column are listed in the details before you download, so you know exactly what was not exported."],
                ['q' => "Can I import the result into Google Contacts or Outlook?", 'a' => "Choose Google Contacts or Microsoft Outlook as the export format. Each uses the column headers that application expects. Outlook keeps fewer values per contact than a vCard can hold; when that affects your contacts, you are told before you download."],
                ['q' => "Why are there multiple phone columns?", 'a' => "A contact can have several phone numbers. Standard CSV gives each one its own numbered column, Phone 1, Phone 2 and so on, with its label next to it, so nothing is merged or lost."],
                ['q' => "Why do some values start with an apostrophe?", 'a' => "Spreadsheets treat a cell that starts with =, +, - or @ as a formula. To stop a contact file from running anything on your computer, those values are given a leading apostrophe. In Standard CSV this includes international phone numbers such as +33 and birthdays without a year, such as --03-14. Most spreadsheets hide the apostrophe. Google Contacts and Outlook files leave plain phone numbers and dates as they are."],
            ],
        ],
        'related' => [
            'title' => "Going the other way?",
            'body' => "Turn a spreadsheet of contacts into a VCF file with the CSV to vCard converter.",
            'link' => "Convert CSV to vCard",
        ],
        'viewer' => [
            'title' => "Just want to read the file?",
            'body' => "Open a VCF file in the vCard viewer to browse every contact, without converting or importing anything.",
            'link' => "Open the vCard viewer",
        ],
        'merger' => [
            'title' => "Several files to bring together?",
            'body' => "Combine VCF files from different phones and accounts into one with the vCard merger.",
            'link' => "Open the vCard merger",
        ],
    ],

    // The free CSV to vCard converter (route key `csvToVcard`), the first
    // one's inverse. `converter` is handed to the page's script whole, as
    // the first converter's is: an entry with `one` and `other` is a plural,
    // and `:name` placeholders are filled in by the script. vCard property
    // names (FN, TEL) stay as they are in every language.
    'csvToVcard' => [
        'hero' => [
            'eyebrow' => "Free tool",
            'title' => "Free CSV to vCard converter",
            'lede' => "Turn a spreadsheet of contacts into one VCF file for your phone, iCloud, Google Contacts or Outlook. Free, private, and entirely on your device.",
            'chips' => [
                ['icon' => 'lock', 'label' => "Nothing is uploaded"],
                ['icon' => 'profile', 'label' => "No account needed"],
                ['icon' => 'layers', 'label' => "vCard 2.1, 3.0 and 4.0"],
            ],
        ],
        'noscript' => "The converter needs JavaScript to read your files on your device. Everything below explains how it works.",
        'converter' => [
            'heading' => "Converter",
            'choose' => "Choose CSV files",
            'drop' => [
                'title' => "Drag and drop your CSV files here",
                'over' => "Drop to add your files",
                'or' => "or choose them from your device",
                'browse' => "Browse files",
                'supports' => "Supports .csv, .tsv and .txt files, up to 50 files and 50 MB in total",
                'excel' => "Working in Excel or Numbers? Save as CSV UTF-8 first.",
            ],
            'private' => "Your contacts never leave your device.",
            'sample' => [
                'before' => "No file to hand?",
                'action' => "Try it with a sample file",
                'name' => "sample-contacts.csv",
                'failed' => "The sample file could not be loaded. Check your connection and try again.",
            ],
            'reading' => [
                'title' => "Reading your rows",
                'opening' => "Opening :name",
                'progress' => ['one' => ":name, :count row so far", 'other' => ":name, :count rows so far"],
                'bar' => "Reading progress",
                'cancel' => "Cancel",
            ],
            'files' => [
                'title' => "Your files",
                'summary' => ":files, :rows",
                'fileCount' => ['one' => ":count file", 'other' => ":count files"],
                'rows' => ['one' => ":count row", 'other' => ":count rows"],
                'contacts' => ['one' => ":count contact", 'other' => ":count contacts"],
                'add' => "Add files",
                'clear' => "Clear all",
                'remove' => "Remove :name",
                'failed' => "Could not be read",
                'skipped' => ['one' => ":count skipped", 'other' => ":count skipped"],
                'notes' => ['one' => ":count note", 'other' => ":count notes"],
            ],
            'settings' => [
                'title' => "CSV settings",
                'help' => "Change these if the columns or the accents look wrong in the sample below.",
                'delimiter' => "Delimiter",
                'encoding' => "Encoding",
                'header' => "The first row holds column names",
                'sample' => "The first rows, as read",
                'delimiters' => [
                    'comma' => "Comma",
                    'semicolon' => "Semicolon",
                    'tab' => "Tab",
                ],
                'encodings' => [
                    'utf-8' => "UTF-8",
                    'utf-16le' => "UTF-16 LE",
                    'utf-16be' => "UTF-16 BE",
                    'windows-1252' => "Windows Western",
                ],
            ],
            'mapping' => [
                'title' => "Match your columns",
                'help' => "Each column of your file goes to one vCard field. Columns named the usual way are matched for you; check them, then choose for the rest.",
                'shared' => ":name and :others",
                'others' => ['one' => ":count other file with the same columns", 'other' => ":count other files with the same columns"],
                'column' => "Column :number",
                'heading' => "Your column",
                'example' => "Example",
                'target' => "vCard field",
                'choose' => "Choose a field",
                'ignore' => "Do not import",
                'value' => "Which one",
                'valueNumber' => "Number :number",
                'type' => "Label",
                'noType' => "No label",
                'reset' => "Match automatically again",
                'targetFor' => "vCard field for :column",
                'valueFor' => "Which value :column fills",
                'typeFor' => "Label for :column",
                'status' => [
                    'mapped' => "Imported",
                    'ignored' => "Not imported",
                    'unassigned' => ['one' => "Not matched yet, :count row has a value", 'other' => "Not matched yet, :count rows have a value"],
                    'emptyColumn' => "Not matched, and empty in every row",
                    'collision' => "Goes to the same field as :column. Choose another field for one of them.",
                    'typeless' => "A label with no value to describe. Match a value column to the same number, or do not import it.",
                ],
            ],
            'sections' => [
                'name' => "Name",
                'email' => "Email",
                'phone' => "Phone",
                'address' => "Address",
                'work' => "Work",
                'dates' => "Dates",
                'other' => "Other",
            ],
            'targets' => [
                'givenName' => "First name",
                'familyName' => "Last name",
                'additionalName' => "Middle name",
                'namePrefix' => "Prefix",
                'nameSuffix' => "Suffix",
                'fullName' => "Full name",
                'nickname' => "Nickname",
                'email' => "Email address",
                'emailType' => "Email label",
                'phone' => "Phone number",
                'phoneType' => "Phone label",
                'addressPoBox' => "PO box",
                'addressExtended' => "Address line 2",
                'addressStreet' => "Street",
                'addressLocality' => "City",
                'addressRegion' => "State or region",
                'addressPostalCode' => "Postal code",
                'addressCountry' => "Country",
                'addressType' => "Address label",
                'url' => "Website",
                'urlType' => "Website label",
                'company' => "Company",
                'department' => "Department",
                'title' => "Job title",
                'role' => "Role",
                'birthday' => "Birthday",
                'anniversary' => "Anniversary",
                'note' => "Note",
                'category' => "Category",
                'uid' => "Unique identifier",
            ],
            'types' => [
                'home' => "Home",
                'work' => "Work",
                'cell' => "Mobile",
                'fax' => "Fax",
            ],
            'options' => [
                'title' => "vCard options",
                'version' => "vCard version",
                'versions' => [
                    '3.0' => "vCard 3.0, for iPhone, iCloud, Google Contacts and Android (recommended)",
                    '4.0' => "vCard 4.0, for CardDAV servers and newer apps",
                    '2.1' => "vCard 2.1, for older phones and Outlook",
                ],
                'versionHelp' => "Not sure? Keep vCard 3.0: almost every app reads it.",
                'dateFormat' => "Dates like 03/04/1990 mean",
                'dateFormats' => [
                    'iso' => "Ask me (only 1990-04-03 is read)",
                    'dmy' => "Day, month, year (03/04 is 3 April)",
                    'mdy' => "Month, day, year (03/04 is March 4)",
                ],
                'dateHelp' => "Dates written 1990-04-03 are always read. Choose an order to read the others.",
                'nameFallback' => "Name contacts without a name after their company, email or phone",
                'nameFallbackHelp' => "A vCard needs a name. Without this, rows with no name are skipped.",
            ],
            'preview' => [
                'title' => "Preview",
                'showing' => ['one' => "Previewing :shown of :count contact", 'other' => "Previewing :shown of :count contacts"],
                'matching' => ['one' => ":count contact matches in the preview. Every contact will be exported.", 'other' => ":count contacts match in the preview. Every contact will be exported."],
                'search' => "Search the preview",
                'placeholder' => "Name, email or phone",
                'searchHelp' => "Search only filters this preview. Your file includes every contact.",
                'region' => "Preview of your contacts, scrolls sideways",
                'row' => "Row",
                'name' => "Name",
                'emails' => "Email",
                'phones' => "Phone",
                'company' => "Company",
                'birthday' => "Birthday",
                'more' => "Show every field",
                'less' => "Hide the fields",
                'empty' => "Empty",
                'noMatches' => "No contact in the preview matches “:query”.",
                'previous' => "Previous",
                'next' => "Next",
                'page' => "Page :page of :pages",
            ],
            'issues' => [
                'blocked' => ['one' => ":count column needs another field before you can download", 'other' => ":count columns need another field before you can download"],
                'blockedBody' => "Two columns cannot fill the same single field. The columns are marked above.",
                'none' => "No contacts can be made yet",
                'noneMapBody' => "Match a column to a name, or let contacts without a name be named after their company, email or phone.",
                'noneBody' => "Check that the file was saved as CSV, then add it again. Other files you add will still be converted.",
                'skipped' => ['one' => ":count row will be skipped. You can still download the others.", 'other' => ":count rows will be skipped. You can still download the others."],
                'skippedBody' => "The details list each row that was skipped and why.",
                'notes' => ['one' => "Ready, with :count note", 'other' => "Ready, with :count notes"],
                'notesBody' => "Some values cannot be written in the version you chose. The details say which, row by row.",
                'show' => "Show details",
                'hide' => "Hide details",
                'caption' => "Issues found while reading your files",
                'result' => "Result",
                'file' => "File",
                'record' => "Row",
                'column' => "Column",
                'what' => "What happened",
                'error' => "Skipped",
                'warning' => "Note",
                'more' => "The first :shown of :total issues are listed.",
                'messages' => [
                    'file-not-csv' => "This file is not a CSV. Check that it was saved as CSV.",
                    'file-spreadsheet' => "This is a spreadsheet, not a CSV. Open it in Excel or Numbers and save it as CSV UTF-8.",
                    'file-too-large' => "Adding this file would go over 50 MB in total, so it was not read.",
                    'too-many-files' => "Only 50 files can be converted at once, so this one was not read.",
                    'too-many-columns' => "This file has more than 500 columns, so it was not read.",
                    'too-many-rows' => "Only the first 50,000 rows are converted. This row and the ones after it were left out.",
                    'csv-unterminated-quote' => "A quotation mark opened on this row is never closed, so the file was not read. Check the row in your spreadsheet.",
                    'csv-quote-malformed' => "Text follows a closing quotation mark on this row. It was kept in the cell.",
                    'delimiter-uncertain' => "The separator between columns was guessed. Check the sample under CSV settings.",
                    'encoding-assumed' => "The file does not say how its text is encoded, so Windows Western was assumed. Check accented letters in the preview.",
                    'row-too-wide' => "This row has more cells than there are columns. The extra cells were left out.",
                    'row-too-short' => "This row has fewer cells than there are columns. The missing ones are empty.",
                    'row-no-identity' => "This row has no name to give the contact, so it was skipped.",
                    'date-ambiguous' => "This date could be read two ways. Choose how dates are written to read it.",
                    'date-unreadable' => "This date could not be understood, so it was left out.",
                    'date-partial-unsupported' => "A date without a day or a year needs vCard 4.0, so it was left out.",
                    'label-dropped' => "This label is not one the vCard version can carry, so the value was kept without it.",
                    'property-unsupported' => "The vCard version you chose has no field for this, so it was left out.",
                ],
            ],
            'acknowledge' => [
                'title' => "Some values will not be in your file",
                'unmapped' => ['one' => ":count column with values is not imported", 'other' => ":count columns with values are not imported"],
                'counts' => [
                    'row-no-identity' => ['one' => ":count row without a name is skipped", 'other' => ":count rows without a name are skipped"],
                    'row-too-wide' => ['one' => ":count row loses cells beyond the last column", 'other' => ":count rows lose cells beyond the last column"],
                    'too-many-rows' => ['one' => "Rows after the 50,000th are left out", 'other' => "Rows after the 50,000th are left out"],
                    'date-ambiguous' => ['one' => ":count date could be read two ways and is left out", 'other' => ":count dates could be read two ways and are left out"],
                    'date-unreadable' => ['one' => ":count date could not be read", 'other' => ":count dates could not be read"],
                    'date-partial-unsupported' => ['one' => ":count date without a day or a year does not fit vCard :version", 'other' => ":count dates without a day or a year do not fit vCard :version"],
                    'property-unsupported' => ['one' => ":count value has no field in vCard :version", 'other' => ":count values have no field in vCard :version"],
                    'label-dropped' => ['one' => ":count label is not kept", 'other' => ":count labels are not kept"],
                ],
                'confirm' => "I understand, download the rest",
            ],
            'download' => [
                'button' => ['one' => "Download vCard, :count contact", 'other' => "Download vCard, :count contacts"],
                'nothing' => "Nothing to download",
                'blocked' => "Fix the columns marked above",
                'version' => "vCard :version",
                'cards' => ['one' => ":count card", 'other' => ":count cards"],
                'failed' => "Something went wrong while converting. Your files were not changed. Start over and try again.",
            ],
            'errors' => [
                'mapping-blocked' => "Two columns go to the same field. Choose another field for one of them.",
                'not-acknowledged' => "Confirm that you understand what will be left out, then download.",
                'empty' => "No row can become a contact yet.",
                'out-of-memory' => "This browser ran out of memory. Try fewer files at once.",
                'internal' => "Something went wrong while converting. Your files were not changed. Start over and try again.",
            ],
            'done' => [
                'title' => "Your vCard file is ready",
                'meta' => ":filename, :contacts, vCard :version. Check your downloads folder.",
                'again' => "Download again",
                'over' => "Start over",
                'next' => "To add them, open the file on your phone, or import it in iCloud, Google Contacts or Outlook.",
                'cta' => "Your contacts deserve more than an address book.",
                'ctaBody' => "Remember birthdays, stay in touch, and keep track of the people who matter to you with Monica.",
                'ctaLink' => "Discover Monica",
            ],
            'live' => [
                'reading' => "Reading your files",
                'ready' => ['one' => ":count contact is ready to export", 'other' => ":count contacts are ready to export"],
                'cancelled' => "Conversion cancelled. No file was kept.",
                'cleared' => "All files removed",
                'removed' => ":name removed",
                'mapped' => ":column matched",
                'downloaded' => "Your vCard file was downloaded",
            ],
        ],
        'how' => [
            'eyebrow' => "How it works",
            'title' => "From a spreadsheet to your address book in three steps",
            'steps' => [
                ['title' => "Add your CSV files", 'body' => "Exported from Google Contacts, Outlook, a CRM, or saved from Excel, Numbers or Google Sheets."],
                ['title' => "Check how your columns are matched", 'body' => "Columns named the usual way, in eight languages, are matched for you. Choose for the rest, and check the preview."],
                ['title' => "Download one vCard file", 'body' => "Every contact in one .vcf, ready to open on your phone or import into your contacts app."],
            ],
        ],
        'example' => [
            'eyebrow' => "One row, one card",
            'title' => "What your spreadsheet becomes",
            'body' => "Each row of your file becomes one contact. Several email or phone columns become several values, each with its label.",
            'csvCaption' => "A row of your CSV",
            'cardCaption' => "The same contact as a vCard 3.0",
        ],
        'fields' => [
            'eyebrow' => "Supported fields",
            'title' => "Everything an address book keeps",
            'items' => [
                "First, middle and last name, prefix, suffix, full name and nickname",
                "Any number of email addresses and phone numbers, each with its label",
                "Postal addresses, part by part",
                "Company, department, job title and role",
                "Birthday and anniversary",
                "Websites, notes, categories and a unique identifier",
            ],
            'versionsTitle' => "Which vCard version to choose",
            'versions' => [
                ['version' => "3.0", 'label' => "iPhone, iCloud, Google Contacts and Android. The safe choice."],
                ['version' => "4.0", 'label' => "CardDAV servers and newer apps. Keeps birthdays without a year."],
                ['version' => "2.1", 'label' => "Older phones and some versions of Outlook."],
            ],
        ],
        'privacy' => [
            'title' => "Your contacts never leave your device.",
            'body' => "A contact list holds other people’s phone numbers, addresses and birthdays. This converter reads your files inside your browser, so none of it is sent anywhere.",
            'points' => [
                ['title' => "Converted in your browser", 'body' => "Your files are read by this page, on your computer or phone. They are not uploaded to Monica or to anyone else."],
                ['title' => "Nothing is kept", 'body' => "Rows are held in the page while you work, and cleared when you start over or close the tab. Your original files are not changed."],
                ['title' => "No account, no limits behind a sign-up", 'body' => "The converter is free. You never need to give an email address to download your file."],
            ],
        ],
        'faq' => [
            'title' => "Questions people ask",
            'items' => [
                ['q' => "What is a VCF file?", 'a' => "A VCF, or vCard, file is a plain text file that stores contact details: names, phone numbers, email addresses, postal addresses, birthdays and notes. iPhone, iCloud, Google Contacts, Android and Outlook can all import one."],
                ['q' => "How do I convert a CSV file to vCard?", 'a' => "Add your CSV to the converter at the top of this page, check how its columns are matched, choose a vCard version, then download. There is nothing to install and no account to create."],
                ['q' => "How do I convert an Excel file to vCard?", 'a' => "Open the file in Excel, choose File, Save As, and pick CSV UTF-8. Then add that CSV here. Numbers and Google Sheets can export CSV the same way."],
                ['q' => "Which vCard version should I choose?", 'a' => "vCard 3.0 for almost everything: iPhone, iCloud, Google Contacts and Android read it. Choose 4.0 for CardDAV servers or to keep birthdays without a year, and 2.1 only for an older phone that asks for it."],
                ['q' => "Can I import the result on my iPhone?", 'a' => "Yes. Open the .vcf file on your iPhone, from Mail, Messages or Files, and add the contacts. To add them to every Apple device at once, import the file at iCloud.com, in Contacts."],
                ['q' => "Can I import it into Google Contacts or Outlook?", 'a' => "Yes. Google Contacts and Outlook both import a .vcf file. They also import CSV directly, but only in their own column names; this converter reads yours."],
                ['q' => "Why are some columns not recognised?", 'a' => "Columns are matched by their names, in eight languages and in the layouts Google Contacts and Outlook use. A column named in another way is left for you to match, and nothing is imported from it until you do."],
                ['q' => "Why are some rows skipped?", 'a' => "A vCard needs a name. A row with no name is skipped, unless you choose to name such contacts after their company, email or phone. Each skipped row is listed, with the reason, before you download."],
                ['q' => "How are dates read?", 'a' => "Dates written 1990-04-03 are always read. A date like 03/04/1990 can mean 3 April or March 4, so it is left out until you say which order your file uses."],
                ['q' => "Are my contacts uploaded?", 'a' => "No. The conversion runs in your browser. Your files are not sent to Monica or anywhere else, and nothing is stored after you start over or close the page."],
            ],
        ],
        'related' => [
            'title' => "Going the other way?",
            'body' => "Turn a VCF file into a spreadsheet with the vCard to CSV converter.",
            'link' => "Convert vCard to CSV",
        ],
        'viewer' => [
            'title' => "Just want to read the file?",
            'body' => "Open a VCF file in the vCard viewer to browse every contact, without converting or importing anything.",
            'link' => "Open the vCard viewer",
        ],
        'merger' => [
            'title' => "Several files to bring together?",
            'body' => "Combine VCF files from different phones and accounts into one with the vCard merger.",
            'link' => "Open the vCard merger",
        ],
    ],

    // The free vCard viewer (route key `vcardViewer`), the third tool. It
    // reads VCF files to show them, and converts nothing. `viewer` is handed
    // to the page's script whole, as the converters' copy is: an entry with
    // `one` and `other` is a plural, `:name` placeholders are filled in by
    // the script. vCard property names (FN, TEL) and everything read from a
    // file stay as they are in every language.
    'vcardViewer' => [
        'hero' => [
            'eyebrow' => "Free tool",
            'title' => "Free vCard viewer",
            'lede' => "Open and explore VCF files directly in your browser. No upload, no account, no installation.",
            'chips' => [
                ['icon' => 'lock', 'label' => "Nothing is uploaded"],
                ['icon' => 'profile', 'label' => "No account needed"],
                ['icon' => 'layers', 'label' => "vCard 2.1, 3.0 and 4.0"],
            ],
        ],
        'noscript' => "The viewer needs JavaScript to read your files on your device. Everything below explains how it works.",
        'viewer' => [
            'heading' => "vCard viewer",
            'choose' => "Choose vCard files",
            'drop' => [
                'title' => "Drag and drop your vCard files here",
                'over' => "Drop to open your files",
                'or' => "or choose them from your device",
                'browse' => "Choose vCard files",
                'supports' => ".vcf and .vcard files, vCard 2.1, 3.0 and 4.0, up to 50 files and 50 MB in total",
            ],
            'private' => "Your contacts stay on your device.",
            'sample' => [
                'before' => "No file to hand?",
                'action' => "Try with sample contacts",
                'icloud' => "iCloud export.vcf",
                'old' => "Old phone.vcf",
                'failed' => "The sample contacts could not be loaded. Check your connection and try again.",
            ],
            'reading' => [
                'title' => "Reading your contacts",
                'opening' => "Opening :name",
                'progress' => ['one' => ":name, :count record so far", 'other' => ":name, :count records so far"],
                'bar' => "Reading progress",
                'cancel' => "Cancel",
            ],
            'notices' => [
                'tooManyFiles' => "You can open up to 50 files at once",
                'tooLarge' => "These files are larger than 50 MB in total",
                'nothingAdded' => "Nothing was added. Choose fewer or smaller files and try again.",
                'cancelled' => "Reading cancelled",
                'cancelledBody' => "Nothing was added. The files you had already opened are still here.",
                'cancelledEmpty' => "Nothing was added.",
                'dismiss' => "Dismiss",
            ],
            'summary' => [
                'contacts' => ['one' => ":count contact", 'other' => ":count contacts"],
                'records' => ['one' => ":count record", 'other' => ":count records"],
                'files' => ['one' => ":count file", 'other' => ":count files"],
                'inFiles' => ":records in :files",
                'versions' => "vCard :versions",
                'unreadable' => ['one' => ":count unreadable", 'other' => ":count unreadable"],
                'withIssues' => ['one' => ":count with issues", 'other' => ":count with issues"],
                'showFiles' => "Show files",
                'hideFiles' => "Hide files",
                'add' => "Add files",
                'clear' => "Clear all",
                'remove' => "Remove :name",
                'noRecords' => "No vCard records",
                'overLimit' => "Over the 50,000 record limit",
                'fileNote' => "Read on your device. Removing a file only removes it from this viewer; your original file is not changed.",
            ],
            'recovery' => [
                'title' => "No contacts could be read",
                'body' => "None of your files holds a vCard record the viewer could read. Check that you exported your contacts as a .vcf file, then choose it here.",
                'again' => "Choose another file",
            ],
            'list' => [
                'label' => "Contacts",
                'search' => "Search contacts",
                'searchHelp' => "Names, nicknames, emails, phone numbers and companies",
                'sortLabel' => "Sort by",
                'sorts' => [
                    'original' => "Original order",
                    'displayName' => "Display name",
                    'firstName' => "First name",
                    'lastName' => "Last name",
                    'company' => "Company",
                ],
                'ascending' => "A to Z",
                'descending' => "Z to A",
                'direction' => "Sort direction: :direction",
                'filters' => "Filters",
                'filtersOn' => "Filters (:count)",
                'groups' => [
                    'details' => "Details",
                    'missing' => "Missing",
                    'issues' => "Issues",
                    'source' => "Source file",
                ],
                'filterItems' => [
                    'email' => "Has email",
                    'phone' => "Has phone",
                    'bday' => "Has birthday",
                    'photo' => "Has photo",
                    'noemail' => "Missing email",
                    'nophone' => "Missing phone",
                    'issues' => "Has issues",
                ],
                'filterHelp' => "Filters in the same group widen the list. Filters in different groups narrow it.",
                'count' => ['one' => ":count record", 'other' => ":count records"],
                'countOf' => ['one' => ":shown of :count record", 'other' => ":shown of :count records"],
                'clear' => "Clear search and filters",
                'more' => "Show :count more",
                'unnamed' => "Unnamed contact",
                'unreadable' => "Unreadable record :number",
                'issues' => ['one' => ":count issue", 'other' => ":count issues"],
                'couldNotRead' => "Could not be read",
                'noResults' => "No contact matches",
                'noResultsSearch' => "Nothing matches “:query”.",
                'noResultsBoth' => "Nothing matches “:query” with the filters you chose.",
                'noResultsFilters' => "No record matches the filters you chose.",
                'noSelection' => "No contact selected",
                'noSelectionBody' => "Contacts that match your search and filters appear in the list. Choose one to see everything in it.",
            ],
            'detail' => [
                'back' => "Back to contacts",
                'copyDetails' => "Copy details",
                'download' => "Download vCard",
                'downloadUnavailable' => "This record cannot be saved exactly as it is in your file, because of the file’s character encoding. Copy its raw text instead.",
                'meta' => ":file, record :number",
                'unreadable' => "Unreadable record",
                'unreadableSub' => "This record could not be read as a contact.",
                'tabs' => "Contact views",
                'overview' => "Overview",
                'properties' => "Properties",
                'raw' => "Raw vCard",
                'unreadableTitle' => "This record could not be read",
                'issuesTitle' => ['one' => ":count thing to check in this record", 'other' => ":count things to check in this record"],
                'notesTitle' => ['one' => ":count note about this record", 'other' => ":count notes about this record"],
                'severity' => [
                    'error' => "Error",
                    'warning' => "Warning",
                    'info' => "Note",
                ],
                'line' => "Line :line",
                'copy' => "Copy",
                'copyValue' => "Copy :label",
            ],
            'sections' => [
                'identity' => "Identity",
                'contact' => "Contact information",
                'work' => "Work",
                'addresses' => "Addresses",
                'dates' => "Dates",
                'websites' => "Websites",
                'relationships' => "Relationships",
                'notes' => "Notes and categories",
                'media' => "Media",
                'metadata' => "Metadata",
            ],
            'fields' => [
                'fullName' => "Full name",
                'prefix' => "Prefix",
                'given' => "First name",
                'additional' => "Middle name",
                'family' => "Last name",
                'suffix' => "Suffix",
                'nickname' => "Nickname",
                'email' => "Email",
                'phone' => "Phone",
                'impp' => "Instant messaging",
                'company' => "Company",
                'department' => "Department",
                'title' => "Job title",
                'role' => "Role",
                'address' => "Address",
                'addressLabel' => "Address label",
                'birthday' => "Birthday",
                'anniversary' => "Anniversary",
                'website' => "Website",
                'related' => "Related person",
                'note' => "Note",
                'categories' => "Categories",
                'photo' => "Photo",
                'version' => "vCard version",
                'uid' => "Unique identifier",
                'rev' => "Last changed",
                'source' => "Source file",
                'record' => "Record",
            ],
            'values' => [
                'invalidDate' => "Not a valid date, so it is shown exactly as written.",
                'photo' => [
                    'embedded' => "Embedded :format image, :size",
                    'uri' => "A web address, not loaded",
                    'unsupported' => "Not a JPEG, PNG, GIF or WebP image, so it is not displayed",
                    'large' => "Too large to display",
                ],
            ],
            'properties' => [
                'intro' => "Every property in this record, in file order. Custom properties from other apps are kept as they are; custom does not mean invalid.",
                'custom' => "Custom",
                'binary' => "Binary data, about :size. Download the record to keep it.",
                'showAll' => "Show all :count characters",
                'showLess' => "Show less",
                'line' => "Line :line",
                'copy' => "Copy :name",
            ],
            'raw' => [
                'title' => "Original decoded text",
                'meta' => "Read as :encoding",
                'wrap' => "Wrap lines",
                'copy' => "Copy raw text",
                'truncated' => "Showing the first :shown of :total characters. Copy raw text copies all of it.",
                'expand' => "Show everything",
                'label' => "The record’s text, as it is in the file",
            ],
            'toast' => [
                'copied' => "Copied",
                'detailsCopied' => "The details of :name are on your clipboard.",
                'valueCopied' => "It is on your clipboard.",
                'rawCopied' => "The raw text is on your clipboard.",
                'copyFailed' => "Could not copy",
                'copyFailedBody' => "Your browser did not allow access to the clipboard. Select the text and copy it yourself.",
                'dismiss' => "Dismiss",
            ],
            'diagnostics' => [
                'card-unterminated' => "This record has no END:VCARD line, so where it stops is uncertain. It is not shown as a contact; its text is kept in Raw vCard.",
                'line-unreadable' => "A line in this record is not a property, so it was ignored.",
                'version-missing' => "This record has no VERSION property. It was read as far as possible.",
                'version-unknown' => "This record uses a vCard version the viewer does not know. It was read as far as possible.",
                'record-no-name' => "This record has no name. It is listed as Unnamed contact.",
                'date-unreadable' => "This date is not valid, so it is shown exactly as written.",
                'photo-remote' => "The photo is a web address. It was not loaded, so nothing was requested from that site.",
                'photo-unsupported' => "The photo is not a JPEG, PNG, GIF or WebP image, so it is not displayed. Initials are shown instead.",
                'photo-too-large' => "The photo is larger than 5 MB or 16 megapixels, so it is not displayed.",
                'charset-unsupported' => "A value names a character set this browser cannot read, so some letters may be wrong.",
                'encoding-assumed' => "The file does not say how its text is encoded, so it was read as Western European (Windows-1252).",
                'range-unreliable' => "Because of this file’s character encoding, a single record cannot be saved exactly as written. Copy its raw text instead.",
                'too-many-contacts' => "Only the first 50,000 records are opened.",
                'unknown' => "Part of this record could not be read.",
            ],
            'live' => [
                'reading' => "Reading your files",
                'ready' => ['one' => ":count contact ready to read", 'other' => ":count contacts ready to read"],
                'results' => ['one' => ":count record in the list", 'other' => ":count records in the list"],
                'removed' => ":name removed from the viewer",
                'cleared' => "The viewer is empty",
                'cancelled' => "Reading cancelled",
                'downloaded' => "The record was saved as :file",
            ],
            'errors' => [
                'failed' => "Something went wrong while reading. Try again.",
                'memory' => "This browser ran out of memory. Try fewer or smaller files.",
            ],
        ],
        'how' => [
            'eyebrow' => "How it works",
            'title' => "Read a contact file without importing it",
            'steps' => [
                ['title' => "Open your file", 'body' => "Drop one or several VCF files exported from your phone, iCloud, Google Contacts or Outlook."],
                ['title' => "Explore your contacts", 'body' => "Search by name, email or phone, filter by what is present or missing, and read every field, custom ones included."],
                ['title' => "Copy or download", 'body' => "Copy a single value or a whole contact, or save one contact as its own vCard file. Your original file stays as it is."],
            ],
        ],
        'cta' => [
            'title' => "Turn your address book into something more.",
            'body' => "Remember birthdays, document conversations and keep track of the people you care about with Monica.",
            'link' => "Discover Monica",
        ],
        'tools' => [
            'eyebrow' => "More free tools",
            'title' => "Need to change the format?",
            'body' => "Nothing is passed between tools, so you choose your file again there. That keeps your contacts out of links and browser storage.",
            'items' => [
                'vcardToCsv' => ['title' => "vCard to CSV", 'body' => "Turn a VCF file into a spreadsheet for Excel, Google Sheets, Google Contacts or Outlook."],
                'csvToVcard' => ['title' => "CSV to vCard", 'body' => "Turn a spreadsheet of contacts into a VCF file your phone can import."],
                'vcardMerger' => ['title' => "vCard merger", 'body' => "Combine several VCF files into one address book, every contact kept."],
            ],
        ],
        'faq' => [
            'title' => "Questions people ask",
            'items' => [
                ['q' => "What is a VCF file?", 'a' => "A VCF file, also called a vCard, is a plain text file that stores contact details such as names, phone numbers, email addresses, postal addresses and birthdays. Phones, iCloud, Google Contacts and Outlook can all export one."],
                ['q' => "How can I open a VCF file without importing it?", 'a' => "Choose the file in the viewer at the top of this page. You can read every contact without adding anything to your phone or address book, and there is nothing to install."],
                ['q' => "Can I open a file with many contacts, or several files?", 'a' => "Yes. One file can hold thousands of contacts, and you can open up to 50 files, 50 MB in total. Contacts keep the order they have in your files, and duplicates are shown as separate records."],
                ['q' => "Which vCard versions are supported?", 'a' => "vCard 2.1, 3.0 and 4.0, including files that mix them. If a record uses a version the viewer does not recognise, it says so and shows what it could read."],
                ['q' => "Are photos visible?", 'a' => "Photos stored inside the file are shown when they are JPEG, PNG, GIF or WebP images. Photos stored as a web address are not loaded, so opening a file never contacts another site."],
                ['q' => "Can I convert a VCF file to CSV?", 'a' => "Yes, with the free vCard to CSV converter. Nothing is passed between the two tools, so you choose your file again there."],
                ['q' => "Do my contacts leave my device?", 'a' => "No. Your files are read by this page, in your browser. They are not uploaded to Monica or anyone else, and they are cleared when you clear the viewer or close the tab."],
                ['q' => "Why are some properties shown as warnings?", 'a' => "A warning means part of a record could not be read as intended, such as a birthday that is not a real date, or a record with no end marker. The viewer shows the original text instead of guessing. Custom properties from other apps are not warnings; they appear in the Properties tab."],
            ],
        ],
    ],

    // The free vCard merger (route key `vcardMerger`), the fourth tool. It
    // combines several VCF files into one, in the reader's order, keeping
    // every record, duplicates included. `merger` is handed to the page's
    // script whole, as the other tools' copy is: an entry with `one` and
    // `other` is a plural, `:name` placeholders are filled in by the script.
    // vCard property names and everything read from a file stay as they are
    // in every language.
    'vcardMerger' => [
        'hero' => [
            'eyebrow' => "Free tool",
            'title' => "Free vCard merger",
            'lede' => "Combine multiple VCF files into one address book. Free, private, and entirely on your device.",
            'chips' => [
                ['icon' => 'lock', 'label' => "Nothing is uploaded"],
                ['icon' => 'profile', 'label' => "No account needed"],
                ['icon' => 'layers', 'label' => "Every contact is kept, duplicates included"],
            ],
        ],
        'noscript' => "The merger needs JavaScript to read your files on your device. Everything below explains how it works.",
        'merger' => [
            'heading' => "vCard merger",
            'choose' => "Choose vCard files",
            'drop' => [
                'title' => "Drag and drop your vCard files here",
                'over' => "Drop to add your files",
                'help' => "Choose at least two .vcf or .vcard files",
                'browse' => "Browse files",
                'limits' => "Up to 50 files, 50 MB in total. Duplicate contacts are kept.",
            ],
            'private' => "Your contacts never leave your device.",
            'sample' => [
                'before' => "No files to hand?",
                'action' => "Try it with three example files",
                'iphone' => "iPhone 2019.vcf",
                'google' => "Google Contacts.vcf",
                'outlook' => "Work Outlook.vcf",
                'failed' => "The example files could not be loaded. Check your connection and try again.",
            ],
            'reading' => [
                'title' => "Reading your files",
                'progress' => "Reading file :file of :files · :name",
                'bar' => "Reading your files",
                'cancel' => "Cancel",
            ],
            'notices' => [
                'tooManyFiles' => "You can combine up to 50 files at once",
                'tooLarge' => "These files are larger than 50 MB in total",
                'nothingAdded' => "Nothing was added. Choose fewer or smaller files and try again.",
                'cancelled' => "Reading cancelled",
                'cancelledBody' => "The file being read was not added. The files read before it are still here.",
                'dismiss' => "Dismiss",
            ],
            'files' => [
                'title' => "Your files",
                'help' => "Combined in this order. Drag a file or use the arrows to change it.",
                'add' => "Add more files",
                'addMore' => "Add more files, or drop them here",
                'clear' => "Clear all",
                'clearQuestion' => ['one' => "Remove :count file from this page?", 'other' => "Remove all :count files from this page?"],
                'clearConfirm' => "Clear all",
                'keep' => "Keep files",
                'confirmLabel' => "Confirm clearing",
                'failed' => "Could not be read",
                'leftOut' => ['one' => ":count left out", 'other' => ":count left out"],
                'warnings' => ['one' => ":count warning", 'other' => ":count warnings"],
                'repeat' => "Possible repeat",
                'repeatNote' => "This file has the same name, size and date as one above it. If it is the same file, its contacts will appear twice.",
                'details' => "Details",
                'drag' => "Drag to reorder",
                'up' => "Move :name up",
                'down' => "Move :name down",
                'remove' => "Remove :name",
                'contacts' => ['one' => ":count contact", 'other' => ":count contacts"],
                'versions' => "vCard :versions",
                'position' => "Position",
                'positionValue' => "File :position of :count",
                'encoding' => "Encoding",
                'versionsLabel' => "Versions",
                'records' => "Records",
                'included' => "Included",
                'leftOutKind' => "Left out",
                'warningKind' => "Warning",
                'record' => "Record :number",
                'more' => ['one' => "And :count more", 'other' => "And :count more"],
                'note' => "Removing a file only removes it from this page. Your original file is not changed.",
            ],
            'summary' => [
                'files' => "Files",
                'readable' => "Readable contacts",
                'leftOut' => "Cannot be included",
                'warnings' => "With warnings",
                'unreadable' => ['one' => ":count unreadable", 'other' => ":count unreadable"],
                'allIncluded' => "all go in your file",
                'incomplete' => "incomplete records",
                'stillIncluded' => "still included",
                'duplicates' => "Duplicate contacts are kept. This tool combines files, not people.",
            ],
            'oneFile' => [
                'title' => "Add at least one more file to combine",
                'body' => "You can look through :name in the preview. Combining needs two or more files with readable contacts.",
            ],
            'skip' => [
                'title' => ['one' => ":count record cannot be included", 'other' => ":count records cannot be included"],
                'body' => "The tool does not repair or guess missing parts. Open Details on a file to see which records and why.",
                'ack' => "Continue with :readable and leave out :leftOut",
                'readable' => ['one' => ":count readable contact", 'other' => ":count readable contacts"],
                'incomplete' => ['one' => ":count incomplete record", 'other' => ":count incomplete records"],
            ],
            'output' => [
                'legend' => "Output",
                'preserve' => "Preserve original versions",
                'preserveBody' => "Each contact stays exactly as it was written. Best fidelity. Some apps do not import a file that mixes versions.",
                'convert' => "Convert to one version",
                'convertBody' => "Every contact is rewritten in the same vCard version and UTF-8, for apps that need a uniform file.",
                'mixes' => "Your file will mix vCard :versions.",
                'single' => "Your file will be vCard :version.",
                'target' => "Target version",
                'unavailable' => "2.1 is not available yet: conversion to it has not been verified. Files already in 2.1 can still be preserved.",
            ],
            'blocked' => [
                'title' => "These files cannot be combined as they are",
                'encoding' => "They use different character encodings (:encodings), so their records cannot be placed in one file as they are. Converting to one version rewrites every contact in UTF-8.",
                'range' => "One of them uses a character encoding whose records cannot be copied exactly. Converting to one version rewrites every contact in UTF-8.",
                'action' => "Convert to one version",
            ],
            'loss' => [
                'title' => ['one' => ":count contact has properties vCard :version cannot hold", 'other' => ":count contacts have properties vCard :version cannot hold"],
                'body' => "These properties will not be in your file. Everything else is converted.",
                'caption' => "Properties lost in conversion",
                'file' => "File",
                'record' => "Record",
                'property' => "Property",
                'why' => "Why",
                'more' => ['one' => "And :count more", 'other' => "And :count more"],
                'ack' => "I understand these properties will be left out",
                'back' => "Keep original versions instead",
                'reasons' => [
                    'not-in-target' => "vCard :version has no :property property",
                    'partial-date' => "vCard 3.0 cannot hold a date without its year",
                    'date-unreadable' => "The date could not be read, and is not guessed",
                    'too-large' => "The value is too large to convert",
                    'nested-card' => "A card nested inside another cannot be converted",
                    'charset-unsupported' => "The text names a character set this browser cannot read",
                    'unreadable-line' => "The line could not be read",
                ],
            ],
            'filename' => [
                'label' => "File name",
                'empty' => "Enter a file name.",
                'separators' => "A file name cannot contain / or \\ or ..",
                'characters' => "Remove characters a file name cannot hold: < > : \" | ? *",
                'reserved' => "“:name” is reserved on Windows. Choose another name.",
                'long' => "Use 120 characters or fewer.",
                'savedAs' => "Saved as :name",
            ],
            'preview' => [
                'title' => "Preview",
                'search' => "Search the preview",
                'placeholder' => "Search name, email, phone or file",
                'help' => "Search only filters this preview. Every contact is in your file.",
                'label' => "Contacts in export order",
                'showing' => ['one' => "Showing :shown of :count contact, in export order", 'other' => "Showing :shown of :count contacts, in export order"],
                'matching' => ['one' => ":count contact matches · :total in your file", 'other' => ":count contacts match · :total in your file"],
                'unnamed' => "Unnamed contact",
                'nothing' => "No email or phone",
                'warned' => "This contact has a warning",
                'more' => "Show :count more",
                'noMatch' => "No contact in the preview matches",
                'noMatchBody' => "Nothing here matches “:query”. Your file still contains all :contacts.",
                'clear' => "Clear search",
            ],
            'build' => [
                'merge' => "Merge and download",
                'mergeCount' => ['one' => "Merge and download :count contact", 'other' => "Merge and download :count contacts"],
                'ready' => ":contacts · :mode",
                'original' => "original versions",
                'converted' => "vCard :version, UTF-8",
                'reasons' => [
                    'tooFewOne' => "Add at least one more file with readable contacts to combine.",
                    'tooFewNone' => "Add at least two files with readable contacts.",
                    'encoding' => "These files use different encodings. Convert to one version to combine them.",
                    'filename' => "Fix the file name to continue.",
                    'skip' => "Confirm that unreadable records can be left out.",
                    'loss' => "Confirm the properties left out in conversion.",
                ],
                'merging' => ['one' => "Combining :count contact", 'other' => "Combining :count contacts"],
                'bar' => "Combining your contacts",
                'cancel' => "Cancel",
            ],
            'failed' => [
                'title' => "Your combined file could not be prepared",
                'memory' => "Your browser ran out of memory while building it. Your files and settings are still here. Try again, or remove some files and combine them in smaller groups.",
                'other' => "Something went wrong while building it. Your files and settings are still here. Try again.",
                'retry' => "Try again",
                'back' => "Back to settings",
            ],
            'done' => [
                'title' => "Your combined file is ready",
                'titleNotes' => "Your combined file is ready, with notes",
                'meta' => "Download started. :name · :contacts · :size · :mode.",
                'original' => "original versions (:versions)",
                'converted' => "vCard :version",
                'leftOut' => ['one' => ":count record could not be read and was left out", 'other' => ":count records could not be read and were left out"],
                'warnings' => ['one' => ":count contact included with warnings", 'other' => ":count contacts included with warnings"],
                'losses' => ['one' => ":count property left out in conversion", 'other' => ":count properties left out in conversion"],
                'again' => "Download again",
                'over' => "Start over",
            ],
            'cta' => [
                'title' => "One address book. One place for all your relationships.",
                'body' => "Bring your contacts together and keep track of the people who matter with Monica.",
                'link' => "Discover Monica",
            ],
            'leftOutReasons' => [
                'card-unterminated' => "No END:VCARD line, so the record is incomplete",
                'version-missing' => "No VERSION line",
                'version-unknown' => "The VERSION line names a version the tool does not know",
            ],
            'warnings' => [
                'record-no-name' => "No name. Shown as Unnamed contact here; the record is kept as it is.",
                'photo-remote' => "Photo is a web link. It is kept as a link and never fetched.",
                'photo-unsupported' => "The photo is not an image the tool recognises. It is kept as it is.",
                'photo-too-large' => "The photo is very large. It is kept as it is.",
                'date-unreadable' => "A date could not be read. It is kept as written.",
                'line-unreadable' => "A line could not be read. It is kept as written.",
                'charset-unsupported' => "A value names a character set this browser cannot read.",
                'unknown' => "Part of this record could not be read. It is kept as written.",
            ],
            'live' => [
                'reading' => "Reading your files",
                'ready' => ['one' => ":count contact ready to combine", 'other' => ":count contacts ready to combine"],
                'cancelled' => "Reading cancelled",
                'removed' => ":name removed",
                'moved' => ":name moved to position :position",
                'cleared' => "All files cleared",
                'merging' => "Combining your contacts",
                'mergeCancelled' => "Combining cancelled",
                'done' => "Download started",
                'failed' => "Your combined file could not be prepared",
            ],
            'errors' => [
                'failed' => "Something went wrong while reading. Try again.",
                'memory' => "This browser ran out of memory. Try fewer or smaller files.",
            ],
        ],
        'how' => [
            'eyebrow' => "How it works",
            'title' => "Several contact files, one address book",
            'steps' => [
                ['title' => "Add your files", 'body' => "Exports from an old phone, a new phone, iCloud, Google Contacts or Outlook. Put them in the order you want."],
                ['title' => "Choose the output", 'body' => "Keep each contact as it was written, or convert them all to one vCard version for an app that needs it."],
                ['title' => "Download one file", 'body' => "You are told what could not be included before you download, never after."],
            ],
        ],
        'people' => [
            'eyebrow' => "Files, not people",
            'title' => "Combining files is not the same as merging duplicates",
            'body' => "If Alice Martin is in both your old phone and your new phone, she appears twice in the combined file. Nothing is matched, removed or blended together, so no detail from one card ends up on another.",
            'note' => "Most address books can find and merge duplicates after you import the file.",
            'figure' => "Two files with the same contact become one file containing both cards",
            'old' => "Old phone.vcf",
            'new' => "New phone.vcf",
            'merged' => "merged-contacts.vcf",
            'count' => "4 contacts",
        ],
        'versions' => [
            'eyebrow' => "Versions",
            'title' => "Keep each version, or make them all the same",
            'preserve' => ['title' => "Preserve original versions", 'body' => "The default. Each card is copied as it was written, with its photos and custom properties. The result can mix versions, which some apps do not accept."],
            'convert' => ['title' => "Convert to one version", 'body' => "Every card is rewritten as vCard 3.0 or 4.0. Anything the chosen version cannot hold is listed, and you confirm before downloading."],
            'list' => "Versions you can add",
            'items' => [
                ['version' => "2.1", 'label' => "Older phones and Outlook"],
                ['version' => "3.0", 'label' => "Apple Contacts, iCloud, Google"],
                ['version' => "4.0", 'label' => "CardDAV servers and newer apps"],
            ],
        ],
        'privacy' => [
            'title' => "Your contacts never leave your device.",
            'body' => "Several address books together hold a lot of other people’s details. The merger reads and combines your files inside your browser, so none of it is sent anywhere.",
            'items' => [
                ['title' => "Combined in your browser", 'body' => "Your files are not uploaded to Monica or to anyone else. Photos stored as web links are never fetched."],
                ['title' => "Nothing is kept", 'body' => "Contacts are held in the page while you work and cleared when you start over or close the tab. Removing a file here does not delete it from your device."],
                ['title' => "No account", 'body' => "The merger is free. You never need to give an email address to download your file."],
            ],
        ],
        'cta' => [
            'title' => "One address book. One place for all your relationships.",
            'body' => "Bring your contacts together and keep track of the people who matter with Monica.",
            'link' => "Discover Monica",
        ],
        'tools' => [
            'eyebrow' => "More free tools",
            'title' => "What to do with the result",
            'body' => "Nothing is passed between tools, so you choose your file again there. That keeps your contacts out of links and browser storage.",
            'items' => [
                'vcardViewer' => ['title' => "vCard viewer", 'body' => "Read every contact and field in a VCF file without importing it."],
                'vcardToCsv' => ['title' => "vCard to CSV", 'body' => "Turn your combined file into a spreadsheet for Excel, Google Contacts or Outlook."],
                'csvToVcard' => ['title' => "CSV to vCard", 'body' => "Turn a spreadsheet of contacts into a VCF file your phone can import."],
            ],
        ],
        'faq' => [
            'title' => "Questions people ask",
            'items' => [
                ['q' => "Is it free?", 'a' => "Yes. There is no account to create and nothing behind a sign-up. You can combine up to 50 files, 50 MB in total."],
                ['q' => "Are my contacts uploaded?", 'a' => "No. Your files are read and combined in your browser. Nothing is sent to Monica or anywhere else, and nothing is stored after you start over or close the page."],
                ['q' => "Does merging remove duplicates?", 'a' => "No. If the same person is in two files, they appear twice in the result. This tool combines files, not people, so no detail from one card is ever moved onto another."],
                ['q' => "Can I combine different vCard versions?", 'a' => "Yes. By default each contact keeps its original version, so the result can mix 2.1, 3.0 and 4.0. Some apps do not accept a mixed file; in that case choose Convert to one version."],
                ['q' => "Can I keep photos and custom properties?", 'a' => "When you preserve original versions, embedded photos and custom properties are copied as they are. When you convert, anything the chosen version cannot hold is listed before you download. Photos stored as web links stay links and are never fetched."],
                ['q' => "Why might a record be skipped?", 'a' => "A record with no end marker or no version line is incomplete, and the tool does not guess how to repair it. You see how many records are affected and choose whether to continue with the rest."],
                ['q' => "Can I convert the combined file to CSV?", 'a' => "Yes. Open the combined file in the vCard to CSV converter."],
            ],
        ],
    ],

    'notFound' => [
        'title' => "Page not found.",
        'body' => "This address does not lead anywhere. It may have moved, or it may never have existed.",
    ],

    /**
     * The handbook (`_layouts/handbook`, `_partials/handbook/`). Read in the
     * locales listed in $handbookSlugs in config.php, so a locale that drops
     * out of that list can lose this block with its articles.
     *
     * The articles are Markdown in source/_handbook_<locale>/; this is only
     * the frame around them.
     */
    'handbook' => [
        'title' => "Our handbook",
        'intro' => "This handbook explains what I do, how I think and how I want to move this project forward. Brace yourself, it's very good. At least I think so.",
        'art' => "A panda reading a book, sitting between a pile of books and a cup of coffee",
        'contents' => "Table of contents",
        'sections' => [
            'general' => "General information",
            'product' => "Product",
            'engineering' => "Engineering",
            'community' => "Community and open source",
            'privacy' => "Privacy and security",
            'marketing' => "Marketing",
            'business' => "Running a business",
            'relationships' => "Human relationships",
        ],
        'articles' => ":count articles",
        'words' => ":count words",
        'minutes' => ":count min read",

        'actions' => [
            'label' => "Use this article elsewhere",
            'copy' => "Copy for LLM",
            'copied' => "Copied as Markdown",
            'markdown' => "View as Markdown",
            'claude' => "Open in Claude",
            'chatgpt' => "Open in ChatGPT",

            // The question each assistant is opened with. :url is the
            // article's Markdown file.
            'prompt' => "Read :url and help me understand it. I may have questions about it.",
        ],

        'writtenBy' => "Written by",
        'author' => "Régis Freyd",
        'authorRole' => "Co-founder",

        // :percent is the article's length as a share of the book's.
        'comparison' => "This represents only :percent of the number of words in :title by :author",

        // One book per article, picked from the article's slug, so the same
        // article always compares itself to the same book. Word counts are
        // rounded, as the comparison is.
        'books' => [
            ['title' => "Don Quixote", 'author' => "Miguel de Cervantes", 'words' => 430000],
            ['title' => "A Tale of Two Cities", 'author' => "Charles Dickens", 'words' => 135000],
            ['title' => "The Lord of the Rings", 'author' => "J.R.R. Tolkien", 'words' => 455000],
            ['title' => "The Little Prince", 'author' => "Antoine de Saint-Exupéry", 'words' => 16000],
            ['title' => "Harry Potter and the Philosopher's Stone", 'author' => "J.K. Rowling", 'words' => 77000],
            ['title' => "The Hobbit", 'author' => "J.R.R. Tolkien", 'words' => 95000],
            ['title' => "And Then There Were None", 'author' => "Agatha Christie", 'words' => 66000],
            ['title' => "Dream of the Red Chamber", 'author' => "Cao Xueqin", 'words' => 845000],
            ['title' => "The Catcher in the Rye", 'author' => "J.D. Salinger", 'words' => 73000],
            ['title' => "The Da Vinci Code", 'author' => "Dan Brown", 'words' => 138000],
        ],

        'factTitle' => "Random fact, so we don't die stupid",

        // One per article, picked from its slug like the book above.
        'facts' => [
            "The first computer virus was created in 1983 and was called 'Elk Cloner.' It infected Apple II computers via floppy disks.",
            "The first webcam was used at the University of Cambridge to monitor a coffee pot, ensuring researchers wouldn't make a wasted trip for an empty pot.",
            "The original name of Windows was 'Interface Manager.' Thankfully, they went with something catchier.",
            "The first website ever created is still online. It was created by Tim Berners-Lee in 1991 and is about the World Wide Web project itself.",
            "The Firefox logo isn’t a fox. It’s a red panda. The name 'Firefox' is a nickname for the red panda.",
            "The first email ever sent was by Ray Tomlinson to himself in 1971. It was a test message containing random letters.",
            "In the 1950s, computers were referred to as 'electronic brains,' and programming was considered 'women's work.'",
            "The term 'bug' in software originated when a real moth caused a malfunction in the Harvard Mark II computer in 1947.",
            "Amazon was originally called 'Cadabra,' as in 'abracadabra.' It was changed because it sounded too much like 'cadaver.'",
            "The first computer mouse was made of wood. It was invented by Doug Engelbart in 1964.",
            "There are more than 1.5 billion websites on the internet, but less than 200 million are active.",
            "The QWERTY keyboard layout was designed to slow down typing to prevent mechanical typewriters from jamming.",
            "The first domain ever registered was Symbolics.com on March 15, 1985. It's still active today.",
            "The '@' symbol was chosen for email addresses because it was rarely used in computing, so it wouldn't conflict with existing protocols.",
            "The term 'surfing the internet' was coined in 1992 by librarian Jean Armour Polly, who wrote an article titled 'Surfing the Internet.'",
            "CAPTCHA stands for 'Completely Automated Public Turing test to tell Computers and Humans Apart.'",
            "The first 1GB hard drive, announced in 1980, weighed over 500 pounds and cost $40,000.",
            "Google was initially called 'Backrub' because the system checked backlinks to estimate the importance of sites.",
            "The first YouTube video, titled 'Me at the zoo,' was uploaded on April 23, 2005, by one of the platform's co-founders, Jawed Karim.",
            "The most common password in 2023 is still '123456,' followed closely by 'password.'",
            "The original Space Invaders game caused a shortage of 100-yen coins in Japan due to its popularity.",
            "The first computer programmer was Ada Lovelace in the 1840s, before computers were even built.",
            "The term 'spam' for unwanted emails comes from a Monty Python sketch where the word is repeatedly mentioned.",
            "The first search engine ever was called 'Archie,' created in 1990 to index FTP sites.",
            "The first online transaction was a sale of marijuana between Stanford and MIT students in the early 1970s, over ARPANET.",
            "The longest-running computer program is the 'Doomsday Flight' simulation, running since 1973 to test airline software.",
            "The '404 error' was named after a room at CERN where the original web servers were located.",
            "The first computer game ever created was 'Spacewar!' in 1962, developed by Steve Russell at MIT.",
            "The word 'robot' comes from the Czech word 'robota,' meaning 'forced labor' or 'drudgery.'",
            "The '@' symbol is called 'snail' in Italian and 'monkey's tail' in Dutch.",
        ],
    ],

    /**
     * A guide (source/_guides_<locale>/): the line above its title, which is
     * also its social card's eyebrow, and the product panel beside it. The
     * rest of a guide's frame reuses the blog's copy.
     */
    'guide' => [
        'eyebrow' => "Guide",

        // The guides index (source/<locale>/<guides slug>.blade.php). Its
        // topics are named by `nav.resourcesMenu.guides.topics`.
        'index' => [
            'title' => "Guides",
            'lede' => "Practical ways to organize your life, relationships and memories. Each guide works with any tool, and shows how to do it in Monica too.",
        ],

        'tryMonica' => "Monica is a private place to remember the people in your life, what they tell you and the moments that matter. Self-host it, or let us run it.",

        // Above the section of a guide that shows how to do it in Monica.
        'inMonica' => "In Monica",

        // Beside the guide, how much of it is left to read, and how far in
        // the reader is (`:count` is a percentage).
        'minutesLeft' => ":count min left",
        'finished' => "Finished",
        'progress' => ":count%",

        // The checklist near the end of a guide, whose items are checkboxes.
        'checklist' => [
            'title' => "Your checklist",
            'done' => ":done of :total done",
        ],
    ],
];
