<?php

/**
 * The catalogue of what others have published about Monica, for the press page
 * and the homepage section: read from source/_press/, checked, sorted, counted.
 *
 * Every rule an entry breaks is listed at once, with the entry's id, in one
 * exception that stops the build. How to add an entry is in
 * .claude/skills/press-mentions.
 *
 * Only public mentions ever leave this class: drafts and archived entries are
 * checked like the others, then left out.
 */
final class PressCatalogue
{
    /** In the order the page lists them. Their names are `press.categories` in lang/. */
    public const CATEGORIES = ['press', 'reviews', 'personal-stories', 'tutorials', 'videos', 'podcasts-talks', 'community', 'directories', 'open-source', 'archives'];

    private const SOURCE_FIELDS = ['name', 'website_url', 'country', 'country_source', 'uncertain', 'logo', 'logo_attribution'];

    private const MENTION_FIELDS = [
        'id', 'source_id', 'title', 'url', 'alternate_urls', 'authors', 'description', 'category', 'language',
        'country', 'country_source', 'published_at', 'published_year', 'monica_version', 'relation', 'tags',
        'access', 'status', 'verification_status', 'last_verified_at', 'first_discovered_at',
    ];

    private const ENUMS = [
        'category' => self::CATEGORIES,
        'relation' => ['team', 'partner', 'competitor', 'sponsored'],
        'access' => ['public', 'paywalled', 'restricted', 'unknown'],
        'status' => ['draft', 'published', 'archived'],
        'verification_status' => ['verified', 'partial', 'unreachable', 'unverified'],
    ];

    private const FIGURES = ['mentions', 'sources', 'languages', 'countries'];

    /** @var list<array> public mentions, in the order of the page */
    public readonly array $mentions;

    /** @var list<string> possible duplicates, which do not stop the build */
    public readonly array $warnings;

    private array $selections;

    /** @var array<string, array<string, string>> locale to mention id to text */
    private array $descriptions = [];

    private array $errors = [];

    public function __construct(private readonly string $directory, private readonly string $flags)
    {
        $sources = $this->json('sources.json');
        $this->checkSources($sources);

        $entries = [];
        foreach (glob("{$directory}/publications/*.json") as $file) {
            $year = basename($file, '.json');
            foreach ($this->json("publications/{$year}.json") as $entry) {
                $entries[] = [$entry, $year];
            }
        }
        $this->checkMentions($entries, $sources);

        $mentions = [];
        foreach ($entries as [$entry]) {
            if (($entry['status'] ?? null) === 'published' && isset($sources[$entry['source_id'] ?? ''], $entry['id'])) {
                $mentions[$entry['id']] = $this->complete($entry, $sources[$entry['source_id']]);
            }
        }
        $this->checkFlags($mentions);

        $this->selections = $this->json('selections.json');
        $this->checkSelections($mentions);

        $ids = array_column(array_column($entries, 0), 'id');
        foreach (glob("{$directory}/descriptions/*.json") as $file) {
            $locale = basename($file, '.json');
            $this->descriptions[$locale] = $this->json("descriptions/{$locale}.json");
            foreach (array_diff(array_keys($this->descriptions[$locale]), $ids) as $id) {
                $this->errors[] = "descriptions/{$locale}.json: [{$id}] is not a mention.";
            }
        }

        if ($this->errors) {
            throw new Exception("The press catalogue has errors:\n  - " . implode("\n  - ", $this->errors));
        }

        $this->warnings = $this->possibleDuplicates(array_column($entries, 0));

        usort($mentions, fn ($a, $b) => [$a['rank'], $b['date'], mb_strtolower($a['title'])] <=> [$b['rank'], $a['date'], mb_strtolower($b['title'])]);
        $this->mentions = $mentions;
    }

    /** The public mentions of each category that has any. */
    public function byCategory(): array
    {
        $groups = [];
        foreach ($this->mentions as $mention) {
            $groups[$mention['category']][] = $mention;
        }

        return $groups;
    }

    /** The figures shown above the list, without those the editor hides. */
    public function figures(): array
    {
        $count = fn (array $values) => count(array_unique(array_filter($values)));
        $figures = [
            'mentions' => count($this->mentions),
            'sources' => $count(array_column($this->mentions, 'source_id')),
            'languages' => $count(array_column($this->mentions, 'language')),
            'countries' => $count(array_column($this->mentions, 'country')),
        ];

        return array_diff_key($figures, array_flip($this->selections['hiddenFigures'] ?? []));
    }

    /** `press` or `homepage`, in the editor's order. */
    public function selection(string $list): array
    {
        $byId = array_column($this->mentions, null, 'id');

        return array_map(fn ($id) => $byId[$id], $this->selections[$list] ?? []);
    }

    /** A mention's description in a locale, or null when only the English one exists. */
    public function translation(string $id, string $locale): ?string
    {
        return $this->descriptions[$locale][$id] ?? null;
    }

