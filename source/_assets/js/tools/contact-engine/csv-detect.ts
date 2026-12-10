import { readCsv } from './csv-read';
import type { CsvDelimiter } from './types';

/** How much of a file the delimiter is guessed from. */
const SAMPLE_CHARACTERS = 64 * 1024;
const SAMPLE_RECORDS = 50;

const DELIMITERS: readonly CsvDelimiter[] = [',', ';', '\t'];

/**
 * What a file is when it is not text at all, from its first bytes:
 * `spreadsheet` for the formats a reader is likely to have meant (Excel's
 * XLSX and XLS, Numbers, OpenDocument: all ZIP archives except XLS, which is
 * an OLE compound file), `binary` for anything else that is clearly not
 * text. Null when the bytes could be text.
 */
export function binaryKind(bytes: Uint8Array): 'spreadsheet' | 'binary' | null {
    const starts = (...signature: number[]) => signature.every((byte, i) => bytes[i] === byte);

    if (starts(0x50, 0x4b, 0x03, 0x04) || starts(0xd0, 0xcf, 0x11, 0xe0, 0xa1, 0xb1, 0x1a, 0xe1)) {
        return 'spreadsheet';
    }

    if (starts(0x25, 0x50, 0x44, 0x46) || starts(0x89, 0x50, 0x4e, 0x47) || starts(0xff, 0xd8, 0xff) || starts(0x47, 0x49, 0x46)) {
        return 'binary';
    }

    return null;
}

/**
 * Whether decoded text reads as text: no NUL, and control characters (other
 * than tab and line breaks) under one in a hundred. A binary file decoded as
 * windows-1252 always fails this; a CSV never does.
 */
export function looksLikeText(text: string): boolean {
    const sample = text.slice(0, SAMPLE_CHARACTERS);
    let controls = 0;

    for (let i = 0; i < sample.length; i++) {
        const code = sample.charCodeAt(i);

        if (code === 0) {
            return false;
        }

        if (code < 32 && code !== 9 && code !== 10 && code !== 13) {
            controls++;
        }
    }

    return controls * 100 < Math.max(sample.length, 1);
}

/**
 * The delimiter of a CSV (research.md R3). Each candidate reads the start of
 * the file, quotes respected, and is scored by how many records share its
 * most common width; a width of one splits nothing and scores nothing. The
 * best score wins, and a tie goes to the file's extension, then to the
 * comma. `certain` is false when two delimiters tie without the extension
 * deciding, or when the winner leaves more than a fifth of the records at
 * another width: the page then opens the CSV settings.
 *
 * A file with one column splits on nothing, which is certain too.
 */
export function detectDelimiter(text: string, hint: CsvDelimiter | null): { delimiter: CsvDelimiter; certain: boolean } {
    const sample = text.slice(0, SAMPLE_CHARACTERS);
    const cut = text.length > SAMPLE_CHARACTERS;
    const scored = DELIMITERS.map((delimiter) => {
        const { records } = readCsv(sample, delimiter, SAMPLE_RECORDS + 1);
        // The last record of a cut sample may itself be cut.
        const widths = (cut && records.length > 1 ? records.slice(0, -1) : records).slice(0, SAMPLE_RECORDS).map((record) => record.cells.length);
        const counts = new Map<number, number>();

        for (const width of widths) {
            counts.set(width, (counts.get(width) ?? 0) + 1);
        }

        let score = 0;
        let width = 1;

        for (const [candidate, count] of counts) {
            if (candidate > 1 && count > score) {
                score = count;
                width = candidate;
            }
        }

        return { delimiter, score, width, records: widths.length };
    });

    const best = Math.max(...scored.map((candidate) => candidate.score));

    if (best === 0) {
        return { delimiter: hint ?? ',', certain: true };
    }

    const leaders = scored.filter((candidate) => candidate.score === best);
    const winner = leaders.find((candidate) => candidate.delimiter === hint) ?? leaders[0];

    if (winner === undefined) {
        return { delimiter: hint ?? ',', certain: false };
    }

    const decided = leaders.length === 1 || winner.delimiter === hint;
    const consistent = winner.score * 5 >= winner.records * 4;

    return { delimiter: winner.delimiter, certain: decided && consistent };
}

/** The delimiter a file's name suggests: tab for `.tsv` and `.tab`, none otherwise. */
export function delimiterHint(name: string): CsvDelimiter | null {
    return /\.(tsv|tab)$/i.test(name) ? '\t' : null;
}
