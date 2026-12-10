import { decodeCsv } from './decode';
import { binaryKind, delimiterHint, detectDelimiter, looksLikeText } from './csv-detect';
import { readCsv } from './csv-read';
import { isoDate, typeCell } from './format';
import { unguardCell } from './guard';
import { mapRow } from './map-row';
import { acceptsFixedType, FIXED_TYPES, TARGETS } from './mapping/registry';
import { suggestMapping } from './mapping/suggest';
import { type MappingProblem, validateMapping } from './mapping/validate';
import { matches } from './search';
import {
    type ColumnMapping,
    type Contact,
    type CsvColumn,
    type CsvFileSummary,
    type CsvOptions,
    type CsvRecord,
    type Diagnostic,
    type DiagnosticCode,
    type FixedType,
    LIMITS,
    type Mapping,
    type MappingTarget,
    TARGET_KEYS,
    type TargetKey,
    type VCardOptions,
} from './types';
import { serializeBatch } from './vcard/serialize';

/** How many diagnostics a summary carries; the total is always given. */
const DIAGNOSTICS_SHOWN = 500;
export const PAGE_SIZE = 20;
const SAMPLE_ROWS = 5;
const EXAMPLE_LENGTH = 60;
const EXAMPLE_ROWS = 100;
const MAX_GROUP = 99;

/** Warnings that mean a value, a column or a row will not be in the file. Each one needs the reader's go-ahead. */
const LOSSES: ReadonlySet<DiagnosticCode> = new Set<DiagnosticCode>([
    'row-no-identity',
    'row-too-wide',
    'too-many-rows',
    'date-ambiguous',
    'date-unreadable',
    'date-partial-unsupported',
    'property-unsupported',
    'label-dropped',
]);

export interface SchemaProblem extends MappingProblem {
    schemaKey: string;
}

export interface UnmappedColumn {
    schemaKey: string;
    column: number;
    /** Rows with something in this column, over every file of the schema. */
    rows: number;
}

export interface CsvBatchSummary {
    files: CsvFileSummary[];
    mappings: Mapping[];
    problems: SchemaProblem[];
    unmapped: UnmappedColumn[];
    rows: number;
    eligible: number;
    skipped: number;
    warnings: number;
    generatedNames: number;
    /** Whether exporting needs the reader to accept a loss first: a skipped row, an unassigned column, a value left out. */
    needsAcknowledgement: boolean;
    counts: Partial<Record<DiagnosticCode, number>>;
    diagnostics: Diagnostic[];
    diagnosticsTotal: number;
}

export interface PreviewContact {
    /** 1-based position in the file to be written. */
    position: number;
    fileIndex: number;
    recordIndex: number;
    name: string;
    emails: string[];
    phones: string[];
    company: string;
    birthday: string;
    /** Every value the card will hold, as the label's key and the text. */
    details: [TargetKey, string][];
}

export interface CsvPreview {
    rows: PreviewContact[];
    page: number;
    pages: number;
    matches: number;
    total: number;
}

export class ExportRefused extends Error {
    constructor(readonly code: 'mapping-blocked' | 'not-acknowledged' | 'empty') {
        super(code);
    }
}

interface Entry {
    summary: CsvFileSummary;
    bytes: Uint8Array;
    /** The data rows, the header excluded. */
    records: CsvRecord[];
    diagnostics: Diagnostic[];
    /** The reader's own CSV settings, once they changed one. */
    override: CsvOptions | null;
    /** Refused before being read: it holds nothing and uses none of the limits. */
    refused: boolean;
}

interface Converted {
    contacts: Contact[];
    diagnostics: Diagnostic[];
    generatedNames: number;
    perFile: Map<number, { contacts: number; skipped: number; warnings: number }>;
}

/**
 * The files of one conversion, their mappings, and the contacts they make,
 * in the order the files were added and the rows were written. Duplicates
 * are kept. Synchronous and free of the DOM, as the first tool's `Batch`:
 * the worker wraps it in messages and the tests drive it directly.
 *
 * Files whose headings are equal share one mapping (spec User Story 5);
 * a file without headings always has its own.
 */
export class CsvBatch {
    private readonly entries = new Map<number, Entry>();
    private readonly mappings = new Map<string, ColumnMapping[]>();
    private nextIndex = 0;
    private revision = 0;
    private cache: { key: string; converted: Converted } | null = null;

