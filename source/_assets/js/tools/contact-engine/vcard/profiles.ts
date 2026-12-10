import type { GroupKind } from '../mapping/registry';
import type { VCardVersion } from '../types';

/**
 * What each vCard version can hold (specs/009-csv-to-vcard/contracts/
 * vcard-output.md). The row mapper reads it to warn about, and leave out,
 * what the chosen version cannot carry; the writer reads it to write the
 * rest. Both read the same table, so the preview never shows a value the
 * file will not have.
 */

/**
 * The types written, lower case, per kind of value; `pref` is handled apart.
 * Addresses and websites keep home and work only, the two every address
 * book reads (2.1 and 3.0 also define DOM, INTL, POSTAL and PARCEL, which
 * nothing imports).
 */
const TYPES: Record<VCardVersion, Record<GroupKind, readonly string[]>> = {
    '2.1': {
        email: ['internet', 'x400', 'home', 'work'],
        phone: ['home', 'work', 'cell', 'voice', 'fax', 'pager', 'msg', 'video', 'bbs', 'modem', 'car', 'isdn'],
        address: ['home', 'work'],
        url: ['home', 'work'],
    },
    '3.0': {
        email: ['internet', 'x400', 'home', 'work'],
        phone: ['home', 'work', 'cell', 'voice', 'fax', 'pager', 'msg', 'video', 'bbs', 'modem', 'car', 'isdn', 'pcs'],
        address: ['home', 'work'],
        url: ['home', 'work'],
    },
    '4.0': {
        email: ['home', 'work'],
        phone: ['home', 'work', 'cell', 'voice', 'fax', 'pager', 'text', 'video', 'textphone'],
        address: ['home', 'work'],
        url: ['home', 'work'],
    },
};

/** Words in a type cell that mean a type under another name. */
export const TYPE_SYNONYMS: Readonly<Record<string, string>> = {
    mobile: 'cell',
    portable: 'cell',
    business: 'work',
    office: 'work',
    personal: 'home',
    private: 'home',
    sms: 'text',
};

/** Every type word any version knows, so a type cell made of them is types rather than a label. */
export const KNOWN_TYPES: ReadonlySet<string> = new Set(
    Object.values(TYPES).flatMap((kinds) => Object.values(kinds).flat()),
);

export function allowedTypes(version: VCardVersion, kind: GroupKind): ReadonlySet<string> {
    return new Set(TYPES[version][kind]);
}

/**
 * Types that are understood without being written: INTERNET on an email in
 * 4.0, where every email is one. Dropping them is not a loss worth a warning.
 */
export function impliedType(version: VCardVersion, kind: GroupKind, type: string): boolean {
    return version === '4.0' && kind === 'email' && type === 'internet';
}

export type OptionalProperty = 'NICKNAME' | 'CATEGORIES' | 'ANNIVERSARY';

/** vCard 2.1 has none of them; 3.0 has no ANNIVERSARY. */
export function supports(version: VCardVersion, property: OptionalProperty): boolean {
    if (version === '4.0') {
        return true;
    }

    return version === '3.0' && property !== 'ANNIVERSARY';
}

/** Only 4.0 writes a date without its year, or without its day. */
export function partialDates(version: VCardVersion): boolean {
    return version === '4.0';
}
