import { parseContentLine } from './content-line';
import type { ContentLine } from './types';

/** A card as read from its file, before any value is interpreted. */
export interface RawCard {
    /** 1-based within its file, counting every BEGIN:VCARD, skipped cards included. */
    recordIndex: number;
    /** As the VERSION line states it, or undefined when there is none. */
    version: string | undefined;
    lines: ContentLine[];
    /** Lines with no colon or no valid name, left out. */
    unreadable: number;
    /** Binary properties skipped without reading their value (PHOTO, LOGO, SOUND, KEY). */
    binary: string[];
    /** Properties left out whole because they nest a card (a 2.1 AGENT). */
    nested: string[];
    /** The card never reached END:VCARD: another card began, or the file ended. */
    unterminated: boolean;
}

export interface SplitResult {
    cards: RawCard[];
    /** Whether the file held a BEGIN:VCARD at all. */
    found: boolean;
}

const BEGIN = /^BEGIN\s*:\s*VCARD$/i;
const END = /^END\s*:\s*VCARD$/i;
const VERSION = /^\s*VERSION\s*:\s*(\S+)/i;
const BINARY = new Set(['PHOTO', 'LOGO', 'SOUND', 'KEY']);
const QUOTED_PRINTABLE = /;\s*(?:ENCODING\s*=\s*)?"?QUOTED-PRINTABLE"?\s*(?=;|$)/i;
const BASE64_LINE = /^[A-Za-z0-9+/=]+$/;
const NESTED_CARD = /BEGIN\s*:\s*VCARD\s*$/i;

/** How many characters between two progress reports. */
const PROGRESS_STEP = 256 * 1024;

/**
 * Cuts a file's text into cards, unfolds their lines and parses each line.
 *
 * Cards are found on whole lines first, so one broken card costs nothing
 * beyond itself: a BEGIN:VCARD while a card is still open means the open one
 * was never closed. It is read up to there, marked unterminated so the reader
 * is told, and reading goes on with the new one. Then each card is unfolded by the rules of its own
 * version, which is why the cards are cut before they are unfolded: vCard 2.1
 * keeps the white space that starts a folded line (RFC 822's rule), 3.0 and
 * 4.0 drop it (RFC 2425's), and a 2.1 quoted-printable value also continues
 * past a line ending in `=`.
 *
 * Binary values are skipped line by line, without being joined, so a card
 * carrying a 5 MB photo costs the time it takes to look at its line starts.
 */
export function splitCards(text: string, onProgress?: (characters: number) => void): SplitResult {
    const lines = text.split(/\r\n|\r|\n/);
    const cards: RawCard[] = [];
    let found = false;
    let open: { recordIndex: number; start: number } | null = null;
    let nesting = 0;
    let records = 0;
    let characters = 0;
    let reported = 0;

    for (let i = 0; i < lines.length; i++) {
        const line = (lines[i] ?? '').trim();
        characters += (lines[i] ?? '').length + 1;

        if (onProgress !== undefined && characters - reported >= PROGRESS_STEP) {
            reported = characters;
            onProgress(characters);
        }

        if (open !== null && nesting > 0) {
            if (BEGIN.test(line)) {
                nesting++;
            } else if (END.test(line)) {
                nesting--;
            }

            continue;
        }

        if (BEGIN.test(line)) {
            found = true;

            if (open !== null) {
                cards.push(readCard(lines, open.start, i, open.recordIndex, true));
            }

            open = { recordIndex: ++records, start: i + 1 };
            continue;
        }

        if (open === null) {
            continue;
        }

        if (END.test(line)) {
            cards.push(readCard(lines, open.start, i, open.recordIndex, false));
            open = null;
            continue;
        }

        // A vCard 2.1 AGENT carries a whole card on the lines that follow it.
        if (/^([A-Za-z0-9-]+\.)?AGENT[;:]/i.test(line) && NESTED_CARD.test(line)) {
            nesting = 1;
        }
    }

    if (open !== null) {
        cards.push(readCard(lines, open.start, lines.length, open.recordIndex, true));
    }

    onProgress?.(text.length);

    return { cards, found };
}

function readCard(lines: string[], start: number, end: number, recordIndex: number, unterminated: boolean): RawCard {
    let version: string | undefined;

    for (let i = start; i < end; i++) {
        const match = VERSION.exec(lines[i] ?? '');

        if (match !== null) {
            version = match[1];
            break;
        }
    }

    const legacy = version === '2.1';
    const card: RawCard = { recordIndex, version, lines: [], unreadable: 0, binary: [], nested: [], unterminated };
    let current: { text: string; line: number } | null = null;
    let skippingBinary = false;
    let nesting = 0;

    const flush = () => {
        if (current === null) {
            return;
        }

        const parsed = parseContentLine(current.text, current.line, version ?? '3.0');

        if (parsed === null) {
            card.unreadable++;
        } else {
            card.lines.push(parsed);
        }

        current = null;
    };

    for (let i = start; i < end; i++) {
        const raw = lines[i] ?? '';

        if (nesting > 0) {
            if (BEGIN.test(raw.trim())) {
                nesting++;
            } else if (END.test(raw.trim())) {
                nesting--;
            }

            continue;
        }

        if (raw.trim() === '') {
            // A blank line ends a 2.1 base64 value.
            skippingBinary = false;
            continue;
        }

        if (raw[0] === ' ' || raw[0] === '\t') {
            if (skippingBinary) {
                continue;
            }

            if (current === null) {
                card.unreadable++;
            } else {
                current.text += legacy ? raw : raw.slice(1);
            }

            continue;
        }

        // vCard 2.1 writers do not always indent the lines of a base64 value.
        if (skippingBinary && legacy && BASE64_LINE.test(raw.trim())) {
            continue;
        }

        flush();
        skippingBinary = false;

        const name = propertyName(raw);

        if (name !== null && BINARY.has(name)) {
            card.binary.push(name);
            skippingBinary = true;
            continue;
        }

        if (name === 'AGENT' && NESTED_CARD.test(raw)) {
            card.nested.push(name);
            nesting = 1;
            continue;
        }

        current = { text: raw, line: i + 1 };

        if (QUOTED_PRINTABLE.test(header(raw))) {
            while (current.text.endsWith('=') && i + 1 < end) {
                i++;
                current.text = current.text.slice(0, -1) + (lines[i] ?? '');
            }
        }
    }

    flush();

    return card;
}

/** The property name of a line that starts a property, upper case, without its group. */
function propertyName(raw: string): string | null {
    const match = /^(?:[A-Za-z0-9-]+\.)?([A-Za-z0-9-]+)\s*[;:]/.exec(raw);

    return match?.[1]?.toUpperCase() ?? null;
}

/** Everything before the first colon outside quotes. */
function header(raw: string): string {
    let quoted = false;

    for (let i = 0; i < raw.length; i++) {
        if (raw[i] === '"') {
            quoted = !quoted;
        } else if (raw[i] === ':' && !quoted) {
            return raw.slice(0, i);
        }
    }

    return raw;
}
