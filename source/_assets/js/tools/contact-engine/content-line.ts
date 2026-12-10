import type { ContentLine } from './types';

/** Values a vCard 2.1 writer may give with no `ENCODING=` in front. */
const BARE_ENCODINGS = new Set(['QUOTED-PRINTABLE', 'BASE64', 'B', '8BIT', '7BIT']);

const NAME = /^[A-Za-z0-9-]+$/;

/**
 * Parses one unfolded line, `[group "."] name *(";" param) ":" value`, after
 * RFC 6350 §3.3, or returns null when the line has no colon or no valid name.
 *
 * Read character by character rather than with a regular expression, because
 * a quoted parameter value may hold `;`, `:` and `,` (`LABEL="1 Main St;
 * Town"`), and nothing but a scan that knows it is inside quotes gets that
 * right. The value is returned as written: unescaping depends on the
 * property and the version, and is done by values.ts.
 */
export function parseContentLine(text: string, line: number, version: string): ContentLine | null {
    let quoted = false;
    let colon = -1;

    for (let i = 0; i < text.length; i++) {
        const char = text[i];

        if (char === '"') {
            quoted = !quoted;
        } else if (char === ':' && !quoted) {
            colon = i;
            break;
        }
    }

    if (colon === -1) {
        return null;
    }

    const [head = '', ...rawParams] = splitOutsideQuotes(text.slice(0, colon), ';');
    const dot = head.indexOf('.');
    const group = dot === -1 ? undefined : head.slice(0, dot).trim();
    const name = (dot === -1 ? head : head.slice(dot + 1)).trim();

    if (!NAME.test(name) || (group !== undefined && !NAME.test(group))) {
        return null;
    }

    const params = new Map<string, string[]>();

    for (const raw of rawParams) {
        const param = raw.trim();

        if (param === '') {
            continue;
        }

        const equals = indexOutsideQuotes(param, '=');

        if (equals === -1) {
            // vCard 2.1 writes `TEL;CELL;HOME:` and `NOTE;QUOTED-PRINTABLE:`.
            const bare = param.toUpperCase();
            add(params, BARE_ENCODINGS.has(bare) ? 'ENCODING' : 'TYPE', [unquote(param, version)]);
            continue;
        }

        const key = param.slice(0, equals).trim().toUpperCase();
        let values = splitOutsideQuotes(param.slice(equals + 1), ',').map((value) => unquote(value.trim(), version));

        // `TYPE="home,pref"` is one quoted value in the grammar and a list in
        // every exporter's intention.
        if (key === 'TYPE') {
            values = values.flatMap((value) => value.split(',')).map((value) => value.trim());
        }

        add(params, key, values.filter((value) => value !== ''));
    }

    const result: ContentLine = { name: name.toUpperCase(), params, value: text.slice(colon + 1), line };

    if (group !== undefined && group !== '') {
        result.group = group;
    }

    return result;
}

/** The first value of a parameter, upper case, or undefined. */
export function param(line: ContentLine, key: string): string | undefined {
    return line.params.get(key)?.[0]?.toUpperCase();
}

export function splitOutsideQuotes(text: string, separator: string): string[] {
    const parts: string[] = [];
    let quoted = false;
    let start = 0;

    for (let i = 0; i < text.length; i++) {
        const char = text[i];

        if (char === '"') {
            quoted = !quoted;
        } else if (char === separator && !quoted) {
            parts.push(text.slice(start, i));
            start = i + 1;
        }
    }

    parts.push(text.slice(start));

    return parts;
}

function indexOutsideQuotes(text: string, target: string): number {
    let quoted = false;

    for (let i = 0; i < text.length; i++) {
        const char = text[i];

        if (char === '"') {
            quoted = !quoted;
        } else if (char === target && !quoted) {
            return i;
        }
    }

    return -1;
}

/**
 * Removes the quotes around a parameter value and, in vCard 4.0, decodes the
 * RFC 6868 caret escapes (`^n`, `^'`, `^^`), which no earlier version has.
 */
function unquote(value: string, version: string): string {
    let result = value.length >= 2 && value.startsWith('"') && value.endsWith('"') ? value.slice(1, -1) : value;

    if (version === '4.0') {
        result = result.replace(/\^(n|N|'|\^)/g, (_, code: string) => (code === "'" ? '"' : code === '^' ? '^' : '\n'));
    }

    return result;
}

function add(params: Map<string, string[]>, key: string, values: string[]): void {
    const existing = params.get(key);

    if (existing === undefined) {
        params.set(key, values);
    } else {
        existing.push(...values);
    }
}
