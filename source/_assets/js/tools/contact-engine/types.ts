/**
 * The contact engine's types. specs/008-vcard-to-csv/data-model.md is the
 * reference for every rule stated here.
 *
 * Nothing in the engine knows about the DOM, Alpine or the page: it takes
 * bytes and returns plain data, so it runs the same in the worker and in the
 * unit tests.
 */

/** One unfolded line of a card: `[group.]NAME;PARAM=VALUE:value`. */
export interface ContentLine {
    group?: string;
    /** Upper case. */
    name: string;
    /** Upper-case keys, values in the order they were written. */
    params: Map<string, string[]>;
    /** As written, still escaped and still encoded. */
    value: string;
    /** 1-based, the line the property starts on in its file. */
    line: number;
}

export interface TypedValue<T> {
    value: T;
    /** Lower case, in the order written, without `pref`. Never translated. */
    types: string[];
    /** A custom label (Apple's `X-ABLabel`), as written. */
    label?: string;
    /** 1 is the most preferred. */
    preference?: number;
}

export interface PostalAddress {
    poBox?: string;
    extended?: string;
    street?: string;
    locality?: string;
    region?: string;
    postalCode?: string;
    country?: string;
}

export interface ContactDate {
    /** The value as written, unescaped. */
    raw: string;
    /** Only when the card states it. A missing year is never filled in. */
    year?: number;
    month?: number;
    day?: number;
}

export interface ContactName {
    formatted?: string;
    given?: string;
    family?: string;
    additional?: string;
    prefix?: string;
    suffix?: string;
}

export interface Contact {
    source: { fileIndex: number; recordIndex: number; version: string };
    uid?: string;
    name: ContactName;
    nicknames: string[];
    emails: TypedValue<string>[];
    phones: TypedValue<string>[];
    addresses: TypedValue<PostalAddress>[];
    /** The organisation's name, then its units, as `ORG` lists them. */
    organization: string[];
    titles: string[];
    roles: string[];
    birthday?: ContactDate;
    anniversary?: ContactDate;
    urls: TypedValue<string>[];
    notes: string[];
    categories: string[];
}

export type DiagnosticCode =
    | 'file-not-vcard'
    | 'file-too-large'
    | 'too-many-files'
    | 'too-many-contacts'
    | 'too-many-columns'
    | 'card-unterminated'
    | 'card-empty'
    | 'line-unreadable'
    | 'encoding-assumed'
    | 'charset-unsupported'
    | 'photo-skipped'
    | 'property-unmapped'
    | 'date-unreadable'
    | 'version-missing';

/** Never carries a value from the file: only where, and what kind of problem. */
export interface Diagnostic {
    severity: 'error' | 'warning';
    code: DiagnosticCode;
    fileIndex: number;
    recordIndex?: number;
    property?: string;
}

export interface FileSummary {
    /** Stable for the life of the batch, so removing a file renumbers nothing. */
    index: number;
    name: string;
    size: number;
    versions: string[];
    contacts: number;
    skipped: number;
    warnings: number;
    /** The file gave nothing at all: not a vCard, or refused by a limit. */
    failed: boolean;
    encoding: string;
}

export type Profile = 'standard' | 'google' | 'outlook';

/** The order of this list is the order of the Standard CSV columns. */
export const FIELD_KEYS = [
    'firstName',
    'lastName',
    'additionalNames',
    'prefix',
    'suffix',
    'fullName',
    'nickname',
    'emails',
    'phones',
    'urls',
    'company',
    'department',
    'title',
    'role',
    'birthday',
    'anniversary',
    'addresses',
    'notes',
    'categories',
    'uid',
] as const;

export type FieldKey = (typeof FIELD_KEYS)[number];

export const DEFAULT_FIELDS: readonly FieldKey[] = [
    'firstName',
    'lastName',
    'fullName',
    'emails',
    'phones',
    'birthday',
    'company',
    'addresses',
    'notes',
];

export interface ExportOptions {
    profile: Profile;
    /** Standard only: the presets have fixed columns. */
    fields: FieldKey[];
    /** Standard only. */
    delimiter: ',' | ';';
    /** Standard only. */
    bom: boolean;
}

export interface Column {
    header: string;
    read: (contact: Contact) => string;
    /** A phone or date column of a preset, whose plain values skip the formula guard. */
    plain?: 'phone' | 'date';
}

/** What an export profile gives the writer. */
export interface Schema {
    columns: Column[];
    delimiter: ',' | ';';
    bom: boolean;
    filename: string;
    /** Whether a contact loses a value this format has no slot for. */
    drops: (contact: Contact) => boolean;
}

/** The limits of the spec. Never a silent cut: crossing one is a diagnostic. */
export const LIMITS = {
    files: 50,
    bytes: 50 * 1024 * 1024,
    contacts: 50_000,
    columns: 500,
} as const;
