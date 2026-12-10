{{--
    Everything a crawler or a link preview needs.

    The multilingual half matters as much as the tags themselves: each page
    declares a canonical for itself, an hreflang for every translation
    including itself (reciprocity is what makes Google trust the cluster), and
    an x-default for readers whose language is not one of ours.
--}}
@php
    // Title and description are per page and per locale, so they are keyed by
    // the route name: `meta.home.title`, `meta.pricing.title`. A new page that
    // forgets its block fails the build here rather than shipping a blank head.
    //
    // A post is the exception: its title and description are the post's own, in
    // the language it was written in, so there is nothing in lang/ to look up.
    // A handbook article and a guide are the same exception, each in its own
    // frame, and both are an Article below.
    $isPost = $page->page === 'post';
    $isGuide = $page->page === 'guide';
    $isArticle = $page->page === 'handbookArticle' || $isGuide;

    if ($isPost) {
        $title = $page->t('meta.post.title', [':title' => $page->title]);
        $description = $page->description;
    } elseif ($isArticle) {
        $title = $page->t("meta.{$page->page}.title", [':title' => $page->title]);
        $description = $page->description;
    } else {
        $title = $page->t("meta.{$page->page}.title");
        $description = $page->t("meta.{$page->page}.description");
    }

    // Articles already have their own editorial title and summary. Landing
    // pages keep separate search and sharing copy in their locale dictionary.
    $ogTitle = ($isPost || $isArticle) ? $page->title : $page->t("meta.{$page->page}.ogTitle");
    $ogDescription = ($isPost || $isArticle) ? $description : $page->t("meta.{$page->page}.ogDescription");

    // Jigsaw hands a paginated template its current page as a view variable.
    // `$page->pagination` is a different thing — the front-matter block that
    // asked for pagination in the first place — so it is deliberately not what
    // is read here.
    $number = isset($pagination) ? $pagination->currentPage : 1;

    // Page 2 of a list is not the list. Saying so keeps four pages of the blog
    // from competing for the same result with the same title.
    if ($number > 1) {
        $title = $page->t('meta.paginated', [
            ':title' => $title,
            ':page' => $number,
            ':total' => $pagination->totalPages,
        ]);
        $description = $page->t('meta.paginatedDescription', [
            ':page' => $number,
            ':total' => $pagination->totalPages,
        ]);
        $ogTitle = $title;
        $ogDescription = $description;
    }

    $canonical = $page->absolute($page->canonicalPath(null, $number));
    $alternates = $page->alternates(null, $number);

    // The page's own card, or the homepage's for the blog and the handbook.
    // 1200x630 and per locale, so a link shared in French previews in French.
    // Drawn by `npm run og`.
    $card = $page->ogImage($number);
    $ogImage = $page->absolute($card['path']);

    // ------------------------------------------------------- structured data

    /**
     * One graph per page, cross-referenced by @id rather than repeated.
     *
     * The two site-wide nodes keep a fixed @id on every page of every locale,
     * so a crawler reading fifty pages sees one Organization and one WebSite
     * rather than fifty of each. Everything below them is per page and hangs
     * its @id off the canonical, which is unique by construction.
     */
    $organization = $page->absolute('/#organization');
    $website = $page->absolute('/#website');
    $software = $page->absolute('/#software');
    $webPage = $canonical . '#webpage';
    $breadcrumb = $canonical . '#breadcrumb';
    $isProductPage = in_array($page->page, ['home', 'pricing', 'people', 'details', 'timelineReminders', 'possessions', 'inventory', 'locations', 'maintenanceLoans', 'knowledge', 'notes', 'lists', 'folders', 'personalData', 'aiMemory', 'mcpServer'], true);

    // Where this page sits in the site. The bar under the header draws the
    // same trail (`_partials/breadcrumb.blade.php`), from the same helper.
    $trail = $page->breadcrumbTrail($number);

    /**
     * What kind of page this is, where schema.org has a word for it. The blog
     * index is a list of other pages, the team and about pages are about the
     * people behind the product, and the support page is how to reach them;
     * everything else is an ordinary WebPage, including a
     * post, which carries its BlogPosting as a separate node.
     */
    $webPageType = ['blog' => 'CollectionPage', 'handbook' => 'CollectionPage', 'guides' => 'CollectionPage', 'team' => 'AboutPage', 'about' => 'AboutPage', 'support' => 'ContactPage'][$page->page] ?? 'WebPage';

    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $organization,
                'name' => 'Monica',
                'url' => $page->absolute('/'),
                'logo' => $page->absolute('/assets/images/monica-panda-mark.jpg'),
                'sameAs' => [$page->links['github']],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $website,
                'name' => 'Monica',
                'url' => $page->absolute('/'),

                // The site's description, not the page's. This node has one
                // @id across the whole site, so letting the current page fill
                // it in would describe the same thing fifty different ways.
                'description' => $page->t('meta.home.description'),
                'inLanguage' => $page->languageTag(),
                'publisher' => ['@id' => $organization],
            ],
            array_filter([
                '@type' => $webPageType,
                '@id' => $webPage,
                'url' => $canonical,
                'name' => $title,
                'description' => $description,
                'inLanguage' => $page->languageTag(),
                'isPartOf' => ['@id' => $website],
                'about' => $isProductPage ? ['@id' => $software] : null,
                'breadcrumb' => count($trail) > 1 ? ['@id' => $breadcrumb] : null,
                'datePublished' => ($isPost || $isGuide) ? $page->isoDate() : null,
                'dateModified' => ($isPost || $isArticle) ? $page->lastmodDate() : null,
                'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $ogImage, 'width' => 1200, 'height' => 630],
            ]),
        ],
    ];

    /**
     * A trail of one is the page itself and says nothing, so it is not worth a
     * node. Every crumb keeps its `item`, the last one included: the URL is
     * real, and the dead-link checker reads `item` like any other link.
     */
    if (count($trail) > 1) {
        $structuredData['@graph'][] = [
            '@type' => 'BreadcrumbList',
            '@id' => $breadcrumb,
            'itemListElement' => collect($trail)
                ->values()
                ->map(fn ($crumb, $index) => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $crumb['name'],
                    'item' => $page->absolute($crumb['path']),
                ])
                ->all(),
        ];
    }

    /**
     * The product itself, on the product landing pages and pricing. The
     * shared @id identifies one application across its different use cases.
     * Editorial articles and individual feature pages keep their own types.
     *
     * No aggregateRating. We have no review data, and inventing one is the
     * fastest way to a manual action.
     */
    if ($isProductPage) {
        $pricing = $page->absolute($page->localePath('pricing'));
        $currency = $page->plans['currency'];

        // The monthly and yearly prices are subscriptions, so each says what it
        // buys and for how long: a bare `price` of 90 would read as a one-off
        // purchase.
        $subscription = fn (string $name, string $amount, string $unit) => [
            '@type' => 'Offer',
            'name' => $name,
            'price' => $amount,
            'priceCurrency' => $currency,
            'url' => $pricing,
            'availability' => 'https://schema.org/InStock',
            'priceSpecification' => [
                '@type' => 'UnitPriceSpecification',
                'price' => $amount,
                'priceCurrency' => $currency,
                'referenceQuantity' => [
                    '@type' => 'QuantitativeValue',
                    'value' => 1,

                    // UN/CEFACT codes: MON is a month, ANN a year.
                    'unitCode' => $unit,
                ],
            ],
        ];

        $structuredData['@graph'][] = [
            '@type' => 'SoftwareApplication',
            '@id' => $software,
            'name' => 'Monica',
            'url' => $page->absolute('/'),
            'description' => $page->t('meta.home.description'),

            // schema.org's vocabulary has no "personal CRM", and the closest
            // term it does have is the one Google's own examples use for this
            // kind of product.
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web',
            'inLanguage' => array_map(fn ($locale) => $page->languageTag($locale), $page->locales->toArray()),
            'publisher' => ['@id' => $organization],

            // True because of the self-hosted offer below: the application is
            // free, and the hosted service is what costs money.
            'isAccessibleForFree' => true,
            'license' => 'https://www.gnu.org/licenses/agpl-3.0.html',
            'sameAs' => [$page->links['github']],
            'offers' => [
                $subscription($page->t('meta.software.monthly'), $page->plans['monthly'], 'MON'),
                $subscription($page->t('meta.software.yearly'), $page->plans['yearly'], 'ANN'),

                // Paid once, so a bare price is exactly what it is.
                [
                    '@type' => 'Offer',
                    'name' => $page->t('meta.software.lifetime'),
                    'price' => $page->plans['lifetime'],
                    'priceCurrency' => $currency,
                    'url' => $pricing,
                    'availability' => 'https://schema.org/InStock',
                ],
                [
                    '@type' => 'Offer',
                    'name' => $page->t('meta.software.selfHosted'),
                    'price' => $page->plans['selfHosted'],
                    'priceCurrency' => $currency,
                    'url' => $pricing,
                    'availability' => 'https://schema.org/InStock',
                ],
            ],
        ];
    }

    /**
     * Each free tool is an application of its own, which runs in the
     * browser and costs nothing. No rating: there is no review data to give
     * one.
     */
    if (in_array($page->page, ['vcardToCsv', 'csvToVcard', 'vcardViewer', 'vcardMerger'], true)) {
        $structuredData['@graph'][] = [
            '@type' => 'WebApplication',
            '@id' => $canonical . '#app',
            'name' => $page->t('meta.breadcrumb.' . $page->page),
            'url' => $canonical,
            'description' => $description,
            'applicationCategory' => 'UtilitiesApplication',
            'operatingSystem' => 'Web',
            'browserRequirements' => 'Requires JavaScript',
            'inLanguage' => $page->languageTag(),
            'isAccessibleForFree' => true,
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => $page->plans['currency']],
            'mainEntityOfPage' => ['@id' => $webPage],
            'publisher' => ['@id' => $organization],
        ];
    }

    /**
     * Editorial pages identify their author and modification date. Posts and
     * guides have a publication date; the handbook does not invent one from
     * its last update. Translated articles declare their actual language.
     */
    if ($isPost || $isArticle) {
        $structuredData['@graph'][] = [
            '@type' => $isPost ? 'BlogPosting' : 'Article',
            '@id' => $canonical . ($isPost ? '#post' : '#article'),
            'mainEntityOfPage' => ['@id' => $webPage],
            'isPartOf' => ['@id' => $webPage],
            'headline' => $page->title,
            'description' => $description,
            ...(($isPost || $isGuide) ? ['datePublished' => $page->isoDate()] : []),
            'dateModified' => $page->lastmodDate(),
            'inLanguage' => $page->languageTag(),
            'author' => ['@type' => 'Person', 'name' => ($isPost || $isGuide) ? $page->author : $page->t('handbook.author')],
            'image' => $ogImage,
            'publisher' => ['@id' => $organization],
        ];
    }
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $canonical }}">

