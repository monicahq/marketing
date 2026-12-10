import type { CsvEncoding, DiagnosticCode } from './types';

export interface DecodedFile {
    text: string;
    /** The WHATWG name of the encoding the file was read with. */
    encoding: string;
    warnings: DiagnosticCode[];
}

/**
 * Turns a file's bytes into text, without ever replacing a character
 * silently (research.md R2):
 *
 * 1. to 3. As `decodeText` below.
 * 4. When that fails, a `CHARSET=` parameter somewhere in the file names the
 *    encoding, as vCard 2.1 exporters (old Outlook, Nokia) write it.
 * 5. Failing all of that, windows-1252, and the reader is told it was assumed.
 */
export function decodeFile(bytes: Uint8Array): DecodedFile {
    const text = decodeText(bytes);

    if (text !== null) {
        return { ...text, warnings: [] };
    }

    const declared = declaredCharset(bytes);

    if (declared !== null) {
        const decoder = decoderFor(declared);

        if (decoder !== null) {
            return { text: decoder.decode(bytes), encoding: decoder.encoding, warnings: [] };
        }

        return { text: decode(bytes, 'windows-1252'), encoding: 'windows-1252', warnings: ['charset-unsupported'] };
    }

    return { text: decode(bytes, 'windows-1252'), encoding: 'windows-1252', warnings: ['encoding-assumed'] };
}

/**
 * What both converters can tell from the bytes alone, or null when the file
 * is not UTF-8 and nothing else says what it is:
 *
 * 1. A byte order mark decides: UTF-8, UTF-16 LE or UTF-16 BE.
 * 2. UTF-16 without a mark is recognised by its zero bytes, since a vCard
 *    starts with ASCII ("BEGIN") and a CSV nearly always does (its header).
 * 3. Otherwise the file is read as strict UTF-8, which is what nearly every
 *    exporter writes today.
 */
export function decodeText(bytes: Uint8Array): { text: string; encoding: CsvEncoding } | null {
    if (bytes[0] === 0xef && bytes[1] === 0xbb && bytes[2] === 0xbf) {
        return { text: decode(bytes, 'utf-8'), encoding: 'utf-8' };
    }

    if (bytes[0] === 0xff && bytes[1] === 0xfe) {
        return { text: decode(bytes, 'utf-16le'), encoding: 'utf-16le' };
    }

    if (bytes[0] === 0xfe && bytes[1] === 0xff) {
        return { text: decode(bytes, 'utf-16be'), encoding: 'utf-16be' };
    }

    if (bytes.length >= 2 && bytes[0] !== 0 && bytes[1] === 0) {
        return { text: decode(bytes, 'utf-16le'), encoding: 'utf-16le' };
    }

    if (bytes.length >= 2 && bytes[0] === 0 && bytes[1] !== 0) {
        return { text: decode(bytes, 'utf-16be'), encoding: 'utf-16be' };
    }

    try {
        return { text: new TextDecoder('utf-8', { fatal: true }).decode(bytes), encoding: 'utf-8' };
    } catch {
        return null;
    }
}

/**
 * A CSV's text (specs/009-csv-to-vcard/research.md R2). Without an override,
 * as `decodeText`, then windows-1252 with `encoding-assumed`: a CSV carries
 * no `CHARSET`, so nothing else can be learned from it. With one, the
 * reader's choice, which a byte order mark of that encoding does not reach
 * into the text.
 */
export function decodeCsv(bytes: Uint8Array, override?: CsvEncoding): { text: string; encoding: CsvEncoding; warnings: DiagnosticCode[] } {
    if (override !== undefined) {
        return { text: decode(bytes, override), encoding: override, warnings: [] };
    }

    const text = decodeText(bytes);

    if (text !== null) {
        return { ...text, warnings: [] };
    }

    return { text: decode(bytes, 'windows-1252'), encoding: 'windows-1252', warnings: ['encoding-assumed'] };
}

/**
 * A decoder for an encoding label as a vCard writes it (`ISO-8859-1`,
 * `windows-1252`, `UTF-8`), or null when the platform knows no such label.
 * Non-fatal: a byte the encoding cannot map becomes U+FFFD, which the caller
 * only accepts once the label itself was trusted.
 */
export function decoderFor(label: string): TextDecoder | null {
    try {
        return new TextDecoder(label.trim());
    } catch {
        return null;
    }
}

function decode(bytes: Uint8Array, encoding: string): string {
    return new TextDecoder(encoding).decode(bytes);
}

/**
 * The first `CHARSET=` parameter in the file that names something other than
 * UTF-8 (the file is not UTF-8, so a property claiming it is says nothing
 * about the others), read through windows-1252 so that any byte decodes: the
 * parameter itself is always ASCII.
 */
function declaredCharset(bytes: Uint8Array): string | null {
    const ascii = new TextDecoder('windows-1252').decode(bytes);

    for (const match of ascii.matchAll(/;\s*CHARSET\s*=\s*"?([A-Za-z0-9._-]+)/gi)) {
        const label = match[1] ?? '';

        if (!/^utf-?8$/i.test(label)) {
            return label;
        }
    }

    return null;
}
