import { decodeFile } from '../decode';
import { bomLength, byteOffsets } from '../ranges';
import { splitCards } from '../split';
import { LIMITS, type Diagnostic, type DiagnosticCode } from '../types';
import { indexRecord, type IndexEntry } from './query';
import { issueCount, viewerRecord } from './record';
import type { Totals, ViewerRecord, ViewerSource } from './types';

/** Cards read between two pauses, so a cancel or a query is heard while a large file is read (R9). */
const STEP = 500;

interface Entry {
    source: ViewerSource;
    text: string;
    records: ViewerRecord[];
    index: IndexEntry[];
}

export interface AddProgress {
    /** Share of the file read, from 0 to 1. */
    share: number;
    records: number;
}

/**
 * The files open in the viewer and every record read from them, in the
 * order the files were added and the cards were written. Duplicates stay
 * duplicates. Each file's text is kept once, and a record's raw view is a
 * slice of it.
 */
export class ViewerSession {
    private readonly entries = new Map<number, Entry>();
    private nextId = 1;
    private all: IndexEntry[] | null = null;

    /**
     * Whether files of these sizes can be added, or the limit they would
     * cross. Checked on the whole request before any file is read: past a
     * limit, nothing is added (the design's "Nothing was added").
     */
    refusal(sizes: readonly number[]): Extract<DiagnosticCode, 'too-many-files' | 'file-too-large'> | null {
        const open = [...this.entries.values()];

        if (open.length + sizes.length > LIMITS.files) {
            return 'too-many-files';
        }

        const used = open.reduce((sum, entry) => sum + entry.source.size, 0);

        return used + sizes.reduce((sum, size) => sum + size, 0) > LIMITS.bytes ? 'file-too-large' : null;
    }

    /**
     * Reads one file, pausing every STEP cards. Returns null, and keeps
     * nothing of the file, when `cancelled` says so at one of those pauses.
     */
    async add(name: string, bytes: Uint8Array, onProgress?: (progress: AddProgress) => void, cancelled: () => boolean = () => false): Promise<ViewerSource | null> {
        const id = this.nextId++;
        const diagnostics: Diagnostic[] = [];
        const decoded = decodeFile(bytes);

        for (const code of decoded.warnings) {
            diagnostics.push({ severity: 'warning', code, fileIndex: id });
        }

        const split = splitCards(decoded.text, (characters) => onProgress?.({ share: (characters / Math.max(decoded.text.length, 1)) * 0.4, records: 0 }), { ranges: true, binary: 'keep' });
        const positions = split.cards.flatMap((card) => [card.range?.start ?? 0, card.range?.end ?? 0]);
        const offsets = byteOffsets(decoded.text, decoded.encoding, bomLength(bytes, decoded.encoding), positions);

        if (offsets === null && split.cards.length > 0) {
            diagnostics.push({ severity: 'info', code: 'range-unreliable', fileIndex: id });
        }

        const room = LIMITS.contacts - this.count();
        const records: ViewerRecord[] = [];
        const index: IndexEntry[] = [];

        for (const [i, card] of split.cards.entries()) {
            if (records.length >= room) {
                diagnostics.push({ severity: 'error', code: 'too-many-contacts', fileIndex: id, recordIndex: card.recordIndex });
                break;
            }

            const start = offsets?.[i * 2];
            const end = offsets?.[i * 2 + 1];
            const record = viewerRecord(card, id, decoded.encoding, start === undefined || end === undefined ? null : { start, end });

            records.push(record);
            index.push(indexRecord(record, name));

            if ((i + 1) % STEP === 0) {
                onProgress?.({ share: 0.4 + ((i + 1) / split.cards.length) * 0.6, records: records.length });
                await pause();

                if (cancelled()) {
                    return null;
                }
            }
        }

        if (cancelled()) {
            return null;
        }

        onProgress?.({ share: 1, records: records.length });

        const readable = records.filter((record) => record.contact !== null);
        const versions: string[] = [];

        for (const record of readable) {
            if (record.version !== null && !versions.includes(record.version)) {
                versions.push(record.version);
            }
        }

        const source: ViewerSource = {
            id,
            name,
            size: bytes.byteLength,
            encoding: decoded.encoding,
            versions,
            records: records.length,
            readable: readable.length,
            unreadable: records.length - readable.length,
            withIssues: readable.filter((record) => issueCount(record) > 0).length,
            failed: records.length === 0,
            diagnostics,
        };

        if (!split.found) {
            source.failure = 'file-not-vcard';
        } else if (records.length === 0 && room <= 0) {
            source.failure = 'too-many-contacts';
        }

        this.entries.set(id, { source, text: decoded.text, records, index });
        this.all = null;

        return source;
    }

    /** A file that could not even be opened (a folder, a file deleted since it was chosen). */
    unreadable(name: string): ViewerSource {
        const id = this.nextId++;
        const source: ViewerSource = { id, name, size: 0, encoding: '', versions: [], records: 0, readable: 0, unreadable: 0, withIssues: 0, failed: true, failure: 'file-not-vcard', diagnostics: [] };

        this.entries.set(id, { source, text: '', records: [], index: [] });
        this.all = null;

        return source;
    }

    remove(id: number): void {
        this.entries.delete(id);
        this.all = null;
    }

    clear(): void {
        this.entries.clear();
        this.all = null;
    }

    count(): number {
        return [...this.entries.values()].reduce((sum, entry) => sum + entry.records.length, 0);
    }

    sources(): ViewerSource[] {
        return [...this.entries.values()].map((entry) => entry.source);
    }

    totals(): Totals {
        const sources = this.sources();

        return {
            records: sources.reduce((sum, source) => sum + source.records, 0),
            readable: sources.reduce((sum, source) => sum + source.readable, 0),
            unreadable: sources.reduce((sum, source) => sum + source.unreadable, 0),
            withIssues: sources.reduce((sum, source) => sum + source.withIssues, 0),
        };
    }

    /** Every record's index entry, files in the order added, cards in file order. */
    index(): IndexEntry[] {
        this.all ??= [...this.entries.values()].flatMap((entry) => entry.index);

        return this.all;
    }

    entry(id: string): IndexEntry | undefined {
        const [sourceId, ordinal] = id.split(':').map(Number);
        const entry = this.entries.get(sourceId ?? -1);

        return entry?.index.find((item) => item.record.ordinal === ordinal);
    }

    /** The record's text exactly as it is in the decoded file. */
    raw(record: ViewerRecord): string {
        return this.entries.get(record.sourceId)?.text.slice(record.textRange.start, record.textRange.end) ?? '';
    }
}

function pause(): Promise<void> {
    return new Promise((resolve) => setTimeout(resolve, 0));
}
