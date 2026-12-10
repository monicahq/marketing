import { parseCsvDate, parseTypeCell } from './csv-values';
import { unguardCell } from './guard';
import { type GroupKind, TARGETS } from './mapping/registry';
import type { ColumnMapping, Contact, ContactDate, CsvRecord, Diagnostic, DiagnosticCode, FixedType, MappingTarget, PostalAddress, TargetKey, TypedValue, VCardOptions } from './types';
import { allowedTypes, impliedType, partialDates, supports } from './vcard/profiles';

export interface MappedRow {
    /** Null when the row is skipped. */
    contact: Contact | null;
    diagnostics: Diagnostic[];
    /** The display name was taken from the company, an email or a phone. */
    generatedName: boolean;
}

interface Group {
    /** Columns in column order, each with its target. */
    cells: { column: number; target: MappingTarget; value: string }[];
}

const ADDRESS_PARTS: Partial<Record<TargetKey, keyof PostalAddress>> = {
    addressPoBox: 'poBox',
    addressExtended: 'extended',
    addressStreet: 'street',
    addressLocality: 'locality',
    addressRegion: 'region',
    addressPostalCode: 'postalCode',
    addressCountry: 'country',
};

/**
 * One CSV row to the engine's `Contact` (specs/009-csv-to-vcard/data-model.md,
 * "Eligibility of a row"; research.md R7, R8), for the version the reader
 * chose, so that what the version cannot hold is left out here, with a
 * warning naming its column, and the preview shows exactly what the file
 * will hold.
 *
 * - Every value loses the apostrophe the vCard to CSV converter's formula
 *   guard added, and only that one.
 * - Names, emails, phones and the like are trimmed; a note keeps its white
 *   space and line breaks, and is only dropped when it holds nothing else.
 * - Phone numbers and postal codes are kept as text, as written.
 * - A full name is never split, and no part of a name is ever made up: the
 *   display name is the full name, else the parts joined (family name first
 *   for a Chinese, Japanese or Korean name), else (only when
 *   the reader asked for it) the company, the first email or the first phone.
 * - A single value mapped from two columns (which the page refuses to
 *   export) takes the first column's.
 */
