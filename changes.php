<?php

/**
 * Every change made to the marketing site, for /changes.
 *
 * One entry per change, in English whatever the page's language. `at` is UTC
 * ('Y-m-d H:i'). `pages` names the route keys it touched, or 'all' for a change
 * every page shows (the header, the footer, a style). The page sorts newest
 * first, so a new entry can go anywhere, though the top is where it reads best.
 *
 * Add an entry for every change to the site, and move `changes` in `lastmod`
 * in config.php to the same day. See .claude/skills/site-changes.
 */

return [
    ['at' => '2027-01-01 22:15', 'summary' => 'Added the press page, which lists what others have written and filmed about Monica since 2017, with a search, filters, the flag of each publication’s country, a press kit and a form to suggest a publication, and linked it from the footer, in every language.', 'pages' => ['press', 'all']],
    ['at' => '2027-01-01 22:14', 'summary' => 'Added a section to the homepage, between privacy and pricing, that names publications which have written about Monica and leads to the press page, in every language.', 'pages' => ['home']],
    ['at' => '2027-01-01 09:46', 'summary' => 'Published the post on why open source should stay open to external contributions in the age of AI, in every language.', 'pages' => ['blog']],
    ['at' => '2026-12-30 09:55', 'summary' => 'Published the New Year message from the Monica team, thanking the community and saying when development picks up again, in every language.', 'pages' => ['blog']],
    ['at' => '2026-12-18 13:07', 'summary' => 'Moved the post about our test suite running into Docker Hub’s pull limit to its real publication date, December 16, in every language.', 'pages' => ['blog']],
    ['at' => '2026-12-18 13:03', 'summary' => 'Published the post announcing Monica’s official plugins for ChatGPT and Claude, in every language.', 'pages' => ['blog']],
    ['at' => '2026-12-17 15:43', 'summary' => 'Published the post about writing birthdays and other yearly dates in the Chinese, Korean, Hebrew, Islamic or Persian calendar, in every language, and linked it with the post on smart lists.', 'pages' => ['blog']],
    ['at' => '2026-12-17 13:17', 'summary' => 'Published the post about our test suite running into Docker Hub’s pull limit and how we fixed it, in every language, and gave the code blocks of every post syntax colours that follow light and dark mode.', 'pages' => ['blog']],
    ['at' => '2026-12-17 11:31', 'summary' => 'Published the post about smart lists, which gather people for you as your contacts change, in every language, and linked it with the post on Keep in touch.', 'pages' => ['blog']],
    ['at' => '2026-12-17 10:45', 'summary' => 'Replaced the paginated blog with one list of every post, newest first, under a heading for each of the last six months and one for older posts, with the date, the title and the reading time on each row, and redirected the old numbered blog pages to it, in every language.', 'pages' => ['blog']],
    ['at' => '2026-12-17 10:29', 'summary' => 'Published the post about showing the Gravatar of contacts who have no photo, in every language.', 'pages' => ['blog']],
    ['at' => '2026-12-14 16:34', 'summary' => 'Published the post announcing that Monica’s documentation is now translated into more than 30 languages, with thanks to the contributors, in every language.', 'pages' => ['blog']],
    ['at' => '2026-12-14 15:45', 'summary' => 'Published the post announcing that Monica is now open to everyone, with no waiting list, in every language.', 'pages' => ['blog']],
    ['at' => '2026-12-14 15:28', 'summary' => 'Pointed the Sign up button and every other button to get started with Monica at the registration form instead of the preview page, and removed the note on the Dex, Folk and Mesh comparisons saying the public signup led to a waitlist.', 'pages' => ['all', 'compareDex', 'compareFolk', 'compareMesh']],
    ['at' => '2026-12-11 17:57', 'summary' => 'Pointed the Sign up button and every other button to get started with Monica at the new preview page instead of the registration form.', 'pages' => ['all']],
    ['at' => '2026-12-11 03:21', 'summary' => 'Added a Status link to the Company section of the footer, pointing at the page that shows whether Monica is up.', 'pages' => ['all']],
    ['at' => '2026-12-10 15:12', 'summary' => 'Listed the address of Monica’s MCP server and its documentation in /llms.txt, so an assistant reading the file can find the server and connect to it.', 'pages' => []],
    ['at' => '2026-12-10 02:15', 'summary' => 'Added a free vCard merger that combines several VCF files into one in the browser, keeping every contact as written or converting them all to one version, in every language, and linked it from the other tools, the Resources menu and the footer.', 'pages' => ['vcardMerger', 'vcardToCsv', 'csvToVcard', 'vcardViewer', 'all']],
    ['at' => '2026-12-10 01:29', 'summary' => 'Added a free vCard viewer that opens VCF files in the browser to search, filter and read every contact, custom fields included, and save one record exactly as written, in every language, and linked it from the Resources menu, the footer and both converters.', 'pages' => ['vcardViewer', 'vcardToCsv', 'csvToVcard', 'all']],
    ['at' => '2026-12-10 00:43', 'summary' => 'Added a free CSV to vCard converter that matches the columns of a spreadsheet to contact fields and writes one VCF file in the browser, in every language, linked it from the Resources menu and the footer, and linked the two converters to each other.', 'pages' => ['csvToVcard', 'vcardToCsv', 'all']],
    ['at' => '2026-12-09 23:21', 'summary' => 'Added a free vCard to CSV converter that reads contact files in the browser, for a spreadsheet, Google Contacts or Outlook, in every language, and linked it from the Resources menu and the footer.', 'pages' => ['vcardToCsv', 'all']],
    ['at' => '2026-12-09 20:56', 'summary' => 'Brought the footer up to date: a Features section with People, Possessions and Knowledge above Developers, which now also links to the API and MCP page, the self-hosting guide and the issue tracker, plus Guides under Company, a sign-in link under Product, and the Monica mark leading back to the homepage.', 'pages' => ['all']],
    ['at' => '2026-12-09 20:33', 'summary' => 'Published a post on the Keep in touch board, where everybody in a vault is sorted by how often you want to reconnect, in every language, and linked it with the post on Keep in touch.', 'pages' => ['blog']],
    ['at' => '2026-12-09 15:14', 'summary' => 'Removed the last mentions of Monica v3: the personal CRM page now describes records you shape yourself, and the history on the about page calls the 2026 rewrite the new Monica.', 'pages' => ['personalCrm', 'about']],
    ['at' => '2026-12-09 15:11', 'summary' => 'Removed the Monica v3 page in every language, along with its link in the footer and the button to it on the personal CRM page. Its old addresses now lead to the homepage.', 'pages' => ['all']],
    ['at' => '2026-12-09 14:34', 'summary' => 'Redesigned the Resources menu in the header: it lists every guide under its topic beside the comparisons, and Blog is back as a link of its own between Resources and Docs.', 'pages' => ['all']],
    ['at' => '2026-12-09 13:55', 'summary' => 'Gave every guide its illustration beside the headline: two pandas at their garden desk by day, and at a signpost between a personal CRM and a traditional one by night.', 'pages' => ['all']],
    ['at' => '2026-12-09 13:26', 'summary' => 'Published the tenth guide, Why you should own your personal data, in every language, and pointed Privacy & data ownership in the Resources menu at it, the first guide of that topic.', 'pages' => ['all']],
    ['at' => '2026-12-09 13:11', 'summary' => 'Published the ninth guide, How to connect Claude to your personal data, in every language, and pointed AI & personal memory in the Resources menu at it, as the newest guide of that topic.', 'pages' => ['all']],
    ['at' => '2026-12-09 12:52', 'summary' => 'Published the eighth guide, How to give ChatGPT a persistent memory, in every language, and pointed AI & personal memory in the Resources menu at it, the first guide of that topic.', 'pages' => ['all']],
    ['at' => '2026-12-09 12:41', 'summary' => 'Published the seventh guide, How to build a personal knowledge base, in every language, and pointed Personal knowledge in the Resources menu at it, as the newest guide of that topic.', 'pages' => ['all']],
    ['at' => '2026-12-09 12:31', 'summary' => 'Published the sixth guide, How to document your life without turning it into a full-time job, in every language, the first under Personal knowledge, which the Resources menu and the guides page now list.', 'pages' => ['all']],
    ['at' => '2026-12-09 12:16', 'summary' => 'Published the fifth guide, Personal CRM vs traditional CRM: what\'s the difference?, in every language, listed it on the guides page, and pointed Relationships & people in the Resources menu at it, as the newest guide of that topic.', 'pages' => ['all']],
    ['at' => '2026-12-09 00:11', 'summary' => 'Redrew every guide after the Guide Article design: a larger header with room for an illustration, the contents beside the guide following the section being read, reading progress, the Monica section on a band of its own with numbered steps, tips as cards, a FAQ that opens question by question and a checklist you can tick.', 'pages' => ['guides']],
    ['at' => '2026-12-08 23:30', 'summary' => 'Published the fourth guide, How to create a home inventory, in every language, the first under Home and possessions, which the Resources menu and the guides page now list.', 'pages' => ['all']],
    ['at' => '2026-12-08 23:17', 'summary' => 'Published the third guide, How to organize your personal contacts, in every language, listed it on the guides page and linked it from the birthdays guide.', 'pages' => ['guides']],
    ['at' => '2026-12-08 21:28', 'summary' => 'Added a guides page listing every guide by topic, linked from Guides and Browse all guides in the Resources menu.', 'pages' => ['guides']],
    ['at' => '2026-12-08 21:13', 'summary' => 'Published the second guide, How to remember birthdays and anniversaries, in every language.', 'pages' => ['all']],
    ['at' => '2026-12-08 20:41', 'summary' => 'Published the first guide, How to keep in touch with friends as an adult, in every language, and linked it from Guides in the Resources menu.', 'pages' => ['all']],
    ['at' => '2026-12-08 19:53', 'summary' => 'Added a Resources menu to the header, between Pricing and Docs, holding the blog with its three latest posts, the comparisons, and the guides to come, in place of the Blog link.', 'pages' => ['all']],
    ['at' => '2026-12-08 16:34', 'summary' => 'Published the post about Keep in touch, which suggests when to reconnect with someone.', 'pages' => ['blog']],
    ['at' => '2026-12-04 18:20', 'summary' => 'Published the post with news from the public beta.', 'pages' => ['blog']],
    ['at' => '2026-11-26 16:23', 'summary' => 'Redirected the old blog, API and download addresses, which had no language prefix, to the blog in English, the API reference and the homepage.', 'pages' => ['blog', 'api']],
    ['at' => '2026-11-26 15:35', 'summary' => 'Added the changes page, linked from the footer, listing every change made to the website.', 'pages' => ['changes']],
    ['at' => '2026-11-26 15:24', 'summary' => 'Added the Monica vs Dex, Monica vs folk and Monica vs Mesh comparison pages, with a Comparisons column in the footer.', 'pages' => ['compareDex', 'compareFolk', 'compareMesh']],
    ['at' => '2026-11-26 14:40', 'summary' => 'Redirected the old features index to the people page in every language.', 'pages' => ['people']],
    ['at' => '2026-11-25 21:34', 'summary' => 'Published the post about deleting several people, or changing their category, at once.', 'pages' => ['blog']],
    ['at' => '2026-11-25 20:30', 'summary' => 'Added feature posts to the blog and published the post about changing the template of a contact.', 'pages' => ['blog']],
    ['at' => '2026-11-25 14:32', 'summary' => 'Added a language menu beside the star count in the header, and tooltips on the GitHub and theme buttons.', 'pages' => ['all']],
    ['at' => '2026-11-25 14:25', 'summary' => 'Posts that no longer describe Monica now carry a notice above their body.', 'pages' => ['blog']],
    ['at' => '2026-11-24 20:53', 'summary' => 'Added the sales page, a docs menu in the header and a post about the new website.', 'pages' => ['sales', 'blog']],
    ['at' => '2026-11-24 19:09', 'summary' => 'Redesigned the whole website on the new design system, in eight languages.', 'pages' => ['all']],
    ['at' => '2026-11-20 18:24', 'summary' => 'Added the support page, with a contact address that scrapers cannot read.', 'pages' => ['support']],
    ['at' => '2026-11-20 18:01', 'summary' => 'Allowed the API, MCP and integrations in the legal pages, and described how to connect an assistant.', 'pages' => ['privacy', 'terms']],
    ['at' => '2026-11-16 20:08', 'summary' => 'Published the post announcing that the new version is ready for testing.', 'pages' => ['blog']],
    ['at' => '2026-10-26 12:09', 'summary' => 'Announced that registration is closed.', 'pages' => ['home']],
    ['at' => '2026-09-02 23:42', 'summary' => 'Published the post on modeling relationships between people.', 'pages' => ['blog']],
    ['at' => '2026-08-31 22:50', 'summary' => 'Published the post on the database browser we built for Laravel.', 'pages' => ['blog']],
    ['at' => '2026-08-31 22:37', 'summary' => 'Linked the RSS feed from the blog index.', 'pages' => ['blog']],
    ['at' => '2026-08-30 15:18', 'summary' => 'Published the post announcing that Monica is being rebuilt, in six languages.', 'pages' => ['blog']],
    ['at' => '2026-08-30 15:09', 'summary' => 'Removed the extra space above the first post on the blog index.', 'pages' => ['blog']],
    ['at' => '2026-08-23 18:11', 'summary' => 'Added the personal CRM guide, in six languages.', 'pages' => ['personalCrm']],
    ['at' => '2026-08-07 21:40', 'summary' => 'Improved the French wording across the site.', 'pages' => ['all']],
];
