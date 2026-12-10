import type { RawCard } from './split';
import type { Contact, ContentLine, Diagnostic, DiagnosticCode, PostalAddress, TypedValue } from './types';
import { decodeValue, parseDate, phoneNumber, splitEscaped, structured, unescapeText } from './values';

/**
 * Properties that describe the file rather than the person, read or ignored
 * without a warning: telling a reader that PRODID was not exported would only
 * hide the warnings that matter.
 */
const SILENT = new Set([
    'VERSION',
    'PRODID',
    'REV',
    'KIND',
    'PROFILE',
    'NAME',
    'SOURCE',
    'CLASS',
    'CLIENTPIDMAP',
    'SORT-STRING',
    'X-ABLABEL',
    'X-ABADR',
    'X-ABSHOWAS',
]);

export interface NormalizedCard {
    /** Null when the card is skipped (`card-empty`). */
    contact: Contact | null;
    diagnostics: Diagnostic[];
}

/**
 * Turns a card's lines into a Contact (data-model.md), keeping the order of
 * every repeated value and inventing nothing: a missing name stays missing,
 * and is never guessed from an email address.
 */
export function normalizeCard(raw: RawCard, fileIndex: number, fileEncoding: string): NormalizedCard {
    const version = raw.version ?? '3.0';
    const diagnostics: Diagnostic[] = [];
    const warn = (code: DiagnosticCode, property?: string) => {
        const diagnostic: Diagnostic = { severity: 'warning', code, fileIndex, recordIndex: raw.recordIndex };

        if (property !== undefined) {
            diagnostic.property = property;
        }

        diagnostics.push(diagnostic);
    };

    if (raw.version === undefined) {
        warn('version-missing');
    }

    if (raw.unterminated) {
        warn('card-unterminated');
    }

    const contact: Contact = {
        source: { fileIndex, recordIndex: raw.recordIndex, version },
        name: {},
        nicknames: [],
        emails: [],
        phones: [],
        addresses: [],
        organization: [],
        titles: [],
        roles: [],
        urls: [],
        notes: [],
        categories: [],
    };

    const text = (line: ContentLine): string => {
        const decoded = decodeValue(line, fileEncoding);

        if (decoded.charsetUnsupported) {
            warn('charset-unsupported', line.name);
        }

        return decoded.text;
    };

    // Apple ties a custom label to a value through a shared group:
    // `item1.EMAIL:…` and `item1.X-ABLabel:Studio`.
    const labels = new Map<string, string>();

    for (const line of raw.lines) {
        if (line.name === 'X-ABLABEL' && line.group !== undefined) {
            labels.set(line.group.toUpperCase(), appleLabel(unescapeText(text(line)).trim()));
        }
    }

    const typed = <T>(line: ContentLine, value: T): TypedValue<T> => {
        const result: TypedValue<T> = { value, types: [] };
        const seen = new Set<string>();

        for (const type of line.params.get('TYPE') ?? []) {
            const lower = type.trim().toLowerCase();

            if (lower === 'pref') {
                result.preference = 1;
            } else if (lower !== '' && !seen.has(lower) && !(line.name === 'EMAIL' && lower === 'internet')) {
                seen.add(lower);
                result.types.push(lower);
            }
        }

        const pref = Number(line.params.get('PREF')?.[0]);

        if (Number.isInteger(pref) && pref >= 1 && pref <= 100) {
            result.preference = pref;
        }

        const label = line.group === undefined ? undefined : labels.get(line.group.toUpperCase());

        if (label !== undefined && label !== '') {
            result.label = label;
        }

        return result;
    };

    const unmapped = new Set<string>();

    for (const line of raw.lines) {
        if (SILENT.has(line.name)) {
            continue;
        }

        // Quoted-printable brings its line breaks as CRLF (`=0D=0A`), escapes
        // as LF: one kind of line break inside a cell, whatever wrote it.
        const value = text(line).replace(/\r\n?/g, '\n');
        const plain = unescapeText(value).trim();

        switch (line.name) {
            case 'FN':
                if (contact.name.formatted === undefined && plain !== '') {
                    contact.name.formatted = plain;
                }
                break;

            case 'N': {
                if (Object.keys(contact.name).some((key) => key !== 'formatted')) {
                    break;
                }

                const [family = [], given = [], additional = [], prefix = [], suffix = []] = structured(value, version);
                assign(contact.name, 'family', family.join(' '));
                assign(contact.name, 'given', given.join(' '));
                assign(contact.name, 'additional', additional.join(' '));
                assign(contact.name, 'prefix', prefix.join(', '));
                assign(contact.name, 'suffix', suffix.join(', '));
                break;
            }

            case 'NICKNAME':
                contact.nicknames.push(...list(value));
                break;

            case 'EMAIL':
                if (plain !== '') contact.emails.push(typed(line, plain));
                break;

            case 'TEL': {
                const number = phoneNumber(plain);
                if (number !== '') contact.phones.push(typed(line, number));
                break;
            }

            case 'ADR': {
                const address = postalAddress(structured(value, version));
                if (address !== null) contact.addresses.push(typed(line, address));
                break;
            }

            case 'URL':
                if (plain !== '') contact.urls.push(typed(line, plain));
                break;

            case 'ORG':
                if (contact.organization.length === 0) {
                    const [name = '', ...units] = structured(value, version).map((parts) => parts.join(', ').trim());
                    contact.organization = [name, ...units.filter((unit) => unit !== '')];

                    if (contact.organization.every((part) => part === '')) {
                        contact.organization = [];
                    }
                }
                break;

            case 'TITLE':
                if (plain !== '') contact.titles.push(plain);
                break;

            case 'ROLE':
                if (plain !== '') contact.roles.push(plain);
                break;

            case 'BDAY':
            case 'ANNIVERSARY': {
                const key = line.name === 'BDAY' ? 'birthday' : 'anniversary';

                if (contact[key] === undefined && plain !== '') {
                    const date = parseDate(plain, line);

                    if (date === null) {
                        warn('date-unreadable', line.name);
                    }

                    contact[key] = date ?? { raw: plain };
                }
                break;
            }

            case 'X-ABDATE': {
                // Apple's anniversary is a labelled date rather than ANNIVERSARY.
                const label = line.group === undefined ? undefined : labels.get(line.group.toUpperCase());

                if (label?.toLowerCase() === 'anniversary' && contact.anniversary === undefined && plain !== '') {
                    const date = parseDate(plain, line);

                    if (date === null) {
                        warn('date-unreadable', line.name);
                    }

                    contact.anniversary = date ?? { raw: plain };
                } else if (!unmapped.has(line.name)) {
                    unmapped.add(line.name);
                    warn('property-unmapped', line.name);
                }
                break;
            }

            case 'NOTE':
                if (plain !== '') contact.notes.push(plain);
                break;

            case 'CATEGORIES':
                contact.categories.push(...list(value));
                break;

            case 'UID':
                if (contact.uid === undefined && plain !== '') contact.uid = plain;
                break;

            default:
                if (!unmapped.has(line.name)) {
                    unmapped.add(line.name);
                    warn('property-unmapped', line.name);
                }
        }
    }

    for (const name of new Set(raw.binary)) {
        warn('photo-skipped', name);
    }

    for (const name of new Set(raw.nested)) {
        warn('property-unmapped', name);
    }

    if (raw.unreadable > 0) {
        warn('line-unreadable');
    }

    if (isEmpty(contact) && unmapped.size === 0 && raw.binary.length === 0 && raw.nested.length === 0) {
        return {
            contact: null,
            diagnostics: [
                ...diagnostics,
                { severity: 'error', code: 'card-empty', fileIndex, recordIndex: raw.recordIndex },
            ],
        };
    }

    return { contact, diagnostics };
}

