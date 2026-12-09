import { decoderFor } from './decode';
import { param } from './content-line';
import type { ContactDate, ContentLine } from './types';

export interface DecodedValue {
    text: string;
    /** The value named a CHARSET the platform cannot decode. */
    charsetUnsupported: boolean;
}

/**
 * Undoes a value's transfer encoding: vCard 2.1 quoted-printable or base64,
 * then its `CHARSET`. A value with neither is returned as it is, since the
 * file was already decoded as a whole. Escapes are left for the caller,
 * because which characters they protect depends on the property.
 */
export function decodeValue(line: ContentLine, fileEncoding: string): DecodedValue {
    const encoding = param(line, 'ENCODING');

    if (encoding !== 'QUOTED-PRINTABLE' && encoding !== 'BASE64' && encoding !== 'B') {
        return { text: line.value, charsetUnsupported: false };
    }

    const bytes = encoding === 'QUOTED-PRINTABLE' ? quotedPrintableBytes(line.value) : base64Bytes(line.value);
    const charset = line.params.get('CHARSET')?.[0];
    const decoder = decoderFor(charset ?? fileEncoding);

    if (decoder === null) {
        return { text: new TextDecoder(fileEncoding).decode(bytes), charsetUnsupported: true };
    }

    return { text: decoder.decode(bytes), charsetUnsupported: false };
}

/**
 * Quoted-printable to bytes (RFC 2045 §6.7). Soft line breaks were joined by
 * the splitter. An `=` not followed by two hexadecimal digits is kept as
 * written rather than dropped, and a character beyond ASCII (which a
 * conforming writer never leaves in) keeps its UTF-8 bytes.
 */
export function quotedPrintableBytes(value: string): Uint8Array {
    const bytes: number[] = [];
    const encoder = new TextEncoder();

    for (let i = 0; i < value.length; i++) {
        const char = value[i] ?? '';

        if (char === '=' && /^[0-9A-Fa-f]{2}$/.test(value.slice(i + 1, i + 3))) {
            bytes.push(parseInt(value.slice(i + 1, i + 3), 16));
            i += 2;
        } else if (char.charCodeAt(0) < 0x80) {
            bytes.push(char.charCodeAt(0));
        } else {
            const code = value.codePointAt(i) ?? 0;
            const whole = String.fromCodePoint(code);
            bytes.push(...encoder.encode(whole));
            i += whole.length - 1;
        }
    }

    return Uint8Array.from(bytes);
}

function base64Bytes(value: string): Uint8Array {
    try {
        const binary = atob(value.replace(/\s+/g, ''));

        return Uint8Array.from(binary, (char) => char.charCodeAt(0));
    } catch {
        return new TextEncoder().encode(value);
    }
}

/**
 * Removes the text escapes of RFC 6350 §3.4 (and RFC 2426 §5): `\\`, `\,`,
 * `\;`, `\n` and `\N`, plus `\:`, which Apple writes in URLs. Any other
 * backslash is kept with what follows it, since it was not an escape.
 */
export function unescapeText(value: string): string {
    return value.replace(/\\([\\,;:nN])/g, (_, char: string) => (char === 'n' || char === 'N' ? '\n' : char));
}

/**
 * Splits a value on a separator that is not escaped, then unescapes each
 * part. `N:Martin;Alice\, Jr.;;;` gives `['Martin', 'Alice, Jr.', '', '', '']`.
 */
export function splitEscaped(value: string, separator: ';' | ','): string[] {
    const parts: string[] = [];
    let start = 0;

    for (let i = 0; i < value.length; i++) {
        if (value[i] === '\\') {
            i++;
        } else if (value[i] === separator) {
            parts.push(value.slice(start, i));
            start = i + 1;
        }
    }

    parts.push(value.slice(start));

    return parts.map(unescapeText);
}

/**
 * The components of a structured value (`N`, `ADR`, `ORG`), each a list of
 * values. vCard 3.0 and 4.0 separate a component's values with commas; in
 * 2.1 a comma is only a comma.
 */
export function structured(value: string, version: string): string[][] {
    const components: string[] = [];
    let start = 0;

    for (let i = 0; i < value.length; i++) {
        if (value[i] === '\\') {
            i++;
        } else if (value[i] === ';') {
            components.push(value.slice(start, i));
            start = i + 1;
        }
    }

    components.push(value.slice(start));

    return components.map((component) =>
        version === '2.1'
            ? [unescapeText(component)]
            : splitEscaped(component, ',')
                  .map((part) => part.trim())
                  .filter((part) => part !== ''),
    );
}

/** A `tel:` URI (vCard 4.0) as the number it holds, its extension kept. */
export function phoneNumber(value: string): string {
    return value.replace(/^tel:/i, '').trim();
}

/**
 * A birthday or an anniversary, keeping only what the card states.
 *
 * Accepts the forms of RFC 6350 §4.3.1 and ISO 8601 that exporters write
 * (`1989-03-14`, `19890314`, `1989-03`, `1989`, `--03-14`, `--0314`,
 * `--03`, `---14`), with any time after them ignored. Apple writes a birthday
 * with no year as `1604-03-14` with `X-APPLE-OMIT-YEAR=1604`, and some phones
 * write the year as `0000`: both mean the year is unknown, so neither becomes
 * a year. Anything else, or a day that does not exist, is returned with only
 * its raw text, and null tells the caller to warn.
 */
export function parseDate(raw: string, line: ContentLine): ContactDate | null {
    const text = raw.trim();
    const result: ContactDate = { raw: text };

    if (param(line, 'VALUE') === 'TEXT') {
        return result;
    }

    const date = text.split('T')[0] ?? '';
    let year: number | undefined;
    let month: number | undefined;
    let day: number | undefined;
    let match: RegExpExecArray | null;

    if ((match = /^(\d{4})-?(\d{2})-?(\d{2})$/.exec(date)) !== null) {
        [year, month, day] = [Number(match[1]), Number(match[2]), Number(match[3])];
    } else if ((match = /^(\d{4})-(\d{2})$/.exec(date)) !== null) {
        [year, month] = [Number(match[1]), Number(match[2])];
    } else if ((match = /^(\d{4})$/.exec(date)) !== null) {
        year = Number(match[1]);
    } else if ((match = /^--(\d{2})-?(\d{2})$/.exec(date)) !== null) {
        [month, day] = [Number(match[1]), Number(match[2])];
    } else if ((match = /^--(\d{2})$/.exec(date)) !== null) {
        month = Number(match[1]);
    } else if ((match = /^---(\d{2})$/.exec(date)) !== null) {
        day = Number(match[1]);
    } else {
        return null;
    }

    const omitted = line.params.get('X-APPLE-OMIT-YEAR')?.[0];

    if (year === 0 || (year !== undefined && omitted !== undefined && Number(omitted) === year)) {
        year = undefined;
    }

    if (month !== undefined && (month < 1 || month > 12)) {
        return null;
    }

    if (day !== undefined && (day < 1 || day > daysIn(month, year))) {
        return null;
    }

    if (year !== undefined) result.year = year;
    if (month !== undefined) result.month = month;
    if (day !== undefined) result.day = day;

    return result;
}

/** The days in a month; February has 29 when the year is unknown. */
function daysIn(month: number | undefined, year: number | undefined): number {
    if (month === undefined) {
        return 31;
    }

    if (month === 2) {
        return year === undefined || (year % 4 === 0 && (year % 100 !== 0 || year % 400 === 0)) ? 29 : 28;
    }

    return [4, 6, 9, 11].includes(month) ? 30 : 31;
}