{{-- Allow full-size image previews and untruncated snippets in search results. --}}
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">

@foreach ($alternates as $alternate)
    <link rel="alternate" hreflang="{{ $page->languageTag($alternate['locale']) }}" href="{{ $alternate['absolute'] }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ $page->absolute($page->canonicalPath($page->defaultLocale, $number)) }}">
{{-- The page as plain Markdown, for a reader that would rather not parse it.
     The dead-link check resolves it like any other link. --}}
<link rel="alternate" type="text/markdown" href="{{ $page->absolute($page->markdownPath($number)) }}">
{{-- The whole site described for a language model. An agent finds it through a
     link on a page it already reads far more often than by guessing the path,
     so every page points at it. English only, as the file itself is. --}}
<link rel="alternate" type="text/plain" title="llms.txt" href="{{ $page->absolute('/llms.txt') }}">

<meta property="og:type" content="{{ ($isPost || $isArticle) ? 'article' : 'website' }}">
@if ($isPost || $isGuide)
    <meta property="article:published_time" content="{{ $page->isoDate() }}">
    <meta property="article:author" content="{{ $page->author }}">
@endif
@if ($isPost || $isArticle)
    <meta property="article:modified_time" content="{{ $page->lastmodDate() }}">
@endif
<meta property="og:site_name" content="Monica">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="{{ $page->ogLocales[$page->locale] }}">
@foreach ($alternates as $alternate)
    @continue($alternate['locale'] === $page->locale)
    <meta property="og:locale:alternate" content="{{ $page->ogLocales[$alternate['locale']] }}">
@endforeach
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:type" content="{{ $card['type'] }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $card['alt'] }}">

{{-- X and Slack read og:title, og:description and og:image directly. The card
     type has no Open Graph equivalent, so it has to be stated. --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image:alt" content="{{ $card['alt'] }}">

<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
