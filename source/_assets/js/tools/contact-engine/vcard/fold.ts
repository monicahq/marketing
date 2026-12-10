const encoder = new TextEncoder();

/** The longest line, in bytes of UTF-8 and without its CRLF (RFC 6350 §3.2, RFC 2425 §5.8.1). */
const MAX_LINE = 75;

/** The longest quoted-printable line, its soft break `=` included (RFC 2045 §6.7). */
const MAX_QP_LINE = 76;

/**
 * A content line folded for vCard 3.0 and 4.0: cut before it passes 75
 * bytes, each continuation starting with one space, and never inside a
 * character (a code point is taken whole, so a surrogate pair or a four-byte
 * emoji is never split). Lines end in CRLF.
 */
export function fold(line: string): string {
    if (encoder.encode(line).length <= MAX_LINE) {
        return `${line}\r\n`;
    }

    const lines: string[] = [];
    let current = '';
    let bytes = 0;
    // The first line may take 75 bytes; a continuation takes 74 after its space.
    let room = MAX_LINE;

    for (const character of line) {
        const size = encoder.encode(character).length;

        if (bytes + size > room) {
            lines.push(current);
            current = '';
            bytes = 0;
            room = MAX_LINE - 1;
        }

        current += character;
        bytes += size;
    }

    lines.push(current);

    return `${lines.join('\r\n ')}\r\n`;
}

/**
 * A value as vCard 2.1 writes non-ASCII text and line breaks: the UTF-8
 * bytes in quoted-printable. Every byte outside printable ASCII, `=` and
 * the space become `=XX` (an encoded space can never be lost at the end of
 * a line); a line break in the value is `=0D=0A`. `prefix` is what
 * comes before the value on the first line (`NOTE;CHARSET=UTF-8;ENCODING=
 * QUOTED-PRINTABLE:`), so the soft breaks are placed for the whole line:
 * each line, its `=` included, stays within 76 bytes, and an `=XX` is never
 * cut. Continuation lines start in column one, as 2.1 readers expect.
 */
export function quotedPrintableLine(prefix: string, value: string): string {
    const tokens: string[] = [];

    for (const byte of encoder.encode(value.replace(/\r\n?/g, '\n').replace(/\n/g, '\r\n'))) {
        const printable = byte >= 33 && byte <= 126 && byte !== 61;
        tokens.push(printable ? String.fromCharCode(byte) : `=${byte.toString(16).toUpperCase().padStart(2, '0')}`);
    }

    const last = tokens.length - 1;

    const lines: string[] = [];
    let current = prefix;

    for (const [i, token] of tokens.entries()) {
        const closing = i === last ? 0 : 1;

        if (current.length + token.length + closing > MAX_QP_LINE && current.length > 0) {
            lines.push(`${current}=`);
            current = '';
        }

        current += token;
    }

    lines.push(current);

    return `${lines.join('\r\n')}\r\n`;
}
