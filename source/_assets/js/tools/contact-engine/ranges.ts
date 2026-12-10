/**
 * Turns positions in a decoded text back into positions in the bytes it was
 * decoded from (specs/010-vcard-viewer/research.md R2), so the viewer can hand
 * back a card's original bytes rather than a copy rebuilt from its text.
 *
 * That is only exact for encodings where each character's width in bytes can
 * be read off the character: UTF-8, UTF-16 and the single-byte encodings. For
 * the others (Shift_JIS, GBK, Big5 and the like) the answer is null, and the
 * viewer says it cannot extract the card rather than guessing.
 */

/** The WHATWG names of the single-byte encodings: one byte for one character, always. */
const SINGLE_BYTE = /^(?:windows-12\d\d|windows-874|iso-8859-\d+|koi8-[ru]|ibm866|macintosh|x-mac-cyrillic)$/;

/** How many bytes a byte order mark takes in the file, which the decoder removed from the text. */
export function bomLength(bytes: Uint8Array, encoding: string): number {
    if (encoding === 'utf-8' && bytes[0] === 0xef && bytes[1] === 0xbb && bytes[2] === 0xbf) {
        return 3;
    }

    if (encoding === 'utf-16le' && bytes[0] === 0xff && bytes[1] === 0xfe) {
        return 2;
    }

    if (encoding === 'utf-16be' && bytes[0] === 0xfe && bytes[1] === 0xff) {
        return 2;
    }

    return 0;
}

/** Whether `byteOffsets` can answer for text decoded with this encoding. */
export function exactBytes(encoding: string): boolean {
    return encoding === 'utf-8' || encoding === 'utf-16le' || encoding === 'utf-16be' || SINGLE_BYTE.test(encoding);
}

/**
 * The byte offset of each character offset in `positions`, which must be in
 * ascending order, or null when the encoding cannot be counted exactly. One
 * pass over the text, however many positions are asked for.
 */
export function byteOffsets(text: string, encoding: string, bom: number, positions: readonly number[]): number[] | null {
    if (!exactBytes(encoding)) {
        return null;
    }

    if (encoding !== 'utf-8') {
        const width = encoding === 'utf-16le' || encoding === 'utf-16be' ? 2 : 1;

        return positions.map((position) => bom + position * width);
    }

    const result: number[] = [];
    let bytes = bom;
    let at = 0;

    for (const position of positions) {
        while (at < position && at < text.length) {
            const code = text.charCodeAt(at);

            if (code < 0x80) {
                bytes += 1;
            } else if (code < 0x800) {
                bytes += 2;
            } else if (code >= 0xd800 && code <= 0xdbff && at + 1 < text.length) {
                // A surrogate pair is one character of four bytes.
                bytes += 4;
                at++;
            } else {
                bytes += 3;
            }

            at++;
        }

        result.push(bytes);
    }

    return result;
}