/** A card that gave nothing to export and nothing to warn about. */
function isEmpty(contact: Contact): boolean {
    return (
        Object.keys(contact.name).length === 0 &&
        contact.uid === undefined &&
        contact.birthday === undefined &&
        contact.anniversary === undefined &&
        [contact.nicknames, contact.emails, contact.phones, contact.addresses, contact.organization, contact.titles, contact.roles, contact.urls, contact.notes, contact.categories].every((values) => values.length === 0)
    );
}

/** Apple writes its own labels as `_$!<Mobile>!$_`, and a custom one as it was typed. */
function appleLabel(label: string): string {
    return /^_\$!<(.*)>!\$_$/.exec(label)?.[1] ?? label;
}

function list(value: string): string[] {
    return splitEscaped(value, ',')
        .map((part) => part.trim())
        .filter((part) => part !== '');
}

function assign<K extends keyof Contact['name']>(name: Contact['name'], key: K, value: string): void {
    const trimmed = value.trim();

    if (trimmed !== '') {
        name[key] = trimmed;
    }
}

/** `ADR`'s seven components, in their RFC order; null when all are empty. */
function postalAddress(components: string[][]): PostalAddress | null {
    const keys = ['poBox', 'extended', 'street', 'locality', 'region', 'postalCode', 'country'] as const;
    const address: PostalAddress = {};

    keys.forEach((key, i) => {
        const value = (components[i] ?? []).join('\n').trim();

        if (value !== '') {
            address[key] = value;
        }
    });

    return Object.keys(address).length === 0 ? null : address;
}