    /** Whether a file of this size can join, or the limit it would cross. */
    refusal(size: number): DiagnosticCode | null {
        const read = [...this.entries.values()].filter((entry) => !entry.refused);

        if (read.length >= LIMITS.files) {
            return 'too-many-files';
        }

        const used = read.reduce((sum, entry) => sum + entry.summary.size, 0);

        return used + size > LIMITS.bytes ? 'file-too-large' : null;
    }

    /** Records a file refused before being read, so the reader sees why. */
    refuse(name: string, size: number, code: DiagnosticCode): void {
        const index = this.nextIndex++;
        const summary = emptySummary(index, name, size);

        this.entries.set(index, { summary, bytes: new Uint8Array(), records: [], diagnostics: [{ severity: 'error', code, fileIndex: index }], override: null, refused: true });
        this.changed();
    }

    add(name: string, bytes: Uint8Array, onProgress?: (share: number, rows: number) => void): void {
        const index = this.nextIndex++;
        const entry = this.read(index, name, bytes, null, onProgress);

        this.entries.set(index, entry);
        this.ensureMapping(entry);
        this.changed();
    }

    /** Reads a file again with the reader's CSV settings. Its mapping is kept while its headings are the same. */
    configure(index: number, options: CsvOptions): void {
        const entry = this.entries.get(index);

        if (entry === undefined || entry.refused) {
            return;
        }

        const next = this.read(index, entry.summary.name, entry.bytes, options);

        this.entries.set(index, next);
        this.ensureMapping(next);
        this.prune();
        this.changed();
    }

    remove(index: number): void {
        this.entries.delete(index);
        this.prune();
        this.changed();
    }

    /**
     * The reader's mapping for one schema. Anything outside the registry, a
     * group out of range or a type a target does not take is dropped, so
     * the page cannot ask for a property that does not exist.
     */
    setMapping(mapping: Mapping): void {
        const current = this.mappings.get(mapping.schemaKey);

        if (current === undefined) {
            return;
        }

        const given = new Map(mapping.columns.map((column) => [column.column, column]));

        this.mappings.set(
            mapping.schemaKey,
            current.map((column) => {
                const next = given.get(column.column);

                return next === undefined ? column : { column: column.column, target: clean(next.target), origin: next.origin === 'manual' ? 'manual' : 'automatic' };
            }),
        );
        this.changed();
    }

    /** Runs the automatic mapping again: over the columns not chosen by hand, or over all of them (a reset). */
    suggest(schemaKey: string, keepManual: boolean): void {
        const current = this.mappings.get(schemaKey);
        const entry = this.entryFor(schemaKey);

        if (current === undefined || entry === undefined) {
            return;
        }

        this.mappings.set(schemaKey, suggestMapping(entry.summary.columns, entry.summary.options.hasHeader, keepManual ? current : []));
        this.changed();
    }

    summary(options: VCardOptions): CsvBatchSummary {
        const converted = this.convert(options);
        const entries = [...this.entries.values()];
        const files = entries.map((entry) => ({ ...entry.summary, ...(converted.perFile.get(entry.summary.index) ?? { contacts: 0, skipped: 0, warnings: 0 }) }));
        const mappings = [...this.mappings.entries()].map(([schemaKey, columns]) => ({ schemaKey, columns }));
        const problems = mappings.flatMap((mapping) => validateMapping(mapping.columns).map((problem) => ({ ...problem, schemaKey: mapping.schemaKey })));
        const unmapped = this.unmapped();
        const diagnostics = [...entries.flatMap((entry) => entry.diagnostics), ...converted.diagnostics];
        const counts: Partial<Record<DiagnosticCode, number>> = {};

        for (const diagnostic of diagnostics) {
            counts[diagnostic.code] = (counts[diagnostic.code] ?? 0) + 1;
        }

        const rows = entries.reduce((sum, entry) => sum + entry.records.length, 0);
        const skipped = files.reduce((sum, file) => sum + file.skipped, 0);

        return {
            files,
            mappings,
            problems,
            unmapped,
            rows,
            eligible: converted.contacts.length,
            skipped,
            warnings: diagnostics.filter((diagnostic) => diagnostic.severity === 'warning').length,
            generatedNames: converted.generatedNames,
            needsAcknowledgement: unmapped.length > 0 || diagnostics.some((diagnostic) => LOSSES.has(diagnostic.code)),
            counts,
            diagnostics: diagnostics.slice(0, DIAGNOSTICS_SHOWN),
            diagnosticsTotal: diagnostics.length,
        };
    }

