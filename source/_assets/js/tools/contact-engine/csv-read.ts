import type { CsvDelimiter, CsvRecord } from './types';

export interface CsvRead {
    /** The records holding something, in file order. */
    records: CsvRecord[];
    /** Records whose cells are all empty or white space: counted, never reported. */
    blank: number;
    /** Where a quote was opened and never closed. Nothing after it can be trusted. */
    unterminated: { recordIndex: number; line: number } | null;
    /** Records with text after a closing quote (`"a"b`), kept as written. */
    malformed: number[];
    /** Whether reading stopped at `maxRecords` with more of the file left. */
    truncated: boolean;
}

const QUOTE = 34;
const LF = 10;
const CR = 13;

/**
 * Reads CSV text into records (specs/009-csv-to-vcard/research.md R1, R4):
 * RFC 4180, with the delimiter given (comma, semicolon or tab).
 *
 * - A double quote opens a quoted cell only at the start of a cell; inside
 *   one, `""` is a quote, and delimiters and line breaks are text.
 * - A record ends at CRLF, LF or a lone CR outside quotes. Line breaks inside
 *   a cell become LF, whatever the file used.
 * - Text after a closing quote is kept as written and the record is listed
 *   in `malformed`, rather than the cell being cut or the row shifted.
 * - A quote never closed stops the reading: every record boundary after it
 *   is a guess, so the records before it are all that is returned.
 *
 * Nothing is split on a delimiter by a string search, and cells are kept as
 * written (no trimming): what a value means is decided later, per column.
 */
export function readCsv(text: string, delimiter: CsvDelimiter, maxRecords = Number.POSITIVE_INFINITY): CsvRead {
    const separator = delimiter.charCodeAt(0);
    const length = text.length;
    const records: CsvRecord[] = [];
    const malformed: number[] = [];
    let blank = 0;
    let i = text.charCodeAt(0) === 0xfeff ? 1 : 0;
    let line = 1;
    let recordIndex = 0;

    while (i < length) {
        if (records.length >= maxRecords) {
            return { records, blank, unterminated: null, malformed, truncated: true };
        }

        recordIndex++;
        const startLine = line;
        const cells: string[] = [];
        let stray = false;

        for (;;) {
            let cell: string;

            if (text.charCodeAt(i) === QUOTE) {
                let from = i + 1;
                cell = '';

                for (;;) {
                    const close = text.indexOf('"', from);

                    if (close === -1) {
                        return { records, blank, unterminated: { recordIndex, line: startLine }, malformed, truncated: false };
                    }

                    const chunk = text.slice(from, close);
                    line += breaks(chunk);
                    cell += chunk;

                    if (text.charCodeAt(close + 1) === QUOTE) {
                        cell += '"';
                        from = close + 2;
                        continue;
                    }

                    i = close + 1;
                    break;
                }

                const end = cellEnd(text, i, separator);

                if (end > i) {
                    cell += text.slice(i, end);
                    i = end;
                    stray = true;
                }

                cell = cell.replace(/\r\n?/g, '\n');
            } else {
                const end = cellEnd(text, i, separator);
                cell = text.slice(i, end);
                i = end;
            }

            cells.push(cell);

            if (i >= length) {
                break;
            }

            const code = text.charCodeAt(i);

            if (code === separator) {
                i++;

                // A delimiter at the very end of the file still opens a cell.
                if (i >= length) {
                    cells.push('');
                    break;
                }

                continue;
            }

            i += code === CR && text.charCodeAt(i + 1) === LF ? 2 : 1;
            line++;
            break;
        }

        if (cells.every((cell) => cell.trim() === '')) {
            blank++;
        } else {
            records.push({ recordIndex, line: startLine, cells });

            if (stray) {
                malformed.push(recordIndex);
            }
        }
    }

    return { records, blank, unterminated: null, malformed, truncated: false };
}

/** The position of the next delimiter or line break from `from`, or the end. */
function cellEnd(text: string, from: number, separator: number): number {
    let end = from;

    while (end < text.length) {
        const code = text.charCodeAt(end);

        if (code === separator || code === LF || code === CR) {
            break;
        }

        end++;
    }

    return end;
}

/** Line breaks in a piece of text, CRLF counting once. */
function breaks(text: string): number {
    let count = 0;

    for (let i = 0; i < text.length; i++) {
        const code = text.charCodeAt(i);

        if (code === LF || (code === CR && text.charCodeAt(i + 1) !== LF)) {
            count++;
        }
    }

    return count;
}
