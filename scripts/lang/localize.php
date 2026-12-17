<?php

/**
 * Keeps lang/<locale>.php in step with lang/en.php without anyone opening a
 * whole locale file (each is several hundred thousand characters).
 *
 *   php scripts/lang/localize.php --check
 *       Counts, per locale, the strings missing and the keys en.php no longer
 *       has. Fails when a string is missing. Writes nothing.
 *
 *   php scripts/lang/localize.php --missing=fr [--since=main]
 *       Prints, as JSON, what fr still has to translate:
 *       {"meta.pricing.title": {"en": "Pricing", "fr": ""}}.
 *       With --since, also every string whose English changed since that git
 *       ref, with its current translation to correct. Writes nothing.
 *
 *   php scripts/lang/localize.php --merge=fr --from=<file>
 *       Writes the translations of a file of the same shape (or a plain
 *       {"path": "translation"} object) into lang/fr.php. A missing key is
 *       inserted where en.php has it, comments included; an existing one is
 *       replaced in place. Every other byte of the file is kept. Refuses a
 *       path en.php does not have, and then writes nothing.
 *
 * A path joins keys with dots; a key that holds a dot is written in brackets
 * (`changelog.[3.0].title`). List items are numbered from 0.
 */

const LANG_DIR = __DIR__ . '/../../lang';

$options = getopt('', ['check', 'missing:', 'since:', 'merge:', 'from:']);

exit(match (true) {
    isset($options['check']) => check(),
    isset($options['missing']) => printMissing($options['missing'], $options['since'] ?? null),
    isset($options['merge']) => merge($options['merge'], $options['from'] ?? ''),
    default => usage(),
});

function usage(): int
{
    fwrite(STDERR, "Usage: localize.php --check | --missing=<locale> [--since=<ref>] | --merge=<locale> --from=<file>\n");

    return 2;
}

/* ---------- Parsing ---------- */

/**
 * Reads a lang file into a tree of entries, keeping for each the token range
 * it covers so it can be copied or replaced without touching anything else.
 *
 * @return array{tokens: list<string>, root: array}
 */
function parse(string $source): array
{
    $raw = token_get_all($source);
    $tokens = [];
    $kinds = [];

    foreach ($raw as $token) {
        $tokens[] = is_array($token) ? $token[1] : $token;
        $kinds[] = is_array($token) ? $token[0] : $token;
    }

    $position = array_search('[', $kinds, true);
    $root = parseArray($tokens, $kinds, $position);

    return ['tokens' => $tokens, 'root' => $root];
}