    /** One page of the contacts as the file will hold them, filtered by the search, which changes nothing else. */
    preview(options: VCardOptions, page: number, query: string): CsvPreview {
        const all = this.convert(options).contacts;
        const positions: number[] = [];

        all.forEach((contact, i) => {
            if (matches(contact, query)) {
                positions.push(i);
            }
        });

        const pages = Math.max(1, Math.ceil(positions.length / PAGE_SIZE));
        const shown = Math.max(0, Math.min(Math.floor(page), pages - 1));

        return {
            rows: positions.slice(shown * PAGE_SIZE, shown * PAGE_SIZE + PAGE_SIZE).map((i) => previewContact(all[i] as Contact, i + 1)),
            page: shown,
            pages,
            matches: positions.length,
            total: all.length,
        };
    }

    /** The vCard file, refused while the mapping is blocked, empty, or a loss has not been accepted. */
    export(options: VCardOptions, acknowledged: boolean): { bytes: Uint8Array; filename: string; contacts: number } {
        const summary = this.summary(options);

        if (summary.problems.length > 0) {
            throw new ExportRefused('mapping-blocked');
        }

        if (summary.eligible === 0) {
            throw new ExportRefused('empty');
        }

        if (summary.needsAcknowledgement && !acknowledged) {
            throw new ExportRefused('not-acknowledged');
        }

        const contacts = this.convert(options).contacts;

        return { bytes: serializeBatch(contacts, options.version), filename: 'contacts.vcf', contacts: contacts.length };
    }

    private read(index: number, name: string, bytes: Uint8Array, override: CsvOptions | null, onProgress?: (share: number, rows: number) => void): Entry {
        const summary = emptySummary(index, name, bytes.byteLength);
        const diagnostics: Diagnostic[] = [];
        const fail = (code: DiagnosticCode, recordIndex?: number): Entry => {
            diagnostics.push({ severity: 'error', code, fileIndex: index, ...(recordIndex === undefined ? {} : { recordIndex }) });

            return { summary, bytes, records: [], diagnostics, override, refused: false };
        };

        const kind = binaryKind(bytes);

        if (kind !== null) {
            return fail(kind === 'spreadsheet' ? 'file-spreadsheet' : 'file-not-csv');
        }

        const decoded = decodeCsv(bytes, override?.encoding);

        if (!looksLikeText(decoded.text)) {
            return fail('file-not-csv');
        }

        for (const code of decoded.warnings) {
            diagnostics.push({ severity: 'warning', code, fileIndex: index });
        }

        onProgress?.(0.3, 0);

        const detected = detectDelimiter(decoded.text, delimiterHint(name));
        const options: CsvOptions = override ?? { delimiter: detected.delimiter, encoding: decoded.encoding, hasHeader: true };

        summary.detected = { delimiter: detected.delimiter, encoding: decoded.encoding, hasHeader: true };
        summary.options = options;

        if (override === null && !detected.certain) {
            diagnostics.push({ severity: 'warning', code: 'delimiter-uncertain', fileIndex: index });
        }

        const room = Math.max(0, LIMITS.contacts - this.rowsExcept(index));
        const read = readCsv(decoded.text, options.delimiter, room + (options.hasHeader ? 1 : 0));

        if (read.unterminated !== null) {
            return fail('csv-unterminated-quote', read.unterminated.recordIndex);
        }

        const [first, ...rest] = read.records;

        if (first === undefined) {
            return fail('file-not-csv');
        }

        const header = options.hasHeader ? first.cells : null;
        const records = options.hasHeader ? rest : read.records;
        const width = header?.length ?? records.reduce((widest, record) => Math.max(widest, record.cells.length), 0);

        if (width > LIMITS.columns) {
            return fail('too-many-columns');
        }

        if (read.truncated) {
            diagnostics.push({ severity: 'error', code: 'too-many-rows', fileIndex: index });
        }

        for (const recordIndex of read.malformed) {
            diagnostics.push({ severity: 'warning', code: 'csv-quote-malformed', fileIndex: index, recordIndex });
        }

        // A file without a header has as many columns as its widest row, so no row is too wide or too short.
        if (header !== null) {
            for (const record of records) {
                if (record.cells.length !== width) {
                    const code = record.cells.length > width ? 'row-too-wide' : 'row-too-short';
                    diagnostics.push({ severity: 'warning', code, fileIndex: index, recordIndex: record.recordIndex });
                }
            }
        }

        const columns: CsvColumn[] = Array.from({ length: width }, (_, i) => ({ index: i, heading: header?.[i]?.trim() ?? '' }));

        summary.failed = false;
        summary.rows = records.length;
        summary.blank = read.blank;
        summary.columns = columns;
        summary.schemaKey = header === null ? `file:${index}` : `headings:${JSON.stringify(columns.map((column) => column.heading))}`;
        summary.sample = read.records.slice(0, SAMPLE_ROWS + (header === null ? 0 : 1)).map((record) => record.cells.map((cell) => shorten(cell)));
        summary.examples = columns.map((column) => {
            const found = records.slice(0, EXAMPLE_ROWS).find((record) => unguardCell(record.cells[column.index] ?? '').trim() !== '');

            return found === undefined ? '' : shorten(unguardCell(found.cells[column.index] ?? '').trim());
        });

        onProgress?.(1, records.length);

        return { summary, bytes, records, diagnostics, override, refused: false };
    }

