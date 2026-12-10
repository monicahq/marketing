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
    /**
     * The value's length in the file, when it was too long to keep and
     * `value` is empty: only a binary value kept by the viewer can be
     * (contact-engine/split.ts, `BINARY_LIMIT`).
     */
    droppedLength?: number;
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
    | 'version-missing'
    // The CSV to vCard converter's (specs/009-csv-to-vcard/data-model.md).
    | 'file-not-csv'
    | 'file-spreadsheet'
    | 'csv-unterminated-quote'
    | 'csv-quote-malformed'
    | 'delimiter-uncertain'
    | 'row-too-wide'
    | 'row-too-short'
    | 'too-many-rows'
    | 'row-no-identity'
    | 'date-ambiguous'
    | 'date-partial-unsupported'
    | 'label-dropped'
    | 'property-unsupported'
    | 'mapping-collision'
    | 'type-without-value'
    // The vCard viewer's (specs/010-vcard-viewer/data-model.md).
    | 'record-no-name'
    | 'version-unknown'
    | 'photo-remote'
    | 'photo-unsupported'
    | 'photo-too-large'
    | 'range-unreliable'
    // The vCard merger's (specs/011-vcard-merger/data-model.md).
    | 'encoding-mixed'
    | 'property-lost';

/** Never carries a value from the file: only where, and what kind of problem. */
export interface Diagnostic {
    /** `info` is the viewer's: something worth knowing that is not a problem. */
    severity: 'error' | 'warning' | 'info';
    code: DiagnosticCode;
    fileIndex: number;
    recordIndex?: number;
    property?: string;
    /** 0-based, a CSV column: the CSV to vCard converter's issues name one. */
    column?: number;
    /** 1-based, the line of the file: the vCard viewer's diagnostics name one. */
    line?: number;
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

/*
 * The CSV to vCard converter (specs/009-csv-to-vcard/data-model.md). The
 * contacts it writes are the same `Contact` the vCard reader produces, so the
 * two converters meet in the middle and a file can go round the circle.
 */

export type CsvDelimiter = ',' | ';' | '\t';

/** Western European is windows-1252: browsers read ISO-8859-1 as the same thing. */
export type CsvEncoding = 'utf-8' | 'utf-16le' | 'utf-16be' | 'windows-1252';

export interface CsvOptions {
    delimiter: CsvDelimiter;
    encoding: CsvEncoding;
    hasHeader: boolean;
}

/** A logical record: a quoted cell may hold line breaks, so it can span lines. */
export interface CsvRecord {
    /** 1-based, counting every record of the file, blank ones and the header included. */
    recordIndex: number;
    /** 1-based, the physical line the record starts on. */
    line: number;
    cells: string[];
}

export interface CsvColumn {
    /** 0-based. Columns are always addressed by position, never by heading. */
    index: number;
    /** As written, or `Column N` (translated by the page) when the file has no header. */
    heading: string;
}

export interface CsvFileSummary {
    /** Stable for the life of the batch. */
    index: number;
    name: string;
    size: number;
    /** Nothing could be read from it: not a CSV, a spreadsheet, refused by a limit, or stopped. */
    failed: boolean;
    options: CsvOptions;
    detected: CsvOptions;
    /** Data rows, the header and blank records not counted. */
    rows: number;
    blank: number;
    /** Rows that become contacts under the current mapping and options. */
    contacts: number;
    skipped: number;
    warnings: number;
    columns: CsvColumn[];
    /** Equal for files whose headings are equal, so they share one mapping. */
    schemaKey: string;
    /** The first rows as read, the header included, for the raw table under the CSV settings. */
    sample: string[][];
    /** Per column, its first value that is not empty, shortened: the mapping shows it beside the heading. */
    examples: string[];
}

/** Every destination a column can have. The select lists these and nothing else. */
export const TARGET_KEYS = [
    'givenName',
    'familyName',
    'additionalName',
    'namePrefix',
    'nameSuffix',
    'fullName',
    'nickname',
    'email',
    'emailType',
    'phone',
    'phoneType',
    'addressPoBox',
    'addressExtended',
    'addressStreet',
    'addressLocality',
    'addressRegion',
    'addressPostalCode',
    'addressCountry',
    'addressType',
    'url',
    'urlType',
    'company',
    'department',
    'title',
    'role',
    'birthday',
    'anniversary',
    'note',
    'category',
    'uid',
] as const;

export type TargetKey = (typeof TARGET_KEYS)[number];

export type FixedType = 'home' | 'work' | 'cell' | 'fax';

export interface MappingTarget {
    key: TargetKey;
    /** 1-based, on the targets of emails, phones, addresses and websites only. */
    group?: number;
    /** A type for a value whose group has no type column, or whose type cell is empty. */
    fixedType?: FixedType;
}

export interface ColumnMapping {
    column: number;
    /** `ignore` is "Do not import", chosen; null is not assigned yet. */
    target: MappingTarget | 'ignore' | null;
    origin: 'automatic' | 'manual';
}

export interface Mapping {
    schemaKey: string;
    columns: ColumnMapping[];
}

export type VCardVersion = '2.1' | '3.0' | '4.0';

export type DateFormat = 'iso' | 'dmy' | 'mdy';

export interface VCardOptions {
    version: VCardVersion;
    /** How a date written with slashes or dots is read: never guessed. */
    dateFormat: DateFormat;
    /** Whether a row with only an email or a phone is named after it. */
    nameFallback: boolean;
}

export const DEFAULT_VCARD_OPTIONS: VCardOptions = { version: '3.0', dateFormat: 'iso', nameFallback: false };
