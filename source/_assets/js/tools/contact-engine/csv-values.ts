import type { ContactDate, DateFormat } from './types';
import { KNOWN_TYPES, TYPE_SYNONYMS } from './vcard/profiles';

/**
 * Reading the values of a CSV (specs/009-csv-to-vcard/research.md R7, R8).
 * Nothing here guesses: a value that could mean two things is reported, not
 * read one way.
 */

export interface TypeCell {
    types: string[];
    label?: string;
    preference?: number;
}

/**
 * A type cell, as the vCard to CSV converter writes it (`cell`, `work,
 * voice`, `iPhone, pref`) or as Google Contacts does (`* Mobile`, where the
 * star marks the primary value). Words that are all vCard types, or names
 * for one (`mobile`, `business`), become types; anything else is a label,
 * kept as written. `pref` and the star become the preference.
 */
export function parseTypeCell(cell: string): TypeCell {
    let text = cell.trim();
    let preference: number | undefined;

    if (text.startsWith('*')) {
        preference = 1;
        text = text.slice(1).trim();
    }

    const words = text.split(/\s*[,;]\s*/).filter((word) => word !== '');
    const rest = words.filter((word) => word.toLowerCase() !== 'pref');

    if (rest.length < words.length) {
        preference = 1;
    }

    const types = rest.map((word) => {
        const lower = word.toLowerCase();

        return TYPE_SYNONYMS[lower] ?? lower;
    });

    const result: TypeCell = { types: [] };

    if (preference !== undefined) {
        result.preference = preference;
    }

    if (types.every((type) => KNOWN_TYPES.has(type))) {
        result.types = [...new Set(types)];
    } else {
        result.label = rest.join(', ');
    }

    return result;
}

export type DateRead = { date: ContactDate } | { problem: 'date-ambiguous' | 'date-unreadable' } | null;

/**
 * A date cell. ISO forms are read whatever the format chosen (`1990-03-14`,
 * `19900314`, `--03-14`, `1990-03`, `1990`, `--03`, `---14`, and a
 * date-time cut to its date). Numbers separated by `/`, `.` or `-` are read only once the reader
 * has said whether the day or the month comes first; until then they are
 * ambiguous, even 25/12/1990, because a column is read one way or not at
 * all. Two-digit years, spreadsheet serial numbers and words are not read.
 * Outlook's `0/0/00`, its way of writing no date, is no date. Null for an
 * empty cell.
 */
export function parseCsvDate(cell: string, format: DateFormat): DateRead {
    const raw = cell.trim();

    if (raw === '' || /^0{1,2}\/0{1,2}\/0{2,4}$/.test(raw)) {
        return null;
    }

    const iso = isoParts(raw);

    if (iso !== undefined) {
        return iso === null ? { problem: 'date-unreadable' } : checked(raw, iso);
    }

    const match = /^(\d{1,2})[/.-](\d{1,2})(?:[/.-](\d{2}|\d{4}))?$/.exec(raw);

    if (match === null) {
        return { problem: 'date-unreadable' };
    }

    if (format === 'iso') {
        return { problem: 'date-ambiguous' };
    }

    const first = Number(match[1]);
    const second = Number(match[2]);
    const yearText = match[3];

    if (yearText !== undefined && yearText.length === 2) {
        return { problem: 'date-unreadable' };
    }

    const [day, month] = format === 'dmy' ? [first, second] : [second, first];

    return checked(raw, { year: yearText === undefined ? undefined : Number(yearText), month, day });
}

interface Parts {
    year?: number | undefined;
    month?: number | undefined;
    day?: number | undefined;
}

/** The parts of an ISO 8601 date; undefined when it is not one, null when it is one that cannot be read. */
function isoParts(raw: string): Parts | null | undefined {
    const date = raw.split('T')[0] ?? '';
    let match = /^(\d{4})-?(\d{2})-?(\d{2})$/.exec(date);

    if (match !== null && (date.length === 8 || date.length === 10) && (date.length === 8 || date[4] === '-')) {
        return { year: Number(match[1]), month: Number(match[2]), day: Number(match[3]) };
    }

    match = /^--(\d{2})-?(\d{2})$/.exec(date);

    if (match !== null) {
        return { month: Number(match[1]), day: Number(match[2]) };
    }

    match = /^--(\d{2})$/.exec(date);

    if (match !== null) {
        return { month: Number(match[1]) };
    }

    match = /^---(\d{2})$/.exec(date);

    if (match !== null) {
        return { day: Number(match[1]) };
    }

    match = /^(\d{4})-(\d{2})$/.exec(date);

    if (match !== null) {
        return { year: Number(match[1]), month: Number(match[2]) };
    }

    if (/^\d{4}$/.test(date)) {
        return { year: Number(date) };
    }

    return raw.includes('T') ? null : undefined;
}

/** The date if it exists on the calendar (29 February in a leap year only), else unreadable. */
function checked(raw: string, { year, month, day }: Parts): DateRead {
    if (month !== undefined && (month < 1 || month > 12)) {
        return { problem: 'date-unreadable' };
    }

    if (day !== undefined && (day < 1 || day > 31)) {
        return { problem: 'date-unreadable' };
    }

    if (day !== undefined && month !== undefined) {
        // Without a year, 29 February is allowed: it exists in some year.
        const length = new Date(Date.UTC(year ?? 2000, month, 0)).getUTCDate();

        if (day < 1 || day > length) {
            return { problem: 'date-unreadable' };
        }
    }

    const date: ContactDate = { raw };

    if (year !== undefined) date.year = year;
    if (month !== undefined) date.month = month;
    if (day !== undefined) date.day = day;

    return { date };
}