    private rowsExcept(index: number): number {
        return [...this.entries.values()].filter((entry) => entry.summary.index !== index).reduce((sum, entry) => sum + entry.records.length, 0);
    }

    private ensureMapping(entry: Entry): void {
        if (!entry.summary.failed && !this.mappings.has(entry.summary.schemaKey)) {
            this.mappings.set(entry.summary.schemaKey, suggestMapping(entry.summary.columns, entry.summary.options.hasHeader));
        }
    }

    /** Forgets the mappings no file uses any more. */
    private prune(): void {
        const used = new Set([...this.entries.values()].filter((entry) => !entry.summary.failed).map((entry) => entry.summary.schemaKey));

        for (const key of [...this.mappings.keys()]) {
            if (!used.has(key)) {
                this.mappings.delete(key);
            }
        }
    }

    private entryFor(schemaKey: string): Entry | undefined {
        return [...this.entries.values()].find((entry) => !entry.summary.failed && entry.summary.schemaKey === schemaKey);
    }

    private changed(): void {
        this.revision++;
        this.cache = null;
    }

    private unmapped(): UnmappedColumn[] {
        const result: UnmappedColumn[] = [];

        for (const [schemaKey, columns] of this.mappings) {
            const entries = [...this.entries.values()].filter((entry) => !entry.summary.failed && entry.summary.schemaKey === schemaKey);

            for (const mapping of columns) {
                if (mapping.target !== null) {
                    continue;
                }

                const rows = entries.reduce(
                    (sum, entry) => sum + entry.records.filter((record) => (record.cells[mapping.column] ?? '').trim() !== '').length,
                    0,
                );

                if (rows > 0) {
                    result.push({ schemaKey, column: mapping.column, rows });
                }
            }
        }

        return result;
    }

    /** Every row of every file turned into contacts, once per set of options and state of the batch. */
    private convert(options: VCardOptions): Converted {
        const key = `${this.revision}|${options.version}|${options.dateFormat}|${options.nameFallback}`;

        if (this.cache?.key === key) {
            return this.cache.converted;
        }

        const converted: Converted = { contacts: [], diagnostics: [], generatedNames: 0, perFile: new Map() };

        for (const entry of this.entries.values()) {
            const mapping = this.mappings.get(entry.summary.schemaKey);
            const counts = { contacts: 0, skipped: 0, warnings: entry.diagnostics.filter((diagnostic) => diagnostic.severity === 'warning').length };

            converted.perFile.set(entry.summary.index, counts);

            if (entry.summary.failed || mapping === undefined) {
                continue;
            }

            for (const record of entry.records) {
                const row = mapRow(record, mapping, options, entry.summary.index);

                converted.diagnostics.push(...row.diagnostics);
                counts.warnings += row.diagnostics.filter((diagnostic) => diagnostic.code !== 'row-no-identity').length;

                if (row.contact === null) {
                    counts.skipped++;
                } else {
                    converted.contacts.push(row.contact);
                    counts.contacts++;

                    if (row.generatedName) {
                        converted.generatedNames++;
                    }
                }
            }
        }

        this.cache = { key, converted };

        return converted;
    }
}

