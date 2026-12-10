import type { Contact, Diagnostic } from '../types';

/*
 * The vCard viewer's types (specs/010-vcard-viewer/data-model.md). Like the
 * rest of the engine they know nothing of the page: the worker holds them,
 * and only the plain objects below `ListRow` ever cross to the page.
 */

export interface ViewerProperty {
    group?: string;
    /** Upper case. */
    name: string;
    /** In the order written; a repeated TYPE keeps every value. */
    params: [string, string[]][];
    /** After its transfer encoding (quoted-printable, CHARSET), escapes kept; null for a binary value. */
    value: string | null;
    /** A binary value's size once decoded, estimated from its base64 length. */
    binaryBytes?: number;
    /** 1-based line in the file. */
    line: number;
    /** A property the viewer reads into the Overview. Custom does not mean invalid. */
    known: boolean;
}

export type PhotoFormat = 'jpeg' | 'png' | 'gif' | 'webp';

export interface PhotoInfo {
    kind: 'embedded' | 'uri' | 'unsupported' | 'large';
    format?: PhotoFormat;
    bytes?: number;
    width?: number;
    height?: number;
}

export interface ViewerRecord {
    /** `<sourceId>:<ordinal>`, stable whatever the sort, the filters or the other files. */
    id: string;
    sourceId: number;
    /** 1-based, every BEGIN:VCARD of its file counted. */
    ordinal: number;
    /** Null only for a card that never reached END:VCARD (research.md R4). */
    contact: Contact | null;
    version: string | null;
    properties: ViewerProperty[];
    /** Character offsets in the source's text. */
    textRange: { start: number; end: number };
    /** Byte offsets in the source file; null when they cannot be exact (`range-unreliable`). */
    byteRange: { start: number; end: number } | null;
    diagnostics: Diagnostic[];
    photo: PhotoInfo | null;
}

export interface ViewerSource {
    /** Never reused in a session, so a removed file's records can never be mistaken for a new one's. */
    id: number;
    name: string;
    size: number;
    encoding: string;
    versions: string[];
    records: number;
    readable: number;
    unreadable: number;
    withIssues: number;
    /** Nothing could be read from it: not a vCard, unreadable, or refused by a limit. */
    failed: boolean;
    /** Why it failed, when it did. */
    failure?: 'file-not-vcard' | 'too-many-contacts';
    /** File-level notes (an assumed encoding, the records past the limit). */
    diagnostics: Diagnostic[];
}

export type SortKey = 'original' | 'displayName' | 'firstName' | 'lastName' | 'company';

export interface ViewerQuery {
    search: string;
    sort: SortKey;
    /** Ignored for `original`. */
    direction: 'asc' | 'desc';
    /** `email`, `phone`, `bday`, `photo`, `noemail`, `nophone`, `issues`, `src:<sourceId>`. */
    filters: string[];
    /** How many rows of the result to send. */
    limit: number;
}

export interface ListRow {
    id: string;
    /** Empty for a record with no name: the page writes "Unnamed contact" or "Unreadable record N". */
    name: string;
    secondary: string;
    /** Errors and warnings; notes are not issues. */
    issues: number;
    readable: boolean;
    ordinal: number;
    hasPhoto: boolean;
    initials: string;
    source: string;
}

export interface Totals {
    records: number;
    readable: number;
    unreadable: number;
    withIssues: number;
}

export interface OverviewRow {
    label: string;
    /** A key of the page's copy (`labels.home`), or empty when `label` is the file's own text. */
    labelKey: string;
    value: string;
    /** A note under the value: an invalid date, a photo not shown. */
    noteKey?: string;
    /** For a date: parts the page formats in its language, never inventing a year. */
    date?: { year?: number; month?: number; day?: number };
    /** Monospaced, for a value copied as written (a UID). */
    mono?: boolean;
}

export interface OverviewSection {
    /** `identity`, `contact`, `work`, `addresses`, `dates`, `websites`, `relationships`, `notes`, `media`, `metadata`. */
    key: string;
    rows: OverviewRow[];
}

export interface RecordDetail {
    id: string;
    ordinal: number;
    readable: boolean;
    name: string;
    initials: string;
    role: string;
    secondary: string;
    source: string;
    version: string | null;
    sections: OverviewSection[];
    properties: ViewerProperty[];
    /** At most RAW_PREVIEW characters; the rest on request. */
    raw: string;
    rawLength: number;
    downloadable: boolean;
    byteRange: { start: number; end: number } | null;
    sourceId: number;
    filename: string;
    diagnostics: Diagnostic[];
    photo: PhotoInfo | null;
}