    /** What a template reads besides the entry's own fields. */
    private function complete(array $mention, array $source): array
    {
        $rel = array_filter([
            ($mention['relation'] ?? null) === 'sponsored' ? 'sponsored' : null,
            ($source['uncertain'] ?? false) ? 'nofollow' : null,
        ]);
        $year = $mention['published_year'] ?? substr($mention['published_at'] ?? '', 0, 4);

        return [
            ...$mention,
            'source' => $source['name'] ?? '',
            'country' => $mention['country'] ?? $source['country'] ?? null,
            'year' => (string) $year,
            // A year alone sorts after the year's full dates, and no date last.
            'date' => $mention['published_at'] ?? (string) $year,
            'rank' => array_search($mention['category'] ?? null, self::CATEGORIES, true),
            'rel' => implode(' ', $rel) ?: null,
        ];
    }

    private function checkSources(array $sources): void
    {
        foreach ($sources as $id => $source) {
            $at = "source [{$id}]";
            $this->checkId((string) $id, $at);
            $this->checkFields($source, self::SOURCE_FIELDS, $at);
            $this->require(($source['name'] ?? '') !== '', "{$at} has no name.");
            $this->checkCountry($source, $at);

            if (isset($source['website_url'])) {
                $this->checkAddress($source['website_url'], $at);
            }
            if (isset($source['logo'])) {
                $this->require(isset($source['logo_attribution']), "{$at} has a logo without `logo_attribution`, the permission to use it.");
            }
        }
    }

    private function checkMentions(array $entries, array $sources): void
    {
        $ids = [];
        $addresses = [];

        foreach ($entries as [$entry, $file]) {
            $id = $entry['id'] ?? '(no id)';
            $at = "mention [{$id}]";

            $this->checkId($id, $at);
            $this->require(! isset($ids[$id]), "{$at} appears twice.");
            $ids[$id] = true;

            $this->checkFields($entry, self::MENTION_FIELDS, $at);
            $this->require(isset($sources[$entry['source_id'] ?? '']), "{$at} names an unknown source [" . ($entry['source_id'] ?? '') . '].');

            foreach (self::ENUMS as $field => $allowed) {
                $required = in_array($field, ['category', 'status', 'verification_status'], true);
                if ($required || isset($entry[$field])) {
                    $value = $entry[$field] ?? '';
                    $this->require(in_array($value, $allowed, true), "{$at} has an unknown {$field} [{$value}].");
                }
            }

            if (isset($entry['language'])) {
                $this->checkLanguage($entry['language'], $at);
            }
            $this->checkCountry($entry, $at, $sources[$entry['source_id'] ?? '']['country'] ?? null);
            $this->checkDates($entry, $file, $at);

            foreach ([['url' => $entry['url'] ?? ''], ...($entry['alternate_urls'] ?? [])] as $index => $link) {
                if ($index > 0) {
                    $this->checkFields($link, ['url', 'kind', 'language'], "{$at}, alternate_urls");
                    $kind = $link['kind'] ?? '';
                    $this->require(in_array($kind, ['reprint', 'translation', 'recording', 'page'], true), "{$at} has an alternate address of unknown kind [{$kind}].");
                    if (isset($link['language'])) {
                        $this->checkLanguage($link['language'], $at);
                    }
                }

                $url = $link['url'] ?? '';
                if (! $this->checkAddress($url, $at)) {
                    continue;
                }
                $key = self::normalized($url);
                $this->require(! isset($addresses[$key]), "{$at} repeats the address {$url}, already in [" . ($addresses[$key] ?? '') . '].');
                $addresses[$key] ??= $id;
            }

            if (($entry['status'] ?? null) === 'published') {
                $verification = $entry['verification_status'] ?? '';
                $this->require(in_array($verification, ['verified', 'partial'], true), "{$at} is published but {$verification}.");
                foreach (['title', 'description', 'last_verified_at'] as $field) {
                    $this->require(($entry[$field] ?? '') !== '', "{$at} is published without `{$field}`.");
                }
            }
        }
    }

    private function checkSelections(array $mentions): void
    {
        $this->checkFields($this->selections, ['press', 'homepage', 'hiddenFigures'], 'selections.json');

        foreach (['press', 'homepage'] as $list) {
            $ids = $this->selections[$list] ?? [];
            $at = "selections.json, {$list}";

            if ($list === 'homepage' && $ids === []) {
                continue;
            }
            $this->require(count($ids) >= 4 && count($ids) <= 6, "{$at}: names " . count($ids) . ' mentions instead of 4 to 6.');
            $this->require($ids === array_unique($ids), "{$at}: names a mention twice.");

            foreach ($ids as $id) {
                $this->require(($mentions[$id]['verification_status'] ?? null) === 'verified', "{$at}: [{$id}] is not a published, verified mention.");
            }
        }

        foreach (array_diff($this->selections['hiddenFigures'] ?? [], self::FIGURES) as $figure) {
            $this->errors[] = "selections.json, hiddenFigures: [{$figure}] is not a figure.";
        }
    }

