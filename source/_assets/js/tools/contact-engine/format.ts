import type { ContactDate, TypedValue } from './types';

/**
 * A date as Standard CSV writes it (contracts/csv-output.md): ISO 8601 for
 * what is known, `--MM-DD` when only the year is missing, and the text as
 * written when it is not a date at all.
 */
export function isoDate(date: ContactDate | undefined): string {
    if (date === undefined) {
        return '';
    }

    const { year, month, day } = date;

    if (year !== undefined && month !== undefined && day !== undefined) return `${pad(year, 4)}-${pad(month)}-${pad(day)}`;
    if (year === undefined && month !== undefined && day !== undefined) return `--${pad(month)}-${pad(day)}`;
    if (year !== undefined && month !== undefined) return `${pad(year, 4)}-${pad(month)}`;
    if (year !== undefined && day === undefined) return pad(year, 4);
    if (month !== undefined) return `--${pad(month)}`;
    if (day !== undefined) return `---${pad(day)}`;

    return date.raw;
}

/** Only a full date, or a month and day: what Google Contacts accepts. */
export function googleDate(date: ContactDate): string | null {
    const { year, month, day } = date;

    if (month === undefined || day === undefined) {
        return null;
    }

    return year === undefined ? `--${pad(month)}-${pad(day)}` : `${pad(year, 4)}-${pad(month)}-${pad(day)}`;
}

/** Only a full date, as M/D/YYYY: Outlook (English) has no form for less. */
export function outlookDate(date: ContactDate): string | null {
    const { year, month, day } = date;

    return year === undefined || month === undefined || day === undefined ? null : `${month}/${day}/${year}`;
}

/** Standard CSV's type cell: the label, else the types, and `pref` for the preferred one. */
export function typeCell(value: TypedValue<unknown> | undefined): string {
    if (value === undefined) {
        return '';
    }

    const parts = value.label !== undefined ? [value.label] : [...value.types];

    if (value.preference === 1 && !parts.includes('pref')) {
        parts.push('pref');
    }

    return parts.join(', ');
}

/**
 * The words that say what kind of value this is, from its types and from its
 * label (Apple's `HomeFax`, `iPhone`, `Mobile`), lower case.
 */
export function kinds(value: TypedValue<unknown>): Set<string> {
    const words = [...value.types];

    if (value.label !== undefined) {
        words.push(...value.label.replace(/([a-z])([A-Z])/g, '$1 $2').toLowerCase().split(/[\s_-]+/));
    }

    return new Set(words.filter((word) => word !== ''));
}

function pad(value: number, length = 2): string {
    return String(value).padStart(length, '0');
}
