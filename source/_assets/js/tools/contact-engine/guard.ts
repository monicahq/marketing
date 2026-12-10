/**
 * Spreadsheet formula injection (research.md R5, after OWASP's "CSV
 * Injection"). A spreadsheet evaluates a cell that starts with `=`, `+`, `-`
 * or `@`, and some also when white space or a full-width form comes first, so
 * a contact file could otherwise run a formula on the reader's computer.
 * Quoting does not prevent it; a leading apostrophe does, and most
 * spreadsheets hide it.
 */
const TRIGGER = /^[\s\u00a0\u1680\u2000-\u200b\u2028\u2029\u202f\u205f\u3000\ufeff]*[=+\-@\uff1d\uff0b\uff0d\uff20]/u;
const CONTROL = /^[\t\r\n]/;

/** A phone number with nothing in it a spreadsheet could call or reference. */
const PLAIN_PHONE = /^\+?\d[\d ().\/-]*(?:(?:;ext=|\s*(?:ext\.?|x)\s*)\d+)?$/i;

/** A date as the presets write it: digits and separators, never text. */
const PLAIN_DATE = /^(?:\d{4}-\d{2}-\d{2}|--\d{2}-\d{2}|\d{1,2}\/\d{1,2}\/\d{4})$/;

/**
 * The cell as it is safe to write. `plain` is set only on the phone and date
 * columns of the Google and Outlook presets: a value there that is a plain
 * number or date cannot hold a formula, and an apostrophe would be imported
 * into the address book with it.
 */
export function guardCell(value: string, plain?: 'phone' | 'date'): string {
    if (value === '') {
        return value;
    }

    if ((plain === 'phone' && PLAIN_PHONE.test(value)) || (plain === 'date' && PLAIN_DATE.test(value))) {
        return value;
    }

    return TRIGGER.test(value) || CONTROL.test(value) ? `'${value}` : value;
}

/**
 * The guard undone, for the CSV to vCard converter reading a file the vCard
 * to CSV converter wrote (specs/009-csv-to-vcard/research.md R7): an
 * apostrophe is removed only where `guardCell` would have put one, so an
 * apostrophe a person typed ("'til Tuesday") stays.
 */
export function unguardCell(value: string): string {
    if (!value.startsWith("'")) {
        return value;
    }

    const rest = value.slice(1);

    return TRIGGER.test(rest) || CONTROL.test(rest) ? rest : value;
}