    private function checkFlags(array $mentions): void
    {
        preg_match_all("/(?:@case\('|^\s*')([A-Z]{2})'/m", file_get_contents($this->flags), $drawn);

        foreach ($mentions as $id => $mention) {
            if ($mention['country'] !== null) {
                $this->require(in_array($mention['country'], $drawn[1], true), "mention [{$id}]: no flag is drawn for [{$mention['country']}] in _partials/flag.blade.php.");
            }
        }
    }

    private function checkCountry(array $entry, string $at, ?string $known = null): void
    {
        if (! isset($entry['country'])) {
            return;
        }
        $this->require(preg_match('/^[A-Z]{2}$/', $entry['country']) === 1, "{$at} has a malformed country [{$entry['country']}].");
        if ($entry['country'] !== $known) {
            $this->require(isset($entry['country_source']), "{$at} has a country without `country_source`, the page that proves it.");
        }
        if (isset($entry['country_source'])) {
            $this->checkAddress($entry['country_source'], $at);
        }
    }

    private function checkDates(array $entry, string $file, string $at): void
    {
        foreach (['published_at', 'last_verified_at', 'first_discovered_at'] as $field) {
            if (isset($entry[$field])) {
                $valid = preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $entry[$field], $d) && checkdate((int) $d[2], (int) $d[3], (int) $d[1]);
                $this->require($valid, "{$at} has a malformed {$field} [{$entry[$field]}].");
            }
        }

        $fromDate = isset($entry['published_at']) ? substr($entry['published_at'], 0, 4) : null;
        $year = (string) ($entry['published_year'] ?? $fromDate ?? 'undated');
        $this->require($fromDate === null || $year === $fromDate, "{$at} has a year [{$year}] that is not its date's.");
        $this->require($year === $file, "{$at} belongs in publications/{$year}.json, not in {$file}.json.");
    }

    private function checkLanguage(string $language, string $at): void
    {
        $this->require(preg_match('/^[a-z]{2,3}(-[A-Z][a-z]{3})?(-[A-Z]{2})?$/', $language) === 1, "{$at} has a malformed language [{$language}].");
    }

    private function checkId(string $id, string $at): void
    {
        $this->require(preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $id) === 1, "{$at}: an id is lowercase letters, digits and hyphens.");
    }

    private function checkFields(array $entry, array $known, string $at): void
    {
        foreach (array_diff(array_keys($entry), $known) as $field) {
            $this->errors[] = "{$at} has an unknown field [{$field}].";
        }
    }

    private function checkAddress(string $url, string $at): bool
    {
        $parts = parse_url($url) ?: [];
        $valid = in_array($parts['scheme'] ?? '', ['http', 'https'], true)
            && ($parts['host'] ?? '') !== ''
            && ! isset($parts['user']) && ! isset($parts['pass'])
            && ! preg_match('/[\s"<>]/', $url);
        $this->require($valid, "{$at} has an invalid address [{$url}].");

        return $valid;
    }

    /** One address for what a reader would call the same page. */
    private static function normalized(string $url): string
    {
        $parts = parse_url($url);
        $query = array_filter(
            explode('&', $parts['query'] ?? ''),
            fn ($pair) => $pair !== '' && ! preg_match('/^(utm_\w+|fbclid|gclid)(=|$)/i', $pair),
        );

        return preg_replace('/^www\./', '', strtolower($parts['host']))
            . rtrim($parts['path'] ?? '', '/')
            . ($query ? '?' . implode('&', $query) : '')
            . (isset($parts['fragment']) ? '#' . $parts['fragment'] : '');
    }

    /** Two ids with one title and one source: often one publication entered twice. */
    private function possibleDuplicates(array $entries): array
    {
        $seen = [];
        $warnings = [];
        foreach ($entries as $entry) {
            if (! isset($entry['title'])) {
                continue;
            }
            $key = $entry['source_id'] . ' ' . mb_strtolower(trim($entry['title']));
            if (isset($seen[$key])) {
                $warnings[] = "[{$entry['id']}] has the title and the source of [{$seen[$key]}].";
            }
            $seen[$key] ??= $entry['id'];
        }

        return $warnings;
    }

    private function require(bool $condition, string $error): void
    {
        if (! $condition) {
            $this->errors[] = $error;
        }
    }

    private function json(string $file): array
    {
        $data = json_decode((string) @file_get_contents("{$this->directory}/{$file}"), true);

        if (! is_array($data)) {
            throw new Exception("The press catalogue cannot read {$file}: " . (json_last_error() ? json_last_error_msg() : 'not a list') . '.');
        }

        return $data;
    }
}
