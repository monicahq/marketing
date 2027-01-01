<?php

use Illuminate\Support\Arr;

/**
 * Site configuration and the helper functions every template uses.
 *
 * Anything declared here as a closure becomes a method on $page, called with
 * the page as its first argument: `$page->t('hero.title')` runs the 't' closure
 * below. That is Jigsaw's extension point, and it is where the multilingual
 * behaviour lives, because Jigsaw has no locale routing of its own.
 */

$locales = ['en', 'fr', 'de', 'es', 'pt', 'nl', 'zh', 'ru'];

/** How many posts the RSS feed carries. The blog index lists every post. */
$perFeed = 20;

/**
 * A front-matter date as the ISO string a crawler wants.
 *
 * YAML reads an unquoted `date: 2018-10-12` as a date and hands it over as a
 * Unix timestamp; a quoted one stays a string. Both shapes arrive here, and
 * both leave as Y-m-d.
 */
$isoDay = fn ($value) => is_numeric($value)
    ? date('Y-m-d', (int) $value)
    : (string) $value;

/**
 * Gives every image in a rendered post body the attributes Markdown has no
 * syntax for: its intrinsic size, lazy loading and asynchronous decoding.
 *
 * `![alt](src)` is the whole of what an author can say, so the alternative to
 * doing this here is 195 Markdown files full of raw `<img>` tags, each
 * repeating a number that is already a fact about the file on disk. The
 * numbers are read from the file itself with getimagesize(), once per path
 * per build, which is what keeps them true when an image is re-exported.
 *
 * Width and height are what stop the page jumping as each screenshot arrives:
 * the browser can reserve the right box before it has a single byte of the
 * image. The CSS still sizes it (`width: 100%; height: auto` in prose.css), so
 * the attributes only ever supply the ratio.
 *
 * `loading="lazy"` on all of them, unconditionally, because every one of these
 * images is inside a post body, under a title, a lede and a byline. There is
 * no such thing as an above-the-fold image in this collection.
 *
 * An image whose file is missing keeps its markup and loses only the
 * dimensions. Nothing is hidden by that: `src` values are checked against the
 * build by scripts/links/check.php, which fails on the file that is not there
 * rather than on the attribute that could not be worked out.
 */
$imageAttributes = function (string $html): string {
    static $sizes = [];

    return preg_replace_callback('/<img\b([^>]*?)\s*\/?>/i', function ($match) use (&$sizes) {
        $attributes = rtrim($match[1]);

        if (! preg_match('/\bsrc="([^"]+)"/i', $attributes, $src)) {
            return $match[0];
        }

        $path = __DIR__ . '/source' . $src[1];

        if (! array_key_exists($path, $sizes)) {
            $sizes[$path] = is_file($path) ? (getimagesize($path) ?: null) : null;
        }

        if ($sizes[$path] && ! preg_match('/\bwidth=/i', $attributes)) {
            $attributes .= " width=\"{$sizes[$path][0]}\" height=\"{$sizes[$path][1]}\"";
        }

        return "<img{$attributes} loading=\"lazy\" decoding=\"async\">";
    }, $html);
};

/**
 * Colours the fenced code blocks of a post's rendered body, at build time.
 *
 * Markdown renders a fence as `<pre><code class="language-yaml">` with its
 * text already escaped. The text is decoded, handed to highlight.php under
 * the fence's own language, and written back as `<span class="hljs-…">`
 * pieces, with `hljs` added to the class. The colours of those classes are
 * design tokens, in prose.css, so they follow dark mode like everything else
 * and nothing runs in the reader's browser.
 *
 * A fence with no language, or one highlight.php does not know (`text`,
 * `csv`), is left exactly as it was: the library throws, and the block keeps
 * its plain markup. Only the HTML changes: the Markdown copy of the post is
 * written from the source file, so it never sees a span.
 */