export function mapRow(record: CsvRecord, mappings: readonly ColumnMapping[], options: VCardOptions, fileIndex: number): MappedRow {
    const { version } = options;
    const diagnostics: Diagnostic[] = [];
    const warn = (code: DiagnosticCode, column: number) =>
        diagnostics.push({ severity: 'warning', code, fileIndex, recordIndex: record.recordIndex, column });

    const contact: Contact = {
        source: { fileIndex, recordIndex: record.recordIndex, version: 'csv' },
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

    const groups: Record<GroupKind, Map<number, Group>> = { email: new Map(), phone: new Map(), address: new Map(), url: new Map() };
    let company: string | undefined;
    let department: string | undefined;

    for (const mapping of mappings) {
        const target = mapping.target;

        if (target === null || target === 'ignore') {
            continue;
        }

        const raw = unguardCell(record.cells[mapping.column] ?? '');
        const value = target.key === 'note' ? raw : raw.trim();
        const column = mapping.column;

        if (value.trim() === '') {
            continue;
        }

        const kind = TARGETS[target.key].group;

        if (kind !== undefined) {
            const number = target.group ?? 1;
            const group = groups[kind].get(number) ?? { cells: [] };
            group.cells.push({ column, target, value });
            groups[kind].set(number, group);
            continue;
        }

        switch (target.key) {
            case 'givenName':
                contact.name.given ??= value;
                break;
            case 'familyName':
                contact.name.family ??= value;
                break;
            case 'additionalName':
                contact.name.additional ??= value;
                break;
            case 'namePrefix':
                contact.name.prefix ??= value;
                break;
            case 'nameSuffix':
                contact.name.suffix ??= value;
                break;
            case 'fullName':
                contact.name.formatted ??= value;
                break;
            case 'nickname':
                if (supports(version, 'NICKNAME')) {
                    contact.nicknames.push(value);
                } else {
                    warn('property-unsupported', column);
                }
                break;
            case 'company':
                company ??= value;
                break;
            case 'department':
                department ??= value;
                break;
            case 'title':
                contact.titles.push(value);
                break;
            case 'role':
                contact.roles.push(value);
                break;
            case 'note':
                contact.notes.push(value.replace(/\r\n?/g, '\n'));
                break;
            case 'category':
                if (!supports(version, 'CATEGORIES')) {
                    warn('property-unsupported', column);
                    break;
                }

                // Google Contacts' own separator, which no label contains by
                // accident, and its system label, which it puts on every contact.
                contact.categories.push(
                    ...value
                        .split(' ::: ')
                        .map((part) => part.trim())
                        .filter((part) => part !== '' && part !== '* myContacts'),
                );
                break;
            case 'uid':
                contact.uid ??= value;
                break;
            case 'birthday':
            case 'anniversary': {
                if (target.key === 'anniversary' && !supports(version, 'ANNIVERSARY')) {
                    warn('property-unsupported', column);
                    break;
                }

                if (contact[target.key] !== undefined) {
                    break;
                }

                const read = parseCsvDate(value, options.dateFormat);

                if (read === null) {
                    break;
                }

                if ('problem' in read) {
                    // 4.0 keeps words ("circa 1800") as a text date. Digits that make no date
                    // ("6/15/1979" read day first) point at the wrong format: they are reported.
                    if (read.problem === 'date-unreadable' && version === '4.0' && !/^[\d\s/.-]+$/.test(value)) {
                        contact[target.key] = { raw: value };
                    } else {
                        warn(read.problem, column);
                    }
                } else if (!complete(read.date) && !partialDates(version)) {
                    warn('date-partial-unsupported', column);
                } else {
                    contact[target.key] = read.date;
                }
                break;
            }
        }
    }

    if (company !== undefined || department !== undefined) {
        contact.organization = department === undefined ? [company ?? ''] : [company ?? '', department];
    }

    contact.emails = typedValues(groups.email, 'email', version, warn);
    contact.phones = typedValues(groups.phone, 'phone', version, warn);
    contact.urls = typedValues(groups.url, 'url', version, warn);
    contact.addresses = addresses(groups.address, version, warn);

    const { prefix, given, additional, family, suffix, formatted } = contact.name;
    const parts = [prefix, given, additional, family, suffix].filter((part): part is string => part !== undefined);
    let generatedName = false;

    if (formatted === undefined && parts.length > 0) {
        contact.name.formatted = parts.length === 2 && eastAsian(given, family) ? `${family}${given}` : parts.join(' ');
    }

    if (contact.name.formatted === undefined && options.nameFallback) {
        const fallback = company ?? contact.emails[0]?.value ?? contact.phones[0]?.value;

        if (fallback !== undefined) {
            contact.name.formatted = fallback;
            generatedName = true;
        }
    }

    if (contact.name.formatted === undefined) {
        diagnostics.push({ severity: 'warning', code: 'row-no-identity', fileIndex, recordIndex: record.recordIndex });

        return { contact: null, diagnostics, generatedName: false };
    }

    return { contact, diagnostics, generatedName };
}

/**
 * A Chinese, Japanese or Korean name given in two parts and nothing else:
 * written family name first and without a space (王小明), as it is in those
 * languages, rather than in the Western order.
 */
function eastAsian(given: string | undefined, family: string | undefined): boolean {
    const script = /^[\p{Script=Han}\p{Script=Hiragana}\p{Script=Katakana}\p{Script=Hangul}]+$/u;

    return given !== undefined && family !== undefined && script.test(given) && script.test(family);
}

function complete(date: ContactDate): boolean {
    // A date kept as text is only ever kept in 4.0, so it is never partial.
    if (date.year === undefined && date.month === undefined && date.day === undefined) {
        return true;
    }

    return date.year !== undefined && date.month !== undefined && date.day !== undefined;
}

type Warn = (code: DiagnosticCode, column: number) => void;

/**
 * The emails, phones or websites of a row, one per group in group order: the
 * group's value, then its types from its type column, else from the fixed
 * type the reader chose. A type or a label the version cannot write is left
 * out with `label-dropped`, naming the type column.
 */
function typedValues(groups: Map<number, Group>, kind: GroupKind, version: VCardOptions['version'], warn: Warn): TypedValue<string>[] {
    const values: TypedValue<string>[] = [];

    for (const number of [...groups.keys()].sort((a, b) => a - b)) {
        const group = groups.get(number) as Group;
        const value = group.cells.find((cell) => !TARGETS[cell.target.key].isType);

        if (value === undefined) {
            continue;
        }

        values.push({ value: value.value, ...types(group, kind, version, warn, value.target.fixedType) });
    }

    return values;
}

function addresses(groups: Map<number, Group>, version: VCardOptions['version'], warn: Warn): TypedValue<PostalAddress>[] {
    const values: TypedValue<PostalAddress>[] = [];

    for (const number of [...groups.keys()].sort((a, b) => a - b)) {
        const group = groups.get(number) as Group;
        const address: PostalAddress = {};
        let fixed: FixedType | undefined;

        for (const cell of group.cells) {
            const part = ADDRESS_PARTS[cell.target.key];

            if (part !== undefined) {
                address[part] ??= cell.value;
                fixed ??= cell.target.fixedType;
            }
        }

        if (Object.keys(address).length > 0) {
            values.push({ value: address, ...types(group, 'address', version, warn, fixed) });
        }
    }

    return values;
}

function types(group: Group, kind: GroupKind, version: VCardOptions['version'], warn: Warn, fixed: FixedType | undefined): Omit<TypedValue<unknown>, 'value'> {
    const typeCell = group.cells.find((cell) => TARGETS[cell.target.key].isType);
    const read = typeCell === undefined ? { types: [] as string[] } : parseTypeCell(typeCell.value);
    const allowed = allowedTypes(version, kind);
    const result: Omit<TypedValue<unknown>, 'value'> = { types: [] };

    if (read.preference !== undefined) {
        result.preference = read.preference;
    }

    const kept = read.types.filter((type) => allowed.has(type));
    const lost = read.label !== undefined || read.types.some((type) => !allowed.has(type) && !impliedType(version, kind, type));

    if (lost && typeCell !== undefined) {
        warn('label-dropped', typeCell.column);
    }

    result.types = kept;

    if (result.types.length === 0 && read.label === undefined && fixed !== undefined && allowed.has(fixed)) {
        result.types = [fixed];
    }

    return result;
}
