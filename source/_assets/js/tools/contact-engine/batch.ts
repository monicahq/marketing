import { row, writeCsv } from './csv';
import { decodeFile } from './decode';
import { normalizeCard } from './normalize';
import { buildSchema } from './schema';
import { matches } from './search';
import { splitCards } from './split';
import { LIMITS, type Contact, type Diagnostic, type DiagnosticCode, type ExportOptions, type FileSummary } from './types';

/** How many diagnostics a summary carries; the total is always given. */
const DIAGNOSTICS_SHOWN = 500;

export const PAGE_SIZE = 20;

export interface BatchSummary {
    files: FileSummary[];
    contacts: number;
    skipped: number;
    warnings: number;
    diagnostics: Diagnostic[];
    diagnosticsTotal: number;
}

export interface Preview {
    headers: string[];
    rows: string[][];
    /** 1-based positions of the rows in the whole export. */
    rowNumbers: number[];
    /** The page shown, 0-based: the one asked for, or the last one when that is past the end. */
    page: number;
    pages: number;
    matches: number;
    total: number;
    columnCount: number;
    /** Contacts losing at least one value in this format. */
    presetDropped: number;
}

export interface Export {
    bytes: Uint8Array;
    filename: string;
    rows: number;
    columns: number;
}

interface Entry {
    summary: FileSummary;
    contacts: Contact[];
    diagnostics: Diagnostic[];
    /** Refused before being read: it holds nothing and uses none of the limits. */
    refused: boolean;
}

/**
 * The files of one conversion and every contact read from them, in the order
 * the files were added and the cards were written. Duplicates are kept.
 *
 * Everything here is synchronous and free of the DOM, so the worker only
 * wraps it in messages and the unit tests drive it directly.
 */
export class Batch {
    private readonly entries = new Map<number, Entry>();
    private nextIndex = 0;
    private all: Contact[] | null = null;

    /** Whether a file of this size can join, or the limit it would cross. */
    refusal(size: number): DiagnosticCode | null {
        const read = [...this.entries.values()].filter((entry) => !entry.refused);

        if (read.length >= LIMITS.files) {
            return 'too-many-files';
        }

        const used = read.reduce((sum, entry) => sum + entry.summary.size, 0);

        return used + size > LIMITS.bytes ? 'file-too-large' : null;
    }

    /** Records a file that was refused before being read, so the reader sees why. */
    refuse(name: string, size: number, code: DiagnosticCode): FileSummary {
        const index = this.nextIndex++;
        const summary: FileSummary = { index, name, size, versions: [], contacts: 0, skipped: 0, warnings: 0, failed: true, encoding: '' };

        this.entries.set(index, { summary, contacts: [], diagnostics: [{ severity: 'error', code, fileIndex: index }], refused: true });
        this.all = null;

        return summary;
    }

    /**
     * Reads one file. `onProgress` receives the share of the file read so
     * far, from 0 to 1, and the contacts found in it so far.
     */
    add(name: string, bytes: Uint8Array, onProgress?: (share: number, contacts: number) => void): FileSummary {
        const index = this.nextIndex++;
        const diagnostics: Diagnostic[] = [];
        const contacts: Contact[] = [];
        const decoded = decodeFile(bytes);

        for (const code of decoded.warnings) {
            diagnostics.push({ severity: 'warning', code, fileIndex: index });
        }

        const split = splitCards(decoded.text, (characters) => onProgress?.((characters / Math.max(decoded.text.length, 1)) * 0.5, 0));
        let room = LIMITS.contacts - this.count();
        const versions: string[] = [];

        if (!split.found) {
            diagnostics.push({ severity: 'error', code: 'file-not-vcard', fileIndex: index });
        }

        for (const card of split.cards) {
            if (room <= 0) {
                diagnostics.push({ severity: 'error', code: 'too-many-contacts', fileIndex: index, recordIndex: card.recordIndex });
                break;
            }

            const result = normalizeCard(card, index, decoded.encoding);
            diagnostics.push(...result.diagnostics);

            if (result.contact !== null) {
                contacts.push(result.contact);
                room--;

                // Only what the files state: a card with no VERSION adds none.
                if (card.version !== undefined && !versions.includes(card.version)) {
                    versions.push(card.version);
                }
            }

            if (card.recordIndex % 500 === 0) {
                onProgress?.(0.5 + (card.recordIndex / split.cards.length) * 0.5, contacts.length);
            }
        }

        onProgress?.(1, contacts.length);

        const summary: FileSummary = {
            index,
            name,
            size: bytes.byteLength,
            versions,
            contacts: contacts.length,
            skipped: diagnostics.filter((d) => d.severity === 'error' && d.recordIndex !== undefined).length,
            warnings: diagnostics.filter((d) => d.severity === 'warning').length,
            failed: contacts.length === 0,
            encoding: decoded.encoding,
        };

        this.entries.set(index, { summary, contacts, diagnostics, refused: false });
        this.all = null;

        return summary;
    }

    remove(index: number): void {
        this.entries.delete(index);
        this.all = null;
    }

    count(): number {
        return [...this.entries.values()].reduce((sum, entry) => sum + entry.contacts.length, 0);
    }

    contacts(): Contact[] {
        this.all ??= [...this.entries.values()].flatMap((entry) => entry.contacts);

        return this.all;
    }

    summary(): BatchSummary {
        const entries = [...this.entries.values()];
        const diagnostics = entries.flatMap((entry) => entry.diagnostics);

        return {
            files: entries.map((entry) => entry.summary),
            contacts: this.count(),
            skipped: entries.reduce((sum, entry) => sum + entry.summary.skipped, 0),
            warnings: entries.reduce((sum, entry) => sum + entry.summary.warnings, 0),
            diagnostics: diagnostics.slice(0, DIAGNOSTICS_SHOWN),
            diagnosticsTotal: diagnostics.length,
        };
    }

    /** One page of the file as it would be written, filtered by the search. */
    preview(options: ExportOptions, page: number, query: string): Preview {
        const all = this.contacts();
        const schema = buildSchema(options, all);
        const positions: number[] = [];

        all.forEach((contact, i) => {
            if (matches(contact, query)) {
                positions.push(i);
            }
        });

        const pages = Math.max(1, Math.ceil(positions.length / PAGE_SIZE));
        const shownPage = Math.max(0, Math.min(Math.floor(page), pages - 1));
        const start = shownPage * PAGE_SIZE;
        const shown = positions.slice(start, start + PAGE_SIZE);

        return {
            headers: schema.columns.map((column) => column.header),
            rows: shown.map((i) => row(schema.columns, all[i] as Contact)),
            rowNumbers: shown.map((i) => i + 1),
            page: shownPage,
            pages,
            matches: positions.length,
            total: all.length,
            columnCount: schema.columns.length,
            presetDropped: options.profile === 'standard' ? 0 : all.filter((contact) => schema.drops(contact)).length,
        };
    }

    export(options: ExportOptions): Export {
        const all = this.contacts();
        const schema = buildSchema(options, all);

        return { bytes: writeCsv(schema, all), filename: schema.filename, rows: all.length, columns: schema.columns.length };
    }
}