$highlightCode = function (string $html): string {
    static $highlighter = null;

    return preg_replace_callback(
        '/<pre><code class="language-([\w+-]+)">(.*?)<\/code><\/pre>/s',
        function ($match) use (&$highlighter) {
            $highlighter ??= new \Highlight\Highlighter();

            try {
                $code = html_entity_decode($match[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $result = $highlighter->highlight($match[1], $code);
            } catch (\DomainException) {
                return $match[0];
            }

            return "<pre><code class=\"language-{$match[1]} hljs\">{$result->value}</code></pre>";
        },
        $html,
    );
};

/**
 * Turns every image in a feature post's rendered body into a screenshot the
 * reader can open full screen.
 *
 * Each `<img>` becomes a `<figure>`: the image wrapped in a link to its own
 * file, and, when the Markdown gave the image a title (`![alt](src "Caption")`),
 * that title as the caption under it. The link is what makes this work without
 * JavaScript, where it simply opens the file; with it, app.js catches the click
 * and opens the image in the lightbox instead (`data-lightbox`). A Markdown
 * image is the only thing an author can write, so this is done on the rendered
 * HTML rather than asked of every post.
 *
 * Markdown puts a lone image in a paragraph of its own, and a figure is not
 * allowed inside a paragraph, so that paragraph is dropped around it.
 *
 * Runs after $imageAttributes, so the image already carries its dimensions.
 * `$label` is the screen reader text added to the link ("View full screen").
 */
$screenshotFigures = function (string $html, string $label): string {
    $html = preg_replace_callback('/<img\b([^>]*)>/i', function ($match) use ($label) {
        $attributes = $match[1];

        if (! preg_match('/\bsrc="([^"]+)"/i', $attributes, $src)) {
            return $match[0];
        }

        $caption = preg_match('/\btitle="([^"]*)"/i', $attributes, $title) ? $title[1] : '';
        $attributes = preg_replace('/\s*\btitle="[^"]*"/i', '', $attributes);

        return '<figure>'
            . "<a href=\"{$src[1]}\" data-lightbox data-turbo=\"false\">"
            . "<img{$attributes}>"
            . '<span class="sr-only">' . e($label) . '</span>'
            . '</a>'
            . ($caption !== '' ? "<figcaption>{$caption}</figcaption>" : '')
            . '</figure>';
    }, $html);

    return preg_replace('/<p>\s*(<figure>.*?<\/figure>)\s*<\/p>/s', '$1', $html);
};

/**
 * Everything a posts collection is, apart from where it reads and where it
 * writes. Shared by all five, so a change to the sort order or to a helper
 * cannot land in one language and miss the other four.
 */
$postSettings = [
    'extends' => '_layouts.post',

    /**
     * Newest first, everywhere the collection is read. Dates are days, so two
     * posts published the same day would otherwise come out in whatever order
     * the file system lists them. The file name, which starts with the date and
     * is read backwards like the date is, makes that order the same everywhere.
     */
    'sort' => ['-date', '-filename'],

    /**
     * How many posts the feed carries: a reader subscribing today gets the
     * last two years and picks up the rest from the site. Every item carries
     * its full body, so the number is also what keeps the file reasonable.
     */
    'perFeed' => $perFeed,

    /**
     * Jigsaw writes each post a second time as plain Markdown, next to its
     * page: /fr/blog/life-events/ and /fr/blog/life-events.md. A setting of
     * the collection, so every post in every language gets one without a line
     * in its front matter. The title becomes its first heading; a contents
     * list would only repeat the post's own headings.
     *
     * Each post page links to its file (see `postMarkdownPath`), which is what
     * makes the dead-link check fail a build where a post lost its Markdown.
     */
    'output_markdown' => ['table_of_contents' => false],

    /** Names the SEO shape in _partials/seo.blade.php, as `page` does elsewhere. */
    'page' => 'post',

    /**
     * 200 words a minute, floored at one, so a two-paragraph post does not
     * advertise "0 min". Counted on the rendered body with the tags removed,
     * which is the closest thing to what a reader reads.
     *
     * Counted on the translated body, so a German page states how long the
     * German text takes, which is the only number that is true on that page.
     *
     * Chinese has no spaces between words, so `str_word_count` sees almost
     * nothing in it. Its characters are counted on their own, at 300 a
     * minute, and the Latin words left once they are removed (product names,
     * code) at the usual rate.
     */
    'readingMinutes' => function ($post) {
        $text = strip_tags($post->getContent());
        $characters = preg_match_all('/\p{Han}/u', $text);
        $text = preg_replace('/\p{Han}/u', ' ', $text);

        // str_word_count only knows Latin letters, so a Russian post would
        // count as almost no words at all. Cyrillic words are counted on
        // their own and taken out before it runs.
        $cyrillic = preg_match_all('/\p{Cyrillic}+/u', $text);
        $words = $cyrillic + str_word_count(preg_replace('/\p{Cyrillic}+/u', ' ', $text));

        return max(1, (int) ceil($characters / 300 + $words / 200));
    },

    /**
     * The publication date as the ISO string the front matter holds.
     *
     * YAML reads an unquoted `date: 2018-10-12` as a date and hands it
     * over as a Unix timestamp, which sorts correctly and renders as
     * ten digits. Everything that shows a date or hands one to a
     * crawler goes through here instead of touching `date` directly.
     *
     * Deliberately not localised. It is set in the mono face as
     * metadata, it reads the same in every language, and it is the
     * one fact on the page a reader may want to compare or copy.
     */
    'isoDate' => function ($post) use ($isoDay) {
        return $isoDay($post->date);
    },

    /**
     * When this post was last meaningfully changed, for the sitemap's lastmod.
     *
     * `updated` in the front matter when a post has been corrected, rewritten
     * or retranslated, the publication date otherwise, because a post nobody
     * has touched was last modified when it was published.
     *
     * Read per locale rather than per slug, so a French translation fixed on
     * its own says so and the four other languages keep the date they had.
     * That is the only reason `updated` is front matter and not a shared fact
     * like the slug: it is the one thing about a post that legitimately
     * differs between the five files.
     *
     * Only set it for a change a reader would notice. A typo fixed in a
     * heading is not a reason to tell every crawler the article is new.
     */
    'lastmodDate' => function ($post) use ($isoDay) {
        return $post->updated ? $isoDay($post->updated) : $post->isoDate();
    },

    /** The same date as RFC 2822, which is the only format RSS accepts. */
    'rfcDate' => function ($post) {
        $timestamp = is_numeric($post->date) ? (int) $post->date : strtotime((string) $post->date);

        return date(DATE_RSS, $timestamp);
    },

    /**
     * The rendered body as the page shows it: every image carrying its
     * own dimensions, lazy loading and asynchronous decoding.
     *
     * See $imageAttributes above for why that is done here rather than
     * written into the Markdown.
     */
    'bodyHtml' => function ($post) use ($imageAttributes, $screenshotFigures, $highlightCode) {
        $html = $highlightCode($imageAttributes($post->getContent()));

        if (! $post->isFeature()) {
            return $html;
        }

        // A feature post opens on its main screenshot, which lives in the
        // front matter rather than the body so the index, the page and the
        // social card can all find it. It goes through the same figure as the
        // screenshots in the steps, so they look and open the same way.
        $shot = $post->screenshot;
        $hero = sprintf(
            '<p><img src="%s" alt="%s" title="%s"></p>',
            e($shot['src']),
            e($shot['alt']),
            e($shot['caption'] ?? ''),
        );

        return $screenshotFigures($imageAttributes($hero) . $html, $post->t('blog.feature.viewFullScreen'));
    },

    /**
     * Whether the post is about a feature that just shipped in the app.
     *
     * A post opts in with `category: feature` in its front matter, and every
     * other post is an ordinary one: an announcement, an essay, a release
     * note. A feature post carries more front matter than the others, and
     * this is where it is checked, so a feature post missing its screenshot or
     * its links fails the build naming the file instead of rendering half a
     * page. Any other value of `category` fails too, because a typo there
     * would otherwise quietly turn a feature post into an ordinary one.
     *
     * Front matter of a feature post:
     *
     *   category: feature
     *   icon: layers                   # a name from _partials/icon, for the related list
     *   screenshot:
     *     src: /assets/images/blog/<date>-<slug>-preview.webp
     *     alt: What the screenshot shows
     *     caption: The line under it   # optional
     *   pullRequest: 8014              # in monicahq/monica
     *   docs: https://my.monicahq.com/docs/en/...
     *   related: [other-feature-slug]  # optional, other posts' slugs
     */
    'isFeature' => function ($post) {
        if ($post->category === null) {
            return false;
        }

        $where = "post '{$post->slug}' ({$post->locale})";

        if ($post->category !== 'feature') {
            throw new RuntimeException("Unknown category '{$post->category}' on {$where}. The only category is 'feature'.");
        }

        foreach (['icon', 'pullRequest', 'docs'] as $key) {
            if (! $post->{$key}) {
                throw new RuntimeException("Feature {$where} needs '{$key}' in its front matter.");
            }
        }

        if (! isset($post->screenshot['src'], $post->screenshot['alt'])) {
            throw new RuntimeException("Feature {$where} needs a 'screenshot' with 'src' and 'alt' in its front matter.");
        }

        return true;
    },

    /** The pull request in the application's repository that shipped the feature. */
    'pullRequestUrl' => function ($post) {
        return $post->links['github'] . '/pull/' . (int) $post->pullRequest;
    },

    /**
     * The other feature posts this one points to, in the order the front
     * matter lists them, from the same locale's archive. A slug that names no
     * post fails the build rather than vanishing from the list.
     */
    'relatedPosts' => function ($post, $posts) {
        return collect($post->related ?? [])->map(function ($slug) use ($post, $posts) {
            return $posts->first(fn ($item) => $item->slug === $slug)
                ?? throw new RuntimeException("Post '{$post->slug}' ({$post->locale}) lists '{$slug}' as related, and there is no such post.");
        });
    },

    /**
     * The post body, with every URL made absolute, for the feed.
     *
     * A feed is read somewhere else: in a reader, in an email digest,
     * on another domain. Root-relative markup that resolves perfectly
     * on the site resolves against whatever host is displaying it,
     * which is how a feed ends up full of broken screenshots. Both
     * `src` and `href` are rewritten, so images and internal links
     * survive the trip.
     *
     * Built on `bodyHtml`, so a subscriber gets the same dimensions the
     * page has. A reader that ignores `loading` is no worse off for
     * having been told.
     */
    'feedContent' => function ($post) {
        // A feed reader has no lightbox and no stylesheet, so the screen
        // reader text on a feature post's screenshots would show as text.
        $html = preg_replace('/<span class="sr-only">.*?<\/span>/s', '', $post->bodyHtml());

        return preg_replace_callback(
            '/\b(src|href)="(\/[^"]*)"/',
            fn ($match) => $match[1] . '="' . $post->absolute($match[2]) . '"',
            $html,
        );
    },

    /**
     * The author's photo, or null for an author without one, who keeps the
     * initials. Keyed by the `author` front matter exactly as the posts
     * spell it. The files are 96px squares, three times the largest circle
     * they are drawn in (32px under a post title), cut from the 460px
     * originals in the application's repository.
     */
    'authorAvatar' => function ($post) {
        return [
            'Regis Freyd' => '/assets/images/authors/regis.webp',
            'Alexis Saettler' => '/assets/images/authors/alexis.webp',
        ][$post->author] ?? null;
    },

    /** "Regis Freyd" becomes "RF", for the avatar circle. */
    'authorInitials' => function ($post) {
        return collect(preg_split('/\s+/', trim($post->author)))
            ->filter()
            ->take(2)
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    },
];

/**
 * The handbook's slug in each locale it exists in.
 *
 * Written in every locale. Unlike every other page, it lists the locales the
 * handbook has actually been written in, and both the route below and the
 * collections are built from it, so a locale can drop out by losing its slug
 * here and its directory of articles, `source/_handbook_fr/`. The sitemap,
 * hreflang and the locale picker read the route's own locales, so none of them
 * offers a handbook in a language that has none. The article slugs are the
 * same in every language, as the blog's are.
 */
$handbookSlugs = [
    'en' => 'handbook',
    'fr' => 'manuel',
    'de' => 'handbuch',
    'es' => 'manual',
    'pt' => 'manual',
    'nl' => 'handboek',
    'zh' => 'handbook',
    'ru' => 'rukovodstvo',
];

/**
 * Everything a handbook collection is, apart from its locale and its path.
 * Shared by every locale, like $postSettings, so they cannot drift apart.
 */
$handbookSettings = [
    'extends' => '_layouts.handbook-article',

    /** Within a section. The sections themselves are ordered by `handbookSections`. */
    'sort' => 'order',

    /** Names the SEO shape in _partials/seo.blade.php, as `page` does elsewhere. */
    'page' => 'handbookArticle',

    /**
     * Jigsaw writes each article a second time as plain Markdown, next to its
     * page: /en/handbook/principles/ and /en/handbook/principles.md. That file
     * is what "View as Markdown" opens and what the two assistants are asked
     * to read. The title becomes its first heading; a contents list would only
     * repeat the three headings the longest article has.
     */
    'output_markdown' => ['table_of_contents' => false],

    /**
     * Words in the rendered body, tags removed, which is what a reader reads.
     *
     * str_word_count only knows Latin letters, so Cyrillic words are counted
     * on their own, and each Chinese character counts as one, the way a
     * Chinese text is measured. The blog's readingMinutes() splits them the
     * same way.
     */
    'wordCount' => function ($article) {
        $text = html_entity_decode(strip_tags($article->getContent()), ENT_QUOTES, 'UTF-8');
        $characters = preg_match_all('/\p{Han}/u', $text);
        $text = preg_replace('/\p{Han}/u', ' ', $text);
        $cyrillic = preg_match_all('/\p{Cyrillic}+/u', $text);

        return $characters + $cyrillic + str_word_count(preg_replace('/\p{Cyrillic}+/u', ' ', $text));
    },

    /** 200 words or 300 Chinese characters a minute, floored at one, as the blog counts them. */
    'readingMinutes' => function ($article) {
        $text = html_entity_decode(strip_tags($article->getContent()), ENT_QUOTES, 'UTF-8');
        $characters = preg_match_all('/\p{Han}/u', $text);

        return max(1, (int) round($characters / 300 + ($article->wordCount() - $characters) / 200));
    },

    /**
     * The article as Markdown, in the same shape as the .md file Jigsaw
     * writes: the title as a heading, then the body as it was written. For the
     * "Copy for LLM" button, which cannot fetch the file and still count as a
     * click for the clipboard in every browser.
     */
    'markdown' => function ($article) {
        $file = collect(glob(__DIR__ . "/source/_handbook_{$article->locale}/*.md"))
            ->first(fn ($path) => preg_match('/^slug:\s*' . preg_quote($article->slug, '/') . '\s*$/m', file_get_contents($path)));

        $body = $file ? preg_replace('/\A---.*?^---\s*/sm', '', file_get_contents($file)) : '';

        return "# {$article->title}\n\n" . trim($body) . "\n";
    },

    /** For the sitemap. `updated` is required: there is no publication date to fall back to. */
    'lastmodDate' => function ($article) use ($isoDay) {
        return $isoDay($article->updated);
    },
];

/**
 * The guides' prefix in each locale: /en/guides/<slug>/, /de/ratgeber/<slug>/.
 * Every locale has the guides, so this is the whole list. Translated like any
 * other slug, transliterated for Russian, English for Chinese. The prefix
 * itself is the guides index, source/<locale>/<slug>.blade.php.
 */
$guideSlugs = [
    'en' => 'guides',
    'fr' => 'guides',
    'de' => 'ratgeber',
    'es' => 'guias',
    'pt' => 'guias',
    'nl' => 'gidsen',
    'zh' => 'guides',
    'ru' => 'gaydy',
];

/**
 * Everything a guides collection is, apart from its locale and its path.
 *
 * A guide is a long practical article ("How to keep in touch with friends as
 * an adult"), one Markdown file per locale in source/_guides_<locale>/, with
 * the same slug in every language, as a post has. It borrows the blog's
 * helpers rather than repeating them: a guide is dated, signed and read like
 * a post, it only lives somewhere else and is not part of the blog's archive.
 *
 * Front matter: `title`, `slug`, `description`, `topic` (a key of
 * `guideTopics`), `author` (spelled as `authorAvatar()` knows it), `date`,
 * and optionally `updated` and `card` (see `ogImage()`).
 */
$guideSettings = [
    'extends' => '_layouts.guide',

    /**
     * Newest first, which is what the Resources menu reads. Dates are days, so
     * two guides published the same day are ordered by file name, rather than
     * by whatever order the file system lists them in.
     */
    'sort' => ['-date', 'filename'],

    /** Names the SEO shape in _partials/seo.blade.php, as `page` does elsewhere. */
    'page' => 'guide',

    /**
     * Written a second time as plain Markdown next to its page, as a post is:
     * /en/guides/how-to-keep-in-touch-with-friends.md.
     */
    'output_markdown' => ['table_of_contents' => false],

    'readingMinutes' => $postSettings['readingMinutes'],
    'isoDate' => $postSettings['isoDate'],
    'lastmodDate' => $postSettings['lastmodDate'],
    'authorAvatar' => $postSettings['authorAvatar'],
    'authorInitials' => $postSettings['authorInitials'],

    /**
     * The rendered body as the page shows it: every image given its size and
     * lazy loading, then turned into a captioned figure that opens full
     * screen, as a feature post's screenshots are (see $screenshotFigures).
     */
    'bodyHtml' => function ($guide) use ($imageAttributes, $screenshotFigures) {
        return $screenshotFigures($imageAttributes($guide->getContent()), $guide->t('blog.feature.viewFullScreen'));
    },

    /**
     * The body as the Guide Article design draws it, from nothing but the
     * Markdown every guide already has, so a guide's author writes plain
     * Markdown and its Markdown copy stays plain. _layouts/guide.blade.php
     * calls it and gets the introduction, the sections and their contents.
     *
     * Every h2 opens a section. "3. Make reaching out a small action" has its
     * number drawn apart from its words. The rest is recognised by shape, the
     * same way in every language:
     *
     *   - the section whose heading names Monica is the "In Monica" band, and
     *     its h3 are numbered steps;
     *   - a section whose h3 all end in a question mark is the FAQ, each
     *     question a native <details>, the first one open;
     *   - the list in the section just before the FAQ is the checklist, each
     *     item a checkbox;
     *   - the section just after the FAQ is the closing, drawn larger;
     *   - a blockquote opening on bold words ("**Try this:**") is a tip, any
     *     other is a message somebody might send;
     *   - three or more paragraphs in a row opening on bold words ("**Keeping
     *     score.** Friendships are not...") are a numbered list of points.
     *
     * `$marks` holds the HTML of the icons and the mark, rendered by the
     * layout through the icon partial, which a closure here cannot include.
     */
    'guideSections' => function ($guide, array $marks) {
        $previous = libxml_use_internal_errors(true);
        $doc = new DOMDocument();
        $doc->loadHTML(
            '<?xml encoding="utf-8"?><div>' . $guide->bodyHtml() . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD,
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementsByTagName('div')->item(0);
        $text = fn (DOMNode $node) => trim(preg_replace('/\s+/u', ' ', $node->textContent));
        $html = fn (DOMNode $node) => $doc->saveHTML($node);
        $inner = function (DOMNode $node) use ($html) {
            $out = '';
            foreach ($node->childNodes as $child) {
                $out .= $html($child);
            }

            return $out;
        };

        // Whether a paragraph opens on bold words: a tip, or one of a run of points.
        $opensBold = function (DOMNode $node) {
            if (! $node instanceof DOMElement || $node->nodeName !== 'p') {
                return false;
            }
            foreach ($node->childNodes as $child) {
                if ($child instanceof DOMText && trim($child->textContent) === '') {
                    continue;
                }

                return $child instanceof DOMElement && $child->nodeName === 'strong';
            }

            return false;
        };

        // Headings slug to nothing in Chinese and collide in Russian, so a
        // repeated or empty id is numbered rather than shared.
        $used = [];
        $id = function (string $heading) use (&$used) {
            $slug = Illuminate\Support\Str::slug($heading) ?: 'section';
            $used[$slug] = ($used[$slug] ?? 0) + 1;

            return $used[$slug] > 1 || $slug === 'section' ? "{$slug}-{$used[$slug]}" : $slug;
        };

        // The top-level elements, cut at each h2.
        $intro = [];
        $sections = [];
        foreach (iterator_to_array($root->childNodes) as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }
            if ($node->nodeName === 'h2') {
                $sections[] = ['heading' => $node, 'nodes' => []];
            } elseif ($sections) {
                $sections[count($sections) - 1]['nodes'][] = $node;
            } else {
                $intro[] = $node;
            }
        }

        // A run of nodes, with its tips, messages, tables and points redrawn.
        $render = function (array $nodes) use ($html, $inner, $opensBold, $marks) {
            $out = '';
            for ($i = 0, $n = count($nodes); $i < $n; $i++) {
                $node = $nodes[$i];

                $run = 0;
                while ($i + $run < $n && $opensBold($nodes[$i + $run])) {
                    $run++;
                }
                if ($run >= 3) {
                    $out .= '<ol class="mn-guide-points">';
                    for ($k = 0; $k < $run; $k++) {
                        $number = str_pad((string) ($k + 1), 2, '0', STR_PAD_LEFT);
                        $out .= "<li><span class=\"mn-guide-points-number\" aria-hidden=\"true\">{$number}</span><p>" . $inner($nodes[$i + $k]) . '</p></li>';
                    }
                    $out .= '</ol>';
                    $i += $run - 1;

                    continue;
                }

                if ($node->nodeName === 'blockquote') {
                    $first = null;
                    foreach ($node->childNodes as $child) {
                        if ($child instanceof DOMElement) {
                            $first = $child;
                            break;
                        }
                    }
                    $out .= $first && $opensBold($first)
                        ? '<aside class="mn-guide-tip"><span class="mn-guide-tip-icon">' . $marks['tip'] . '</span><div>' . $inner($node) . '</div></aside>'
                        : '<div class="mn-guide-message"><blockquote>' . $inner($node) . '</blockquote></div>';

                    continue;
                }

                if ($node->nodeName === 'table') {
                    $out .= '<div class="mn-guide-table">' . $html($node) . '</div>';

                    continue;
                }

                $out .= $html($node);
            }

            return $out;
        };

        // The nodes of a section split at its h3: what comes before the
        // first one, then each h3 with what follows it.
        $byH3 = function (array $nodes) {
            $lead = [];
            $parts = [];
            foreach ($nodes as $node) {
                if ($node->nodeName === 'h3') {
                    $parts[] = ['heading' => $node, 'nodes' => []];
                } elseif ($parts) {
                    $parts[count($parts) - 1]['nodes'][] = $node;
                } else {
                    $lead[] = $node;
                }
            }

            return [$lead, $parts];
        };

        $monica = null;
        $faq = null;
        foreach ($sections as $s => $section) {
            [, $parts] = $byH3($section['nodes']);
            if ($monica === null && str_contains($text($section['heading']), 'Monica')) {
                $monica = $s;
            } elseif ($faq === null && count($parts) >= 2 && collect($parts)->every(
                fn ($part) => preg_match('/[?？]$/u', $text($part['heading'])),
            )) {
                $faq = $s;
            }
        }

        $checklistTotal = 0;
        $contents = [];
        $body = '';
        foreach ($sections as $s => $section) {
            $heading = $text($section['heading']);
            $number = preg_match('/^(\d+)\.\s+(.*)$/u', $heading, $match) ? $match[1] : null;
            $label = $number ? $match[2] : $heading;
            $anchor = $id($heading);
            $contents[] = ['id' => $anchor, 'number' => $number, 'label' => $label];

            $title = preg_replace('/^\s*\d+\.\s+/u', '', $inner($section['heading']));
            $h2 = "<h2 id=\"{$anchor}\">"
                . ($number ? "<span class=\"mn-guide-number\">{$number}.</span> " : '')
                . $title . '</h2>';

            [$lead, $parts] = $byH3($section['nodes']);
            $h3 = fn (DOMNode $node) => '<h3 id="' . $id($text($node)) . '">' . $inner($node) . '</h3>';

            if ($s === $monica) {
                $body .= '<section class="mn-guide-section mn-guide-monica">'
                    . '<p class="mn-guide-eyebrow">' . $marks['monica'] . '<span>' . e($guide->t('guide.inMonica')) . '</span></p>'
                    . $h2 . $render($lead) . '<ol class="mn-guide-steps">';
                foreach ($parts as $part) {
                    $body .= '<li>' . $h3($part['heading']) . $render($part['nodes']) . '</li>';
                }
                $body .= '</ol></section>';

                continue;
            }

            if ($s === $faq) {
                $body .= '<section class="mn-guide-section mn-guide-faq">' . $h2 . $render($lead) . '<div class="mn-guide-faq-list">';
                foreach ($parts as $p => $part) {
                    $body .= '<details' . ($p === 0 ? ' open' : '') . '><summary>' . $h3($part['heading'])
                        . '<span class="mn-guide-faq-chevron">' . $marks['chevron'] . '</span></summary>'
                        . '<div class="mn-guide-faq-answer">' . $render($part['nodes']) . '</div></details>';
                }
                $body .= '</div></section>';

                continue;
            }

            $nodes = $section['nodes'];
            $kind = '';
            if ($faq !== null && $s === $faq - 1) {
                $list = null;
                foreach ($nodes as $k => $node) {
                    if ($node->nodeName === 'ul') {
                        $list = $k;
                    }
                }
                if ($list !== null) {
                    $items = '';
                    foreach ($nodes[$list]->childNodes as $item) {
                        if ($item instanceof DOMElement && $item->nodeName === 'li') {
                            $checklistTotal++;
                            $items .= '<li><label><input type="checkbox"><span>' . $inner($item) . '</span></label></li>';
                        }
                    }
                    $before = $render(array_slice($nodes, 0, $list));
                    $after = $render(array_slice($nodes, $list + 1));
                    $count = e($guide->t('guide.checklist.done', [':done' => 0, ':total' => $checklistTotal]));
                    $body .= '<section class="mn-guide-section">' . $h2 . $before
                        . '<div class="mn-guide-checklist" data-checklist>'
                        . '<p class="mn-guide-checklist-head"><span>' . e($guide->t('guide.checklist.title')) . '</span>'
                        . '<span class="js-only" data-checklist-count aria-live="polite">' . $count . '</span></p>'
                        . "<ul>{$items}</ul></div>" . $after . '</section>';

                    continue;
                }
            }
            if ($faq !== null && $s === $faq + 1) {
                $kind = ' mn-guide-end';
            }

            $body .= "<section class=\"mn-guide-section{$kind}\">" . $h2 . $render($nodes) . '</section>';
        }

        if ($intro && $intro[0]->nodeName === 'p') {
            $intro[0]->setAttribute('class', 'mn-guide-lede');
        }

        return [
            'intro' => $render($intro),
            'body' => $body,
            'contents' => $contents,
            'checklistTotal' => $checklistTotal,
        ];
    },

    /**
     * Fails the build on a guide missing what its page, its card and the
     * Resources menu need, naming the file, rather than rendering half a page.
     * The layout calls it first.
     */
    'checkFrontMatter' => function ($guide) {
        $where = "guide '{$guide->slug}' ({$guide->locale})";

        foreach (['title', 'slug', 'description', 'topic', 'author', 'date'] as $key) {
            if (! $guide->{$key}) {
                throw new RuntimeException("The {$where} needs '{$key}' in its front matter.");
            }
        }

        if (! in_array($guide->topic, $guide->guideTopics->toArray(), true)) {
            throw new RuntimeException("Unknown topic '{$guide->topic}' on {$where}. The topics are listed in 'guideTopics' in config.php.");
        }

        return true;
    },
];

return [
    'baseUrl' => '',
    'production' => false,
    'pretty' => true,
    'trailing_slash' => true,

    // ------------------------------------------------------------------ blog

    /**
     * One posts collection per locale: `posts_fr` reads source/_posts_fr, one
     * Markdown file per post, and writes /fr/blog/<slug>/.
     *
     * The bodies are translated, so a post is a different file in every
     * language and there is nowhere for one file to carry five of them. Five
     * collections rather than one with a `locale` field, so the French index
     * lists French posts without filtering a pile of 195 items.
     *
     * The slug does not change between languages. `/de/blog/life-events/` is
     * the German page, and keeping the last segment stable is what lets one
     * `postPath()` serve the canonical, the hreflang cluster, the sitemap and
     * the feed without a per-locale slug table. The title and the description
     * in the front matter are translated; the slug, the date and the author
     * are the same fact in five files.
     *
     * `locale` is a collection setting rather than front matter, so it is
     * stated once per language instead of 39 times, and every item carries the
     * one thing its directory already implies. `$page->lang()` reads it.
     *
     * `{slug}` is the post's own front-matter slug rather than the filename,
     * which is date-prefixed so each directory reads chronologically.
     */
    'collections' => collect($locales)->mapWithKeys(fn ($locale) => [
        "posts_{$locale}" => $postSettings + [
            'locale' => $locale,
            'path' => "{$locale}/blog/{slug}",
        ],
    ])->merge(
        // One handbook collection per locale it is written in, read from
        // source/_handbook_<locale>/ and written under that locale's slug.
        collect($handbookSlugs)->mapWithKeys(fn ($slug, $locale) => [
            "handbook_{$locale}" => $handbookSettings + [
                'locale' => $locale,
                'path' => "{$locale}/{$slug}/{slug}",
            ],
        ]),
    )->merge(
        // One guides collection per locale, read from source/_guides_<locale>/
        // and written under that locale's `guides` slug, whose own page is
        // the guides index.
        collect($guideSlugs)->mapWithKeys(fn ($slug, $locale) => [
            "guides_{$locale}" => $guideSettings + [
                'locale' => $locale,
                'path' => "{$locale}/{$slug}/{slug}",
            ],
        ]),
    )->all(),

    /**
     * The topics a guide belongs to, in the order the Resources menu lists
     * them (`nav.resourcesMenu.guides.topics` in lang/ holds their names, one
     * per key, in the same order). A guide names one in its front matter.
     */
    'guideTopics' => ['relationships', 'home', 'knowledge', 'ai', 'privacy'],

    /**
     * The handbook's sections, in the order the table of contents lists them.
     * An article names its section in its front matter; the section's title
     * is `handbook.sections.<key>` in lang/.
     */
    'handbookSections' => ['general', 'product', 'engineering', 'community', 'privacy', 'marketing', 'business', 'relationships'],

    /** How many posts the feed carries, for templates that need to say so. */
    'postsPerFeed' => $perFeed,

    // ---------------------------------------------------------------- locales

    'locales' => $locales,
    'defaultLocale' => 'en',

    /** Each language named in itself, which is what a reader scans a menu for. */
    'localeNames' => [
        'en' => 'English',
        'fr' => 'Français',
        'de' => 'Deutsch',
        'es' => 'Español',
        'pt' => 'Português',
        'nl' => 'Nederlands',
        'zh' => '简体中文',
        'ru' => 'Русский',
    ],

    /**
     * Open Graph wants language_TERRITORY. A bare "fr" is ignored by Facebook's
     * scraper. hreflang is happy with the bare code and keeps using it, so the
     * two deliberately differ.
     */
    'ogLocales' => [
        'en' => 'en_US',
        'fr' => 'fr_FR',
        'de' => 'de_DE',
        'es' => 'es_ES',

        // The copy is Brazilian, so the territory is BR. hreflang stays the
        // bare "pt", which is what a reader searching in any Portuguese
        // variant should match.
        'pt' => 'pt_BR',

        // The copy is written for the Netherlands rather than Flanders, so the
        // territory is NL. hreflang stays the bare "nl", which is what a reader
        // searching in either variant should match.
        'nl' => 'nl_NL',

        // Simplified Chinese is the script of the mainland, so the territory
        // is CN.
        'zh' => 'zh_CN',

        // The copy is written for Russia, so the territory is RU.
        'ru' => 'ru_RU',
    ],

    /**
     * The language tag a browser and a crawler read, in `<html lang>`,
     * hreflang, `inLanguage` and the feed. It is the locale code itself unless
     * listed here, through `languageTag()`.
     *
     * Chinese is the one exception. A bare "zh" names the language but not
     * the script, so a browser left to guess may draw the page with
     * Traditional or Japanese glyph shapes. "zh-Hans" says Simplified. The
     * URL prefix stays the bare "zh", because that is what the root's
     * redirect rule reads off Accept-Language.
     */
    'languageTags' => [
        'zh' => 'zh-Hans',
    ],

    /**
     * Every URL is locale-prefixed and every slug is translated, except in
     * Chinese, which keeps the English slugs: a slug in Chinese characters is
     * percent-encoded into something nobody can read, and pinyin slugs are
     * rare on Chinese sites. Russian is translated and then transliterated
     * (/ru/tseny/), for the same reason and because that is what Russian
     * sites do. A page is
     * referenced by its key, never by a hard-coded path, so a slug can be
     * corrected in one place.
     *
     * Adding a page means adding a key here plus one Blade file per locale
     * named after that locale's slug. See .claude/CLAUDE.md.
     */
    'routes' => [
        'home' => ['en' => '', 'fr' => '', 'de' => '', 'es' => '', 'pt' => '', 'nl' => '', 'zh' => '', 'ru' => ''],

        'pricing' => [
            'en' => 'pricing',
            'fr' => 'tarifs',
            'de' => 'preise',
            'es' => 'precios',
            'pt' => 'precos',
            'nl' => 'prijzen',
            'zh' => 'pricing',
            'ru' => 'tseny',
        ],

        /**
         * The features section has no page of its own. Its slug is still the
         * prefix the feature pages nest under (/en/features/timeline/), and
         * the header's features menu still links to it while the pages those
         * items describe are being written, so the key stays. `pageless`
         * below keeps it out of the sitemap.
         */
        'features' => [
            'en' => 'features',
            'fr' => 'fonctionnalites',
            'de' => 'funktionen',
            'es' => 'funcionalidades',
            'pt' => 'recursos',
            'nl' => 'functies',
            'zh' => 'features',
            'ru' => 'vozmozhnosti',
        ],

        // "Blog" is the same word in every language we ship. Declared per locale
        // anyway, so the day one of them wants a different word it is an edit
        // here rather than a new mechanism.
        'blog' => ['en' => 'blog', 'fr' => 'blog', 'de' => 'blog', 'es' => 'blog', 'pt' => 'blog', 'nl' => 'blog', 'zh' => 'blog', 'ru' => 'blog'],

        'terms' => [
            'en' => 'terms',
            'fr' => 'conditions-utilisation',
            'de' => 'nutzungsbedingungen',
            'es' => 'condiciones-de-uso',
            'pt' => 'termos-de-uso',
            'nl' => 'gebruiksvoorwaarden',
            'zh' => 'terms',
            'ru' => 'usloviya',
        ],

        'team' => [
            'en' => 'team',
            'fr' => 'equipe',
            'de' => 'team',
            'es' => 'equipo',
            'pt' => 'equipe',
            'nl' => 'team',
            'zh' => 'team',
            'ru' => 'komanda',
        ],

        // Who makes Monica and why: the two of us, the history, and what will
        // never be built. Linked from the footer's company column.
        'about' => [
            'en' => 'about',
            'fr' => 'a-propos',
            'de' => 'ueber-uns',
            'es' => 'sobre-nosotros',
            'pt' => 'sobre',
            'nl' => 'over-ons',
            'zh' => 'about',
            'ru' => 'o-nas',
        ],

        // How to contribute to the project: docs, translations, tokens. Linked from the
        // header and from the footer's company column.
        'contribute' => [
            'en' => 'contribute',
            'fr' => 'contribuer',
            'de' => 'mitmachen',
            'es' => 'colaborar',
            'pt' => 'contribuir',
            'nl' => 'bijdragen',
            'zh' => 'contribute',
            'ru' => 'uchastie',
        ],

        'privacy' => [
            'en' => 'privacy',
            'fr' => 'confidentialite',
            'de' => 'datenschutz',
            'es' => 'privacidad',
            'pt' => 'privacidade',
            'nl' => 'privacybeleid',
            'zh' => 'privacy',
            'ru' => 'konfidentsialnost',
        ],

        // "Support" is the word French, German and Dutch readers use too, so
        // only Spanish, Portuguese and Russian translate it. Chinese keeps the
        // English slug, as every Chinese page does.
        'support' => [
            'en' => 'support',
            'fr' => 'support',
            'de' => 'support',
            'es' => 'soporte',
            'pt' => 'suporte',
            'nl' => 'support',
            'zh' => 'support',
            'ru' => 'podderzhka',
        ],

        // The sales page, about the sales team Monica does not have. The
        // homepage's "Contact sales" button and the footer link land here.
        'sales' => [
            'en' => 'sales',
            'fr' => 'ventes',
            'de' => 'vertrieb',
            'es' => 'ventas',
            'pt' => 'vendas',
            'nl' => 'verkoop',
            'zh' => 'sales',
            'ru' => 'prodazhi',
        ],

        // Every change made to the website, newest first. Linked from the footer.
        'changes' => [
            'en' => 'changes',
            'fr' => 'modifications',
            'de' => 'aenderungen',
            'es' => 'cambios',
            'pt' => 'alteracoes',
            'nl' => 'wijzigingen',
            'zh' => 'changes',
            'ru' => 'izmeneniya',
        ],

        // The three comparison pages. Their slugs nest under a translated
        // `compare` prefix that has no page of its own, as the feature pages
        // nest under `features`. Chinese keeps the English prefix.
        'compareDex' => [
            'en' => 'compare/monica-vs-dex',
            'fr' => 'comparer/monica-vs-dex',
            'de' => 'vergleich/monica-vs-dex',
            'es' => 'comparar/monica-vs-dex',
            'pt' => 'comparar/monica-vs-dex',
            'nl' => 'vergelijken/monica-vs-dex',
            'zh' => 'compare/monica-vs-dex',
            'ru' => 'sravnenie/monica-vs-dex',
        ],
        'compareFolk' => [
            'en' => 'compare/monica-vs-folk',
            'fr' => 'comparer/monica-vs-folk',
            'de' => 'vergleich/monica-vs-folk',
            'es' => 'comparar/monica-vs-folk',
            'pt' => 'comparar/monica-vs-folk',
            'nl' => 'vergelijken/monica-vs-folk',
            'zh' => 'compare/monica-vs-folk',
            'ru' => 'sravnenie/monica-vs-folk',
        ],
        'compareMesh' => [
            'en' => 'compare/monica-vs-mesh',
            'fr' => 'comparer/monica-vs-mesh',
            'de' => 'vergleich/monica-vs-mesh',
            'es' => 'comparar/monica-vs-mesh',
            'pt' => 'comparar/monica-vs-mesh',
            'nl' => 'vergelijken/monica-vs-mesh',
            'zh' => 'compare/monica-vs-mesh',
            'ru' => 'sravnenie/monica-vs-mesh',
        ],

        // The page between the website and the two sign-in forms, while the
        // new Monica and Monica classic run side by side with separate
        // accounts. The header's sign-in button opens it.
        'signIn' => [
            'en' => 'sign-in',
            'fr' => 'connexion',
            'de' => 'anmelden',
            'es' => 'iniciar-sesion',
            'pt' => 'entrar',
            'nl' => 'inloggen',
            'zh' => 'sign-in',
            'ru' => 'vkhod',
        ],

        // The guide that answers the question the nav asks. Its slug says
        // "personal CRM" in each language rather than transliterating the
        // English one, because that is the phrase a reader searches for.
        'personalCrm' => [
            'en' => 'personal-crm',
            'fr' => 'crm-personnel',
            'de' => 'persoenliches-crm',
            'es' => 'crm-personal',
            'pt' => 'crm-pessoal',
            'nl' => 'persoonlijke-crm',
            'zh' => 'personal-crm',
            'ru' => 'lichnaya-crm',
        ],

        // "Your contacts, your way": what a contact template is and what you
        // can build with one. The header's "Start here" card leads here. It
        // nests under the features section like the two tabs above, but is
        // not a tab: it is a page of its own, with no tab strip.
        'templates' => [
            'en' => 'features/templates',
            'fr' => 'fonctionnalites/modeles',
            'de' => 'funktionen/vorlagen',
            'es' => 'funcionalidades/plantillas',
            'pt' => 'recursos/modelos',
            'nl' => 'functies/sjablonen',
            'zh' => 'features/templates',
            'ru' => 'vozmozhnosti/shablony',
        ],

        // "Remember the details that matter": what a contact page holds, from
        // the little things to the people around someone and what happened
        // with them. The first item of the header's features menu leads here.
        // Nested under the features section like the templates page, and like
        // it, not a tab.
        'details' => [
            'en' => 'features/details',
            'fr' => 'fonctionnalites/details',
            'de' => 'funktionen/details',
            'es' => 'funcionalidades/detalles',
            'pt' => 'recursos/detalhes',
            'nl' => 'functies/details',
            'zh' => 'features/details',
            'ru' => 'vozmozhnosti/detali',
        ],

        // "Remember to reach out": reminders, once or on a rhythm, and how the
        // nudge reaches you. The header's "Reminders" menu item leads here.
        // Nested under the features section like the details page, and like
        // it, not a tab.
        'reminders' => [
            'en' => 'features/reminders',
            'fr' => 'fonctionnalites/rappels',
            'de' => 'funktionen/erinnerungen',
            'es' => 'funcionalidades/recordatorios',
            'pt' => 'recursos/lembretes',
            'nl' => 'functies/herinneringen',
            'zh' => 'features/reminders',
            'ru' => 'vozmozhnosti/napominaniya',
        ],

        // "Keep the moments worth remembering": life events, the timeline
        // they make, and the types and fields behind them. The header's
        // "Timeline" menu item leads here. Nested under the features section
        // like the reminders page, and like it, not a tab.
        'timeline' => [
            'en' => 'features/timeline',
            'fr' => 'fonctionnalites/chronologie',
            'de' => 'funktionen/zeitleiste',
            'es' => 'funcionalidades/cronologia',
            'pt' => 'recursos/linha-do-tempo',
            'nl' => 'functies/tijdlijn',
            'zh' => 'features/timeline',
            'ru' => 'vozmozhnosti/khronologiya',
        ],

        // "Remember the person, not just the phone number": what Monica keeps
        // about a person, and the way into the details, relationships,
        // timeline and assistant pages. The header's "People" heading leads
        // here. Nested under the features section like the pages it leads to.
        'people' => [
            'en' => 'features/people',
            'fr' => 'fonctionnalites/personnes',
            'de' => 'funktionen/menschen',
            'es' => 'funcionalidades/personas',
            'pt' => 'recursos/pessoas',
            'nl' => 'functies/mensen',
            'zh' => 'features/people',
            'ru' => 'vozmozhnosti/lyudi',
        ],

        // "Know your things a little better.": the possessions pillar,
        // what Monica keeps about the things you own, where they are and
        // what happened to them. The header's "Possessions" heading leads here.
        'possessions' => [
            'en' => 'features/possessions',
            'fr' => 'fonctionnalites/possessions',
            'de' => 'funktionen/besitz',
            'es' => 'funcionalidades/pertenencias',
            'pt' => 'recursos/pertences',
            'nl' => 'functies/bezittingen',
            'zh' => 'features/possessions',
            'ru' => 'vozmozhnosti/veshchi',
        ],

        // "Keep an inventory that fits your things.": possession types, their
        // fields and tags. The header's "Inventory & tags" item leads here.
        'inventory' => [
            'en' => 'features/inventory',
            'fr' => 'fonctionnalites/inventaire',
            'de' => 'funktionen/inventar',
            'es' => 'funcionalidades/inventario',
            'pt' => 'recursos/inventario',
            'nl' => 'functies/inventaris',
            'zh' => 'features/inventory',
            'ru' => 'vozmozhnosti/inventar',
        ],

        // "“Somewhere safe” could use an address.": the places belongings are
        // kept in, nested, and the stays a possession has had in them. The
        // header's "Locations" item leads here.
        'locations' => [
            'en' => 'features/locations',
            'fr' => 'fonctionnalites/emplacements',
            'de' => 'funktionen/standorte',
            'es' => 'funcionalidades/ubicaciones',
            'pt' => 'recursos/locais',
            'nl' => 'functies/locaties',
            'zh' => 'features/locations',
            'ru' => 'vozmozhnosti/mesta',
        ],

        // "Keep the history with the thing.": the maintenance records and the
        // loans of a possession. The header's "Maintenance & loans" item
        // leads here.
        'maintenanceLoans' => [
            'en' => 'features/maintenance-and-loans',
            'fr' => 'fonctionnalites/entretien-et-prets',
            'de' => 'funktionen/wartung-und-verleih',
            'es' => 'funcionalidades/mantenimiento-y-prestamos',
            'pt' => 'recursos/manutencao-e-emprestimos',
            'nl' => 'functies/onderhoud-en-uitlenen',
            'zh' => 'features/maintenance-and-loans',
            'ru' => 'vozmozhnosti/obsluzhivanie-i-zaymy',
        ],

        // "Keep what you know somewhere you can find it.": notes and lists in
        // folders. The header's "Knowledge" heading leads here.
        'knowledge' => [
            'en' => 'features/knowledge',
            'fr' => 'fonctionnalites/connaissances',
            'de' => 'funktionen/wissen',
            'es' => 'funcionalidades/conocimiento',
            'pt' => 'recursos/conhecimento',
            'nl' => 'functies/kennis',
            'zh' => 'features/knowledge',
            'ru' => 'vozmozhnosti/znaniya',
        ],

        // "Leave a useful note for later.": the notes of Knowledge, written
        // in Markdown. The header's "Notes" item leads here.
        'notes' => [
            'en' => 'features/notes',
            'fr' => 'fonctionnalites/notes',
            'de' => 'funktionen/notizen',
            'es' => 'funcionalidades/notas',
            'pt' => 'recursos/notas',
            'nl' => 'functies/notities',
            'zh' => 'features/notes',
            'ru' => 'vozmozhnosti/zametki',
        ],

        // "Some things make more sense in a list.": the lists of Knowledge,
        // with columns of their own. The header's "Lists" item leads here.
        'lists' => [
            'en' => 'features/lists',
            'fr' => 'fonctionnalites/listes',
            'de' => 'funktionen/listen',
            'es' => 'funcionalidades/listas',
            'pt' => 'recursos/listas',
            'nl' => 'functies/lijsten',
            'zh' => 'features/lists',
            'ru' => 'vozmozhnosti/spiski',
        ],

        // "Give useful information a place you will recognise.": the folders
        // of Knowledge and its search. The header's "Folders & organisation"
        // item leads here.
        'folders' => [
            'en' => 'features/folders',
            'fr' => 'fonctionnalites/dossiers',
            'de' => 'funktionen/ordner',
            'es' => 'funcionalidades/carpetas',
            'pt' => 'recursos/pastas',
            'nl' => 'functies/mappen',
            'zh' => 'features/folders',
            'ru' => 'vozmozhnosti/papki',
        ],

        // "Keep the moments. Remember the next one.": the short page that
        // sends a reader on to the timeline page or the reminders page, kept
        // apart because a moment and a reminder are separate records.
        'timelineReminders' => [
            'en' => 'features/timeline-and-reminders',
            'fr' => 'fonctionnalites/chronologie-et-rappels',
            'de' => 'funktionen/zeitleiste-und-erinnerungen',
            'es' => 'funcionalidades/cronologia-y-recordatorios',
            'pt' => 'recursos/linha-do-tempo-e-lembretes',
            'nl' => 'functies/tijdlijn-en-herinneringen',
            'zh' => 'features/timeline-and-reminders',
            'ru' => 'vozmozhnosti/khronologiya-i-napominaniya',
        ],

        // "Understand how people are connected": relationships, the family
        // tree they draw, and the types behind them. The header's
        // "Relationships" menu item leads here. Nested under the features
        // section like the timeline page, and like it, not a tab.
        'relationships' => [
            'en' => 'features/relationships',
            'fr' => 'fonctionnalites/relations',
            'de' => 'funktionen/beziehungen',
            'es' => 'funcionalidades/relaciones',
            'pt' => 'recursos/relacionamentos',
            'nl' => 'functies/relaties',
            'zh' => 'features/relationships',
            'ru' => 'vozmozhnosti/otnosheniya',
        ],

        // "A place for each part of your life": vaults, what each one keeps
        // apart, and switching between them. The header's "Vaults" menu item
        // leads here. Nested under the features section like the
        // relationships page, and like it, not a tab.
        'vaults' => [
            'en' => 'features/vaults',
            'fr' => 'fonctionnalites/coffres',
            'de' => 'funktionen/tresore',
            'es' => 'funcionalidades/bovedas',
            'pt' => 'recursos/cofres',
            'nl' => 'functies/kluizen',
            'zh' => 'features/vaults',
            'ru' => 'vozmozhnosti/khranilishcha',
        ],

        // "Share only what you choose": read-only links to a few sections of
        // a contact's page, their end date and password, their visits, and
        // revoking them. Nested under the features section like the vaults
        // page, and like it, not a tab.
        'sharing' => [
            'en' => 'features/sharing',
            'fr' => 'fonctionnalites/partage',
            'de' => 'funktionen/teilen',
            'es' => 'funcionalidades/compartir',
            'pt' => 'recursos/compartilhamento',
            'nl' => 'functies/delen',
            'zh' => 'features/sharing',
            'ru' => 'vozmozhnosti/dostup',
        ],

        // "Your contacts, connected to your tools": the MCP server and the
        // JSON API. The header's "Assistants and API" menu item leads here.
        // API is the same word in every language we ship, so only the
        // section prefix changes.
        'api' => [
            'en' => 'features/api',
            'fr' => 'fonctionnalites/api',
            'de' => 'funktionen/api',
            'es' => 'funcionalidades/api',
            'pt' => 'recursos/api',
            'nl' => 'functies/api',
            'zh' => 'features/api',
            'ru' => 'vozmozhnosti/api',
        ],

        // "Personal details deserve a private place": sensitive fields, what
        // sharing and connected tools can reach, signing in, what
        // administrators see, and the account's activity. The header's
        // "Privacy" menu item leads here. Not the privacy policy, which is
        // the legal document under `privacy`.
        'privacyFeatures' => [
            'en' => 'features/privacy',
            'fr' => 'fonctionnalites/confidentialite',
            'de' => 'funktionen/privatsphaere',
            'es' => 'funcionalidades/privacidad',
            'pt' => 'recursos/privacidade',
            'nl' => 'functies/privacy',
            'zh' => 'features/privacy',
            'ru' => 'vozmozhnosti/privatnost',
        ],

        // "Your language. Their names.": the interface language, names in the
        // forms people use, a display name, dates, times, numbers and time
        // zones. The header's "Languages" menu item leads here.
        'languages' => [
            'en' => 'features/languages',
            'fr' => 'fonctionnalites/langues',
            'de' => 'funktionen/sprachen',
            'es' => 'funcionalidades/idiomas',
            'pt' => 'recursos/idiomas',
            'nl' => 'functies/talen',
            'zh' => 'features/languages',
            'ru' => 'vozmozhnosti/yazyki',
        ],

        // "One memory for your AI assistants": Monica as a personal memory
        // that several AI assistants share through its MCP server. A page of
        // its own rather than a feature page, so it sits at the top level.
        'aiMemory' => [
            'en' => 'ai-memory',
            'fr' => 'memoire-ia',
            'de' => 'ki-gedaechtnis',
            'es' => 'memoria-ia',
            'pt' => 'memoria-ia',
            'nl' => 'ai-geheugen',
            'zh' => 'ai-memory',
            'ru' => 'pamyat-ii',
        ],

        // "Your life. Beautifully organized.": Monica as the one place for
        // the everyday details of a life, for readers looking for personal
        // information management rather than a CRM or an AI memory.
        'personalData' => [
            'en' => 'personal-data-management',
            'fr' => 'gestion-donnees-personnelles',
            'de' => 'persoenliche-datenverwaltung',
            'es' => 'gestion-datos-personales',
            'pt' => 'gestao-dados-pessoais',
            'nl' => 'persoonlijk-gegevensbeheer',
            'zh' => 'personal-data-management',
            'ru' => 'upravlenie-lichnymi-dannymi',
        ],

        // "Your personal data, connected to your AI agents": the technical
        // page about Monica's MCP server, for developers and MCP users, where
        // the AI memory page tells the same story to everyone else. "MCP"
        // is the protocol's name in every language, so the slug is too.
        'mcpServer' => ['en' => 'mcp', 'fr' => 'mcp', 'de' => 'mcp', 'es' => 'mcp', 'pt' => 'mcp', 'nl' => 'mcp', 'zh' => 'mcp', 'ru' => 'mcp'],

        // Free tools, useful without an account. `tools` is only the prefix
        // they nest under, like `features`: there is no index page yet, so it
        // is `pageless`, and bootstrap.php sends each locale's prefix to the
        // converter with a 301.
        'tools' => ['en' => 'tools', 'fr' => 'outils', 'de' => 'werkzeuge', 'es' => 'herramientas', 'pt' => 'ferramentas', 'nl' => 'tools', 'zh' => 'tools', 'ru' => 'instrumenty'],

        // "Free vCard to CSV converter": reads contact files in the reader's
        // browser and writes a CSV, with nothing uploaded. Its slug is
        // translated after the prefix, as a feature page's is.
        'vcardToCsv' => [
            'en' => 'tools/vcard-to-csv',
            'fr' => 'outils/vcard-en-csv',
            'de' => 'werkzeuge/vcard-zu-csv',
            'es' => 'herramientas/vcard-a-csv',
            'pt' => 'ferramentas/vcard-para-csv',
            'nl' => 'tools/vcard-naar-csv',
            'zh' => 'tools/vcard-to-csv',
            'ru' => 'instrumenty/vcard-v-csv',
        ],

        // "Free CSV to vCard converter", the first one's inverse: reads a
        // spreadsheet's rows in the reader's browser and writes one .vcf.
        'csvToVcard' => [
            'en' => 'tools/csv-to-vcard',
            'fr' => 'outils/csv-en-vcard',
            'de' => 'werkzeuge/csv-zu-vcard',
            'es' => 'herramientas/csv-a-vcard',
            'pt' => 'ferramentas/csv-para-vcard',
            'nl' => 'tools/csv-naar-vcard',
            'zh' => 'tools/csv-to-vcard',
            'ru' => 'instrumenty/csv-v-vcard',
        ],

        // "Free vCard viewer", the third: opens VCF files in the reader's
        // browser to read them, without converting or importing anything.
        'vcardViewer' => [
            'en' => 'tools/vcard-viewer',
            'fr' => 'outils/visionneuse-vcard',
            'de' => 'werkzeuge/vcard-viewer',
            'es' => 'herramientas/visor-vcard',
            'pt' => 'ferramentas/visualizador-vcard',
            'nl' => 'tools/vcard-viewer',
            'zh' => 'tools/vcard-viewer',
            'ru' => 'instrumenty/prosmotr-vcard',
        ],

        // "Free vCard merger", the fourth: combines several VCF files into
        // one in the reader's browser, every record kept, duplicates too.
        'vcardMerger' => [
            'en' => 'tools/vcard-merger',
            'fr' => 'outils/fusion-vcard',
            'de' => 'werkzeuge/vcard-zusammenfuehren',
            'es' => 'herramientas/unir-vcard',
            'pt' => 'ferramentas/juntar-vcard',
            'nl' => 'tools/vcard-samenvoegen',
            'zh' => 'tools/vcard-merger',
            'ru' => 'instrumenty/obedinenie-vcard',
        ],

        // "Monica around the world": everything others have published about
        // Monica, from the catalogue in source/_press/, with the press kit.
        'press' => [
            'en' => 'press',
            'fr' => 'presse',
            'de' => 'presse',
            'es' => 'prensa',
            'pt' => 'imprensa',
            'nl' => 'pers',
            'zh' => 'press',
            'ru' => 'pressa',
        ],

        // How the project is run and why, as its maintainer writes it down.
        // Built from $handbookSlugs above, which names the locales its
        // articles are written in. The header and the footer link to it
        // through routeLocale(), which lands on the default locale's copy for
        // a language that has none.
        'handbook' => $handbookSlugs,

        // The guides index, and the prefix every guide sits under. Built from
        // $guideSlugs above.
        'guides' => $guideSlugs,
    ],

    /**
     * Route keys with no page behind them. The sitemap skips them, because a
     * sitemap entry is a promise that the URL answers.
     */
    'pageless' => ['features', 'tools'],

    // ------------------------------------------------------------------ llms

    /**
     * Which section of /llms.txt each page is listed under, in order.
     *
     * llms.txt is the map of the site written for a language model rather than
     * a crawler (llmstxt.org): a title, a summary, then sections of links with
     * one line of description each. source/llms.blade.txt builds it from this
     * map, so a page's title and description are the ones its head already
     * carries (`meta.breadcrumb.<key>` and `meta.<key>.description` in English).
     *
     * Every key in `routes` has to be placed here, except those in `pageless`.
     * A page added to `routes` and forgotten here fails the build, naming the
     * key, the same way `lastmod` does. The handbook's articles and the blog's
     * posts need nothing: they are listed under their index automatically.
     */
    'llms' => [
        'Product' => ['home', 'pricing', 'personalData', 'aiMemory', 'mcpServer', 'personalCrm'],
        'Features' => ['people', 'templates', 'details', 'timelineReminders', 'possessions', 'inventory', 'locations', 'maintenanceLoans', 'knowledge', 'notes', 'lists', 'folders', 'reminders', 'timeline', 'relationships', 'vaults', 'sharing', 'api', 'privacyFeatures', 'languages'],
        'Company' => ['about', 'team', 'press', 'contribute', 'support', 'changes', 'sales', 'signIn'],
        'Compare' => ['compareDex', 'compareFolk', 'compareMesh'],
        'Tools' => ['vcardToCsv', 'csvToVcard', 'vcardViewer', 'vcardMerger'],
        'Handbook' => ['handbook'],
        'Guides' => ['guides'],
        'Blog' => ['blog'],
        'Legal' => ['terms', 'privacy'],
    ],

    // ---------------------------------------------------------------- lastmod

    /**
     * When each page was last meaningfully changed, for the sitemap.
     *
     * A crawler treats lastmod as a hint about whether re-fetching a URL is
     * worth its time, and it only stays a useful hint while it is true. So this
     * is a hand-kept fact rather than the build date or the file's mtime: both
     * of those say "everything changed" every time anything is deployed, which
     * teaches a crawler to ignore the field entirely.
     *
     * One date per page, not per locale. The copy for all five lives in the
     * same `lang/` edit, so they change together.
     *
     * Update the entry when the page's copy changes in a way a reader would
     * notice. A CSS tweak or a refactor behind identical text is not one.
     *
     * Every key in `routes` needs an entry here, except `blog`: the index's
     * lastmod is the newest post it lists, which the sitemap works out from the
     * archive rather than from a number somebody has to remember. A key in
     * `pageless` needs none either, because it has no page to date.
     */
    'lastmod' => [
        'home' => '2027-01-01',
        'pricing' => '2026-11-20',
        'terms' => '2026-11-20',
        'team' => '2026-08-06',
        'about' => '2026-12-09',
        'contribute' => '2026-11-18',
        'privacy' => '2026-11-26',
        'personalCrm' => '2026-12-09',
        'templates' => '2026-10-12',
        'details' => '2026-11-23',
        'reminders' => '2026-10-12',
        'timeline' => '2026-10-12',
        'people' => '2026-11-23',
        'timelineReminders' => '2026-11-23',
        'possessions' => '2026-11-23',
        'inventory' => '2026-11-23',
        'locations' => '2026-11-23',
        'maintenanceLoans' => '2026-11-23',
        'knowledge' => '2026-11-23',
        'notes' => '2026-11-23',
        'lists' => '2026-11-23',
        'folders' => '2026-11-23',
        'relationships' => '2026-10-13',
        'vaults' => '2026-10-13',
        'sharing' => '2026-10-13',
        'api' => '2026-10-13',
        'privacyFeatures' => '2026-10-13',
        'languages' => '2026-10-13',
        'aiMemory' => '2026-11-20',
        'personalData' => '2026-11-20',
        'mcpServer' => '2026-11-20',
        'handbook' => '2026-11-18',
        'guides' => '2026-12-09',
        'support' => '2026-11-20',
        'sales' => '2026-11-24',
        'vcardToCsv' => '2026-12-09',
        'csvToVcard' => '2026-12-09',
        'vcardViewer' => '2026-12-09',
        'vcardMerger' => '2026-12-10',
        'compareDex' => '2026-12-14',
        'compareFolk' => '2026-12-14',
        'compareMesh' => '2026-12-14',
        'changes' => '2027-01-01',
        'signIn' => '2026-11-24',
        'press' => '2027-01-01',
    ],

    // ------------------------------------------------------------------ links

    /**
     * ⚠️ The '#' entries are placeholders carried over from the design. They
     * need real destinations before launch.
     *
     * The application itself lives at my.monicahq.com. Anything that sends a
     * reader into it belongs on that host, not on this one: it is a different
     * origin, so Turbo leaves those links alone and they load normally.
     */
    'links' => [
        'github' => 'https://github.com/monicahq/monica',
        // The two sign-in forms the sign-in page (route key `signIn`) offers,
        // while both versions of the application run with separate accounts.
        'signIn' => 'https://my.monicahq.com/login',
        'signInClassic' => 'https://app.monicahq.com/login',
        'getStarted' => 'https://my.monicahq.com/register',
        'selfHostingGuide' => 'https://my.monicahq.com/docs/en/run-your-own-instance',
        'docs' => 'https://my.monicahq.com/docs',
        // The guide's first page, which the docs menu's "Getting started" opens.
        'docsGuide' => 'https://my.monicahq.com/docs/en',
        'api' => 'https://my.monicahq.com/docs/api/introduction',
        'mcp' => 'https://my.monicahq.com/docs/mcp',
        'changelog' => 'https://my.monicahq.com/changelog',

        // Where the "Repository of the day" badge on the homepage points: the
        // ranking itself, so the claim can be checked.
        'trending' => 'https://trendshift.io/repositories/697',

        // Where the Hacker News badge points: the launch thread it ranks.
        'hackerNews' => 'https://news.ycombinator.com/item?id=14497295',

        // Where the Docker Hub badge points: the official image.
        'dockerHub' => 'https://hub.docker.com/_/monica',

        // The contribute page (route key `contribute`): sponsoring, the docs'
        // pull request guidelines, the issue tracker and the skills folder.
        'sponsor' => 'https://github.com/sponsors/monicahq',
        'docsGuidelines' => '#',
        'issues' => 'https://github.com/monicahq/monica/issues',
        // The footer's Status link: the uptime page.
        'status' => 'https://status.monicahq.com/',
        'skills' => 'https://github.com/monicahq/monica/tree/main/.claude',
        // The press page's form to suggest a publication, in this site's own
        // repository: .github/ISSUE_TEMPLATE/press-mention.yml.
        'suggestMention' => 'https://github.com/monicahq/marketing/issues/new?template=press-mention.yml',
    ],

    // ---------------------------------------------------------------- support

    /**
     * The support address, in two halves so that the whole address is never
     * written down anywhere a template could print it by accident.
     *
     * It never reaches the HTML in readable form either: the support page
     * prints it reversed and base64-encoded, and app.js turns it back into a
     * mailto link in the browser. See _partials/support/email.blade.php.
     */
    'supportEmail' => ['support', 'monicahq.com'],

    // The entries of /changes, one per change made to the website. See changes.php.
    'changes' => require __DIR__ . '/changes.php',

    /**
     * The four documentation cards on the support page, in the order of
     * `support.docs` in lang/. The documentation lives inside the application,
     * on my.monicahq.com, so these are external links and Turbo leaves them
     * alone. `tone` is the identity colour of the card's icon tile.
     */
    'supportDocs' => [
        ['href' => 'https://my.monicahq.com/docs/guide', 'icon' => 'journal', 'tone' => 'identity-1'],
        ['href' => 'https://my.monicahq.com/docs/api', 'icon' => 'key', 'tone' => 'identity-5'],
        ['href' => 'https://my.monicahq.com/docs/mcp', 'icon' => 'layers', 'tone' => 'identity-6'],
        ['href' => 'https://my.monicahq.com/docs/dav', 'icon' => 'device', 'tone' => 'identity-7'],
    ],

    // ------------------------------------------------------------------ plans

    /**
     * The hosted plans' prices as bare numbers, for the offers in the
     * structured data. A crawler wants 9.00 and USD; a reader wants "$9", and
     * that string stays in `lang/` (`pricing.prices`) with the rest of the
     * pricing copy.
     *
     * Which means the two have to be changed together. They are the only pair
     * on the site that can disagree without anything failing, so a price
     * change is an edit here and an edit in five `lang/` files.
     *
     * Only USD, because that is the only currency the pricing page quotes.
     */
    'plans' => [
        'currency' => 'USD',
        'monthly' => '9.00',
        'yearly' => '90.00',

        // Paid once, never renewed.
        'lifetime' => '250.00',

        // The application is free; the server is the reader's problem.
        'selfHosted' => '0.00',
    ],

    /** Replaced during the build by bootstrap.php, which reads the real count. */
    'starCount' => '24k+',

    'year' => date('Y'),

    // ---------------------------------------------------------------- helpers

    /**
     * Copy for the current page's locale, by dot path:
     * `$page->t('hero.title')`, `$page->t('nav.stars', [':count' => '24k+'])`.
     * Arrays come back as plain arrays, ready for @foreach.
     *
     * The dictionaries are required here rather than declared as a config key,
     * because Jigsaw wraps nested config arrays in IterableObject. Loading them
     * directly keeps them plain, which is what templates expect.
     */
    't' => function ($page, string $key, array $replace = []) {
        static $dictionaries = [];

        $locale = $page->lang();
        $dictionaries[$locale] ??= require __DIR__ . "/lang/{$locale}.php";

        $value = Arr::get($dictionaries[$locale], $key);

        if ($value === null) {
            throw new Exception("Missing translation [{$key}] for locale [{$locale}].");
        }

        if (! $replace) {
            return $value;
        }

        /**
         * Placeholders are filled at every depth, not just on a bare string.
         * A FAQ answer is a list of paragraphs and a plan is a nested array, so
         * substituting only the top level silently shipped a literal ":count"
         * to the page once already.
         */
        $fill = function ($value) use (&$fill, $replace) {
            if (is_array($value)) {
                return array_map($fill, $value);
            }

            return is_string($value) ? strtr($value, $replace) : $value;
        };

        return $fill($value);
    },

    /**
     * What others have published about Monica, for the press page and the
     * homepage: `$page->press()->mentions`. Read and checked once per build,
     * and an entry that breaks a rule stops it. See scripts/press/catalogue.php.
     */
    'press' => function () {
        static $catalogue = null;

        if ($catalogue === null) {
            require_once __DIR__ . '/scripts/press/catalogue.php';
            $catalogue = new PressCatalogue(__DIR__ . '/source/_press', __DIR__ . '/source/_partials/flag.blade.php');

            foreach ($catalogue->warnings as $warning) {
                echo "  [press] {$warning}\n";
            }
        }

        return $catalogue;
    },

    /**
     * The site-root path for a page in a locale, with no baseUrl:
     * `$page->localePath('home', 'fr')` is /fr/, `pricing` in fr is /fr/tarifs/.
     * This is the building block; templates normally want `route` or `absolute`.
     */
    'localePath' => function ($page, string $key, ?string $locale = null) {
        $locale = $locale ?: $page->lang();
        $slug = $page->routes[$key][$locale] ?? null;

        if ($slug === null) {
            throw new Exception("Route [{$key}] is not available for locale [{$locale}].");
        }

        return $slug ? "/{$locale}/{$slug}/" : "/{$locale}/";
    },

    /**
     * An href for a link in the markup. Root-relative on purpose: the domain
     * belongs in canonical, hreflang, og:url and the sitemap, not in every
     * internal link. Use `absolute` when a crawler will read the value.
     */
    'route' => function ($page, string $key, ?string $locale = null) {
        return $page->localePath($key, $locale);
    },

    /**
     * The locale a link to a route key lands in from this page: the page's own
     * when the route exists in it, the default locale otherwise. Only the
     * handbook can tell the two apart today. A link whose answer differs from
     * `lang()` crosses languages, so it carries `data-turbo="false"`, as the
     * locale picker's do, and an `hreflang`.
     */
    'routeLocale' => function ($page, string $key) {
        return isset($page->routes[$key][$page->lang()]) ? $page->lang() : $page->defaultLocale;
    },

    /** A handbook article: /en/handbook/principles/. */
    'handbookPath' => function ($page, string $slug, ?string $locale = null) {
        return $page->localePath('handbook', $locale ?: $page->lang()) . "{$slug}/";
    },

    /** A guide: /en/guides/how-to-keep-in-touch-with-friends/. */
    'guidePath' => function ($page, string $slug, ?string $locale = null) {
        return $page->localePath('guides', $locale ?: $page->lang()) . "{$slug}/";
    },

    /** Absolute URL. Crawlers and scrapers do not resolve relative ones. */
    'absolute' => function ($page, string $path) {
        return rtrim($page->baseUrl, '/') . '/' . ltrim($path, '/');
    },

    /**
     * An image's intrinsic size, read off the file: `['width' => …, 'height' => …]`.
     *
     * Every <img> carries its own pixels as `width` and `height`, and this is
     * how a template gets them without repeating numbers that are already a
     * fact about the file. A missing file fails the build, naming the path,
     * rather than shipping an image with no box reserved for it.
     */
    'imageSize' => function ($page, string $src) {
        $path = __DIR__ . '/source' . $src;
        $size = false;

        if (is_file($path) && str_ends_with($path, '.svg')) {
            // getimagesize() does not read SVG. Its size is the `width` and
            // `height` on the root element, which every badge here carries.
            if (preg_match('/<svg\b[^>]*>/', file_get_contents($path), $root)
                && preg_match('/\bwidth="([\d.]+)"/', $root[0], $w)
                && preg_match('/\bheight="([\d.]+)"/', $root[0], $h)) {
                $size = [(int) round($w[1]), (int) round($h[1])];
            }
        } elseif (is_file($path)) {
            $size = getimagesize($path);
        }

        if (! $size) {
            throw new Exception("Image [{$src}] is missing or unreadable.");
        }

        return ['width' => $size[0], 'height' => $size[1]];
    },

    /**
     * The locale a page is being rendered in.
     *
     * Ordinary pages declare `locale` in their front matter. A post inherits it
     * from its collection, which is one per language, so both arrive at the
     * same variable and nothing downstream has to know which kind of page it is
     * looking at.
     */
    'lang' => function ($page) {
        return $page->locale ?: $page->defaultLocale;
    },

    /**
     * The language tag for a locale, the current page's by default. See
     * `languageTags`: it is the locale code except where the code alone does
     * not say enough.
     */
    'languageTag' => function ($page, ?string $locale = null) {
        $locale ??= $page->lang();

        return $page->languageTags[$locale] ?? $locale;
    },

    /** The blog index, which lists every post on one page: /fr/blog/. */
    'blogPath' => function ($page, ?string $locale = null) {
        return $page->localePath('blog', $locale ?: $page->lang());
    },

    /**
     * The blog index's groups: one per calendar month for the build month and
     * the five before it, then a single group for everything older.
     *
     * A month with no post gets no group. `$posts` arrives newest first from
     * the collection, so every group keeps that order. The build month is the
     * deploy's, which is fine for a static site: the window moves at the next
     * deploy after a month turns.
     *
     * Each group is `['older' => bool, 'year' => ?int, 'month' => ?int,
     * 'posts' => [...]]`, and the older group has no year or month of its own.
     */
    'blogArchive' => function ($page, $posts, ?string $now = null) {
        $now ??= date('Y-m');
        $window = [];

        for ($i = 0; $i < 6; $i++) {
            $window[] = date('Y-m', strtotime("{$now}-01 -{$i} months"));
        }

        $groups = [];

        foreach ($posts as $post) {
            $key = substr($post->isoDate(), 0, 7);
            $key = in_array($key, $window, true) ? $key : 'older';

            $groups[$key] ??= [
                'older' => $key === 'older',
                'year' => $key === 'older' ? null : (int) substr($key, 0, 4),
                'month' => $key === 'older' ? null : (int) substr($key, 5, 2),
                'posts' => [],
            ];
            $groups[$key]['posts'][] = $post;
        }

        // The window runs newest to oldest, and older posts come last.
        $ordered = [];

        foreach ([...$window, 'older'] as $key) {
            if (isset($groups[$key])) {
                $ordered[] = $groups[$key];
            }
        }

        return $ordered;
    },

    /** A single post: /fr/blog/life-events/. */
    'postPath' => function ($page, string $slug, ?string $locale = null) {
        return $page->localePath('blog', $locale ?: $page->lang()) . "{$slug}/";
    },

    /** The same post as plain Markdown: /fr/blog/life-events.md. */
    'postMarkdownPath' => function ($page, string $slug, ?string $locale = null) {
        return $page->localePath('blog', $locale ?: $page->lang()) . "{$slug}.md";
    },

    /**
     * The current page as plain Markdown: /fr/tarifs/ is /fr/tarifs.md, and
     * /fr/ is /fr.md. Every page has one. Blog posts and handbook articles get
     * theirs from Jigsaw, written from their source text, and every other page
     * from scripts/markdown/pages.php, converted from the built HTML. The
     * head's `text/markdown` alternate and the footer's link both read it.
     */
    'markdownPath' => function ($page) {
        return rtrim($page->canonicalPath(), '/') . '.md';
    },

    /**
     * The RSS feed: /fr/blog/feed.xml. One per locale, like everything else
     * here, so a reader who subscribes from the French blog gets a feed whose
     * links land back on the French pages.
     */
    'feedPath' => function ($page, ?string $locale = null) {
        return $page->blogPath($locale) . 'feed.xml';
    },

    /**
     * Where a page is canonical, in any locale. Three shapes live behind one
     * call — an ordinary page named by its route key, the blog index, and a
     * post — so canonical, hreflang, the sitemap and the dead-link
     * checker cannot drift apart. Adding a fourth shape means editing here once.
     */
    'canonicalPath' => function ($page, ?string $locale = null) {
        $locale = $locale ?: $page->lang();

        if ($page->page === 'post') {
            return $page->postPath($page->slug, $locale);
        }

        if ($page->page === 'blog') {
            return $page->blogPath($locale);
        }

        if ($page->page === 'handbookArticle') {
            return $page->handbookPath($page->slug, $locale);
        }

        if ($page->page === 'guide') {
            return $page->guidePath($page->slug, $locale);
        }

        return $page->localePath($page->page, $locale);
    },

    /**
     * The page each feature page goes deeper into, for its breadcrumb: route
     * key to route key. A page left out hangs straight off the homepage.
     */
    'breadcrumbParents' => [
        'details' => 'people',
        'relationships' => 'people',
        'timelineReminders' => 'people',
        'timeline' => 'people',
        'reminders' => 'people',
        'inventory' => 'possessions',
        'locations' => 'possessions',
        'maintenanceLoans' => 'possessions',
        'notes' => 'knowledge',
        'lists' => 'knowledge',
        'folders' => 'knowledge',
    ],

    /**
     * Where this page sits in the site, ending with the page itself: a list of
     * ['name' => ..., 'path' => ...], root-relative.
     *
     * One source for both readers of it, the BreadcrumbList in the JSON-LD and
     * the bar under the header, so what a search result shows and what the
     * page shows cannot disagree.
     *
     * The homepage gets no trail: a one-item breadcrumb states that the root
     * is the root. Everything else starts there and adds what its URL already
     * says.
     */
    'breadcrumbTrail' => function ($page) {
        if ($page->page === 'home') {
            return [];
        }

        $trail = [['name' => $page->t('meta.breadcrumb.home'), 'path' => $page->localePath('home')]];

        if ($page->page === 'post') {
            $trail[] = ['name' => $page->t('meta.breadcrumb.blog'), 'path' => $page->blogPath()];
            $trail[] = ['name' => $page->title, 'path' => $page->postPath($page->slug)];
        } elseif ($page->page === 'handbookArticle') {
            $trail[] = ['name' => $page->t('meta.breadcrumb.handbook'), 'path' => $page->localePath('handbook')];
            $trail[] = ['name' => $page->title, 'path' => $page->handbookPath($page->slug)];
        } elseif ($page->page === 'guide') {
            $trail[] = ['name' => $page->t('meta.breadcrumb.guides'), 'path' => $page->localePath('guides')];
            $trail[] = ['name' => $page->title, 'path' => $page->guidePath($page->slug)];
        } elseif ($page->page === 'blog') {
            $trail[] = ['name' => $page->t('meta.breadcrumb.blog'), 'path' => $page->blogPath()];
        } else {
            // A page that goes deeper into another one names it first: the
            // details page sits under the people page.
            if ($parent = $page->breadcrumbParents[$page->page] ?? null) {
                $trail[] = [
                    'name' => $page->t("meta.breadcrumb.{$parent}"),
                    'path' => $page->localePath($parent),
                ];
            }

            $trail[] = [
                'name' => $page->t("meta.breadcrumb.{$page->page}"),
                'path' => $page->localePath($page->page),
            ];
        }

        return $trail;
    },

    /**
     * When the page behind a route key was last changed: `$page->lastmodFor('pricing')`.
     *
     * Throws on a key with no entry, the same way `t()` throws on a missing
     * translation, because a page added to `routes` and forgotten here would
     * otherwise drop out of the sitemap's lastmod silently. A build that fails
     * naming the key is a one-line fix; a sitemap quietly missing a date is not
     * something anybody goes looking for.
     */
    'lastmodFor' => function ($page, string $key) {
        $date = $page->lastmod[$key] ?? null;

        if ($date === null) {
            throw new Exception("Missing lastmod for page [{$key}]. Add it to the 'lastmod' map in config.php.");
        }

        return $date;
    },

    /**
     * The sharing image a page points at: its own card where it has one, the
     * home page's card of the same locale otherwise. Returns `path`, `type`
     * and `alt`.
     *
     * A page has its own card when lang/en.php gives it a `meta.<key>.ogImage`
     * block, which is also what `npm run og` reads to draw it into
     * source/og/<key>-<locale>.jpg. English decides, and the locale's block is
     * then read through `t()`, so a translation missing its card throws like
     * any other missing key rather than quietly falling back. The dead-link
     * check fails a build whose card was never generated.
     *
     * Handbook articles, posts and guides have a card each, from their front
     * matter: `handbook-<slug>-<locale>.jpg`, `blog-<slug>-<locale>.jpg` and
     * `guide-<slug>-<locale>.jpg`.
     *
     * `alt` is optional in a card: without one, the image is described by
     * the words written on it, which is most of what it says.
     */
    'ogImage' => function ($page) {
        static $english = null;
        $english ??= require __DIR__ . '/lang/en.php';

        /**
         * The URL carries a hash of the file: `/og/pricing-fr.jpg?v=3f9a1c2e`.
         * Facebook, LinkedIn, X and Slack keep an image by its URL for weeks,
         * whatever the headers say, so a redrawn card only reaches them under
         * a new URL. An unchanged card keeps its URL and its cached copies.
         * A missing file gets no hash, and the dead-link check fails the build.
         */
        $versioned = function (string $path) {
            $file = __DIR__ . '/source' . $path;

            return is_file($file) ? $path . '?v=' . substr(md5_file($file), 0, 8) : $path;
        };

        $key = $page->page;

        // A handbook article's or a post's card is drawn from its own front
        // matter (see scripts/og/cards.php), and a `card` map there can
        // override it.
        if (in_array($key, ['handbookArticle', 'post', 'guide'], true)) {
            $card = $page->card ?? [];
            $card = $card instanceof \TightenCo\Jigsaw\IterableObject ? $card->toArray() : (array) $card;
            $prefix = ['post' => 'blog', 'handbookArticle' => 'handbook', 'guide' => 'guide'][$key];

            return [
                'path' => $versioned("/og/{$prefix}-{$page->slug}-{$page->locale}.jpg"),
                'type' => 'image/jpeg',
                'alt' => $card['alt'] ?? implode(' ', array_filter([
                    'Monica.',
                    ($card['title'] ?? $page->title) . '.',
                    $card['description'] ?? $page->description,
                ])),
            ];
        }

        $own = Arr::has($english, "meta.{$key}.ogImage");

        $key = $own ? $key : 'home';
        $card = $page->t("meta.{$key}.ogImage");
        $alt = $card['alt'] ?? implode(' ', array_filter([
            'Monica.',
            $card['title'],
            $card['accent'] ?? null,
            $card['description'] ?? null,
        ]));

        return [
            'path' => $versioned("/og/{$key}-{$page->locale}.jpg"),
            'type' => 'image/jpeg',
            'alt' => $alt,
        ];
    },

    /**
     * The same page in every locale, for the language menu and hreflang.
     * `href` is for markup, `absolute` is for the head and the sitemap.
     *
     */
    'alternates' => function ($page, ?string $key = null) {
        $routeKey = $key;

        if ($routeKey === null && ! in_array($page->page, ['blog', 'post', 'handbookArticle', 'guide'], true)) {
            $routeKey = $page->page;
        }

        // An article exists in the locales the handbook does, and no others;
        // a guide in the locales its prefix has.
        $localesFrom = $routeKey ?? (['handbookArticle' => 'handbook', 'guide' => 'guides'][$page->page] ?? null);

        $locales = $localesFrom
            ? collect($page->routes[$localesFrom])->keys()->all()
            : $page->locales;

        return collect($locales)
            ->map(function ($locale) use ($page, $key) {
                $path = $key ? $page->localePath($key, $locale) : $page->canonicalPath($locale);

                return [
                    'locale' => $locale,
                    'href' => $path,
                    'absolute' => $page->absolute($path),
                ];
            })
            ->all();
    },
];