function skipTrivia(array $kinds, int $i): int
{
    while (in_array($kinds[$i], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
        $i++;
    }

    return $i;
}

/** Parses the array literal opening at $open. */
function parseArray(array $tokens, array $kinds, int $open): array
{
    $entries = [];
    $autoIndex = 0;
    $i = $open + 1;
    $previousEnd = $open;

    while (true) {
        $i = skipTrivia($kinds, $i);

        if ($kinds[$i] === ']') {
            return ['open' => $open, 'close' => $i, 'entries' => $entries];
        }

        $first = $i;
        $after = skipTrivia($kinds, $i + 1);

        if ($kinds[$after] === T_DOUBLE_ARROW) {
            $key = phpString($tokens[$first], $kinds[$first]);
            $i = skipTrivia($kinds, $after + 1);
        } else {
            $key = $autoIndex++;
        }

        if ($kinds[$i] === '[') {
            $value = ['type' => 'array'] + parseArray($tokens, $kinds, $i);
            $valueEnd = $value['close'];
        } else {
            $value = ['type' => $kinds[$i] === T_CONSTANT_ENCAPSED_STRING ? 'string' : 'other', 'token' => $i];
            $valueEnd = $i;
        }

        $next = skipTrivia($kinds, $valueEnd + 1);
        $end = $kinds[$next] === ',' ? $next : $valueEnd;

        $entries[(string) $key] = [
            'start' => $previousEnd + 1,
            'end' => $end,
            'hasComma' => $kinds[$next] === ',',
            'value' => $value,
        ];

        $previousEnd = $end;
        $i = $end + 1;
    }
}

function phpString(string $text, int|string $kind): string
{
    if ($kind !== T_CONSTANT_ENCAPSED_STRING) {
        return $text;
    }

    return eval('return ' . $text . ';');
}

function encode(string $value): string
{
    return '"' . strtr($value, ['\\' => '\\\\', '"' => '\\"', '$' => '\\$', "\n" => '\\n']) . '"';
}

function pathOf(array $keys): string
{
    return implode('.', array_map(fn ($key) => str_contains((string) $key, '.') ? "[$key]" : (string) $key, $keys));
}

/** @return array<string, string> every string leaf, by path, in file order */
function strings(array $node, array $tokens, array $prefix = []): array
{
    $out = [];

    foreach ($node['entries'] as $key => $entry) {
        $keys = [...$prefix, $key];

        if ($entry['value']['type'] === 'array') {
            $out += strings($entry['value'], $tokens, $keys);
        } elseif ($entry['value']['type'] === 'string') {
            $out[pathOf($keys)] = phpString($tokens[$entry['value']['token']], T_CONSTANT_ENCAPSED_STRING);
        }
    }

    return $out;
}

/**
 * Whether the locale has the string en.php has at $keys. A list that is an
 * item of another list (a row of demo data) counts as one block: some locales
 * sort those rows in their own alphabetical order, so their insides are not
 * compared position by position.
 */
function covered(array $node, array $keys): bool
{
    $parentIsList = false;

    foreach ($keys as $key) {
        $entry = $node['entries'][(string) $key] ?? null;

        if ($entry === null) {
            return false;
        }

        if ($entry['value']['type'] !== 'array') {
            return true;
        }

        $isList = array_keys($entry['value']['entries']) === range(0, count($entry['value']['entries']) - 1);

        if ($parentIsList && $isList) {
            return true;
        }

        $parentIsList = $isList;
        $node = $entry['value'];
    }

    return true;
}

/** @return array<string, list<string|int>> the keys of every string leaf, by path */
function leafKeys(array $node, array $prefix = []): array
{
    $out = [];

    foreach ($node['entries'] as $key => $entry) {
        $keys = [...$prefix, $key];

        if ($entry['value']['type'] === 'array') {
            $out += leafKeys($entry['value'], $keys);
        } elseif ($entry['value']['type'] === 'string') {
            $out[pathOf($keys)] = $keys;
        }
    }

    return $out;
}

/** @return list<string> paths of en.php strings the locale lacks */
function missingPaths(array $en, array $target): array
{
    $out = [];

    foreach (leafKeys($en['root']) as $path => $keys) {
        if (! covered($target['root'], $keys)) {
            $out[] = $path;
        }
    }

    return $out;
}

/** @return list<string> paths of every entry, arrays included */
function allPaths(array $node, array $prefix = []): array
{
    $out = [];

    foreach ($node['entries'] as $key => $entry) {
        $keys = [...$prefix, $key];
        $out[] = pathOf($keys);

        if ($entry['value']['type'] === 'array') {
            array_push($out, ...allPaths($entry['value'], $keys));
        }
    }

    return $out;
}

function load(string $locale): array
{
    $file = LANG_DIR . "/$locale.php";

    if (! is_file($file)) {
        fwrite(STDERR, "There is no lang/$locale.php.\n");
        exit(1);
    }

    return parse(file_get_contents($file));
}

function locales(): array
{
    $locales = array_map(fn ($file) => basename($file, '.php'), glob(LANG_DIR . '/*.php'));

    return array_values(array_diff($locales, ['en']));
}

/* ---------- Commands ---------- */

function check(): int
{
    $en = load('en');
    $enPaths = allPaths($en['root']);
    $failed = false;

    foreach (locales() as $locale) {
        $file = load($locale);
        $missing = missingPaths($en, $file);
        $extra = array_filter(
            array_diff(allPaths($file['root']), $enPaths),
            fn ($path) => ! preg_match('/\.\d+\.\d+(\.|$)/', $path),
        );
        $failed = $failed || $missing !== [];

        printf("%s: %d missing, %d not in en.php\n", $locale, count($missing), count($extra));

        foreach (array_slice($extra, 0, 10) as $path) {
            echo "  extra $path\n";
        }
    }

    return $failed ? 1 : 0;
}

function printMissing(string $locale, ?string $since): int
{
    $en = load('en');
    $file = load($locale);
    $english = strings($en['root'], $en['tokens']);
    $translated = strings($file['root'], $file['tokens']);
    $changed = [];

    if ($since !== null) {
        exec('git show ' . escapeshellarg("$since:lang/en.php") . ' 2>/dev/null', $lines, $status);

        if ($status !== 0) {
            fwrite(STDERR, "Cannot read lang/en.php at $since.\n");

            return 1;
        }

        $before = parse(implode("\n", $lines) . "\n");
        $old = strings($before['root'], $before['tokens']);

        foreach ($english as $path => $value) {
            if (isset($old[$path]) && $old[$path] !== $value) {
                $changed[$path] = true;
            }
        }
    }

    $out = [];
    $missing = array_flip(missingPaths($en, $file));

    foreach ($english as $path => $value) {
        if (isset($missing[$path])) {
            $out[$path] = ['en' => $value, $locale => ''];
        } elseif (isset($changed[$path])) {
            $out[$path] = ['en' => $value, $locale => $translated[$path]];
        }
    }

    echo json_encode((object) $out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n";

    return 0;
}

function merge(string $locale, string $from): int
{
    if ($locale === 'en') {
        fwrite(STDERR, "en is the source: write it by hand.\n");

        return 1;
    }

    if (! is_file($from)) {
        fwrite(STDERR, "There is no file at '$from'. Give the translations with --from.\n");

        return 1;
    }

    $incoming = json_decode(file_get_contents($from), true);

    if (! is_array($incoming)) {
        fwrite(STDERR, "$from must hold one JSON object.\n");

        return 1;
    }

    $values = [];

    foreach ($incoming as $path => $value) {
        $value = is_array($value) ? ($value[$locale] ?? null) : $value;

        if (! is_string($value)) {
            fwrite(STDERR, "$path: expected a string, or an object with a \"$locale\" string.\n");

            return 1;
        }

        if ($value !== '') {
            $values[$path] = $value;
        }
    }

    $en = load('en');
    $english = strings($en['root'], $en['tokens']);
    $unknown = array_diff_key($values, $english);

    if ($unknown !== []) {
        fwrite(STDERR, sprintf("%s holds %d path(s) en.php does not have. Nothing was written:\n", $from, count($unknown)));

        foreach (array_keys($unknown) as $path) {
            fwrite(STDERR, "  $path\n");
        }

        return 1;
    }

    $target = load($locale);
    $edits = [];
    collectEdits($en, $en['root'], $target, $target['root'], $values, [], $edits);

    // Apply from the end so earlier token positions stay valid.
    krsort($edits);
    $tokens = $target['tokens'];

    foreach ($edits as $position => [$length, $text]) {
        array_splice($tokens, $position, $length, [$text]);
    }

    $source = implode('', $tokens);
    $path = LANG_DIR . "/$locale.php";
    try {
        token_get_all($source, TOKEN_PARSE);
    } catch (ParseError $error) {
        fwrite(STDERR, "The merged file would not parse, so nothing was written: {$error->getMessage()} on line {$error->getLine()}.\n");

        return 1;
    }

    file_put_contents($path, $source);

    $after = parse($source);
    $left = count(missingPaths($en, $after));
    printf("Merged %d translation(s) into lang/%s.php. %d still to translate.\n", count($values), $locale, $left);

    return 0;
}

/**
 * Walks en.php and the locale side by side. A string the locale already has
 * is replaced in place when a translation is given; an entry it lacks is
 * copied from en.php, with its comments, after the sibling before it, once
 * every string in it has a translation.
 */
function collectEdits(array $en, array $enNode, array $target, array $targetNode, array $values, array $prefix, array &$edits): void
{
    $anchor = $targetNode['open'];
    $anchorHasComma = true;
    $pending = '';

    $flush = function () use (&$pending, &$anchor, &$anchorHasComma, &$edits, $target) {
        if ($pending === '') {
            return;
        }

        $insertAt = $anchor + 1;
        $text = ($anchorHasComma ? '' : ',') . $pending;
        $existing = $edits[$insertAt] ?? [0, ''];
        $edits[$insertAt] = [$existing[0], $text . $existing[1]];
        $pending = '';
    };

    foreach ($enNode['entries'] as $key => $enEntry) {
        $keys = [...$prefix, $key];
        $targetEntry = $targetNode['entries'][$key] ?? null;

        if ($targetEntry === null) {
            $copy = copyEntry($en, $enEntry, $keys, $values);

            if ($copy !== null) {
                $pending .= $copy;
            }

            continue;
        }

        $flush();

        if ($enEntry['value']['type'] === 'array' && $targetEntry['value']['type'] === 'array') {
            collectEdits($en, $enEntry['value'], $target, $targetEntry['value'], $values, $keys, $edits);
        } elseif ($enEntry['value']['type'] === 'string' && isset($values[pathOf($keys)])) {
            $token = $targetEntry['value']['token'];

            if ($values[pathOf($keys)] !== phpString($target['tokens'][$token], T_CONSTANT_ENCAPSED_STRING)) {
                $edits[$token] = [1, encode($values[pathOf($keys)])];
            }
        }

        $anchor = $targetEntry['end'];
        $anchorHasComma = $targetEntry['hasComma'];
    }

    $flush();
}

/** The source of an en.php entry with its strings translated, or null while one is missing. */
function copyEntry(array $en, array $entry, array $keys, array $values): ?string
{
    $replacements = [];

    if (! translateTokens($en, $entry, $keys, $values, $replacements)) {
        return null;
    }

    $text = '';

    for ($i = $entry['start']; $i <= $entry['end']; $i++) {
        $text .= $replacements[$i] ?? $en['tokens'][$i];
    }

    return $entry['hasComma'] ? $text : $text . ',';
}

function translateTokens(array $en, array $entry, array $keys, array $values, array &$replacements): bool
{
    $value = $entry['value'];

    if ($value['type'] === 'string') {
        $path = pathOf($keys);

        if (! isset($values[$path])) {
            return false;
        }

        // A value kept as it is in English keeps its own token, quotes included.
        if ($values[$path] !== phpString($en['tokens'][$value['token']], T_CONSTANT_ENCAPSED_STRING)) {
            $replacements[$value['token']] = encode($values[$path]);
        }

        return true;
    }

    if ($value['type'] === 'array') {
        foreach ($value['entries'] as $key => $child) {
            if (! translateTokens($en, $child, [...$keys, $key], $values, $replacements)) {
                return false;
            }
        }
    }

    return true;
}