function emptySummary(index: number, name: string, size: number): CsvFileSummary {
    const options: CsvOptions = { delimiter: ',', encoding: 'utf-8', hasHeader: true };

    return {
        index,
        name,
        size,
        failed: true,
        options,
        detected: options,
        rows: 0,
        blank: 0,
        contacts: 0,
        skipped: 0,
        warnings: 0,
        columns: [],
        schemaKey: `file:${index}`,
        sample: [],
        examples: [],
    };
}

function shorten(text: string): string {
    const flat = text.replace(/\s+/g, ' ');
    const characters = [...flat];

    return characters.length > EXAMPLE_LENGTH ? `${characters.slice(0, EXAMPLE_LENGTH - 1).join('')}…` : flat;
}

/** A target from the page, kept only if the registry knows it. */
function clean(target: unknown): MappingTarget | 'ignore' | null {
    if (target === 'ignore') {
        return 'ignore';
    }

    if (typeof target !== 'object' || target === null) {
        return null;
    }

    const { key, group, fixedType } = target as { key?: unknown; group?: unknown; fixedType?: unknown };

    if (typeof key !== 'string' || !(TARGET_KEYS as readonly string[]).includes(key)) {
        return null;
    }

    const result: MappingTarget = { key: key as TargetKey };
    const kind = TARGETS[result.key].group;

    if (kind !== undefined) {
        result.group = typeof group === 'number' && Number.isInteger(group) && group >= 1 && group <= MAX_GROUP ? group : 1;

        if (acceptsFixedType(result) && typeof fixedType === 'string' && (FIXED_TYPES[kind] as readonly string[]).includes(fixedType)) {
            result.fixedType = fixedType as FixedType;
        }
    }

    return result;
}

/** What the preview shows of a contact: everything its card will hold, as text. */
function previewContact(contact: Contact, position: number): PreviewContact {
    const details: [TargetKey, string][] = [];
    const add = (key: TargetKey, value: string | undefined) => {
        if (value !== undefined && value !== '') {
            details.push([key, value]);
        }
    };
    const typed = (value: string, types: string) => (types === '' ? value : `${value} (${types})`);
    const { name } = contact;

    add('fullName', name.formatted);
    add('namePrefix', name.prefix);
    add('givenName', name.given);
    add('additionalName', name.additional);
    add('familyName', name.family);
    add('nameSuffix', name.suffix);
    contact.nicknames.forEach((nickname) => add('nickname', nickname));
    contact.emails.forEach((email) => add('email', typed(email.value, typeCell(email))));
    contact.phones.forEach((phone) => add('phone', typed(phone.value, typeCell(phone))));
    contact.addresses.forEach((address) => {
        const { poBox, extended, street, locality, region, postalCode, country } = address.value;
        const text = [poBox, extended, street, locality, region, postalCode, country].filter((part) => part !== undefined && part !== '').join(', ');
        add('addressStreet', typed(text, typeCell(address)));
    });
    contact.urls.forEach((url) => add('url', typed(url.value, typeCell(url))));
    add('company', contact.organization[0]);
    add('department', contact.organization[1]);
    contact.titles.forEach((title) => add('title', title));
    contact.roles.forEach((role) => add('role', role));
    add('birthday', contact.birthday === undefined ? undefined : isoDate(contact.birthday));
    add('anniversary', contact.anniversary === undefined ? undefined : isoDate(contact.anniversary));
    contact.notes.forEach((note) => add('note', note));
    contact.categories.forEach((category) => add('category', category));
    add('uid', contact.uid);

    return {
        position,
        fileIndex: contact.source.fileIndex,
        recordIndex: contact.source.recordIndex,
        name: name.formatted ?? '',
        emails: contact.emails.map((email) => email.value),
        phones: contact.phones.map((phone) => phone.value),
        company: contact.organization[0] ?? '',
        birthday: contact.birthday === undefined ? '' : isoDate(contact.birthday),
        details,
    };
}
