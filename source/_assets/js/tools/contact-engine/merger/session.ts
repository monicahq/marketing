import type { IndexEntry } from '../viewer/query';
import { type AddProgress, ViewerSession } from '../viewer/session';
import type { ViewerRecord, ViewerSource } from '../viewer/types';
import { leftOutCode } from './plan';
import type { MergeLoss, MergeSource, RecordIssue } from './types';

/** Issues listed per file in its Details; the count says how many more there are. */
const ISSUES_LISTED = 50;

/**
 * The merger's files: the viewer's session, which reads them (research.md
 * R1), and the order the reader puts them in (R3). Nothing here is ever
 * keyed by a name, an email or a UID, so duplicates stay duplicates.
 */
export class MergeSession {
    private readonly viewer = new ViewerSession();
    private order: number[] = [];
    private grouped: Map<number, IndexEntry[]> | null = null;
    private readonly ascii = new Map<number, boolean>();
    /** Losses per file and target, worked out once: the plan asks again on every change. */
    readonly losses = new Map<string, MergeLoss[]>();

    refusal(sizes: readonly number[]) {
        return this.viewer.refusal(sizes);
    }

    async add(name: string, bytes: Uint8Array, onProgress?: (progress: AddProgress) => void, cancelled?: () => boolean): Promise<ViewerSource | null> {
        const source = await this.viewer.add(name, bytes, onProgress, cancelled);

        if (source !== null) {
            this.order.push(source.id);
            this.grouped = null;
        }

        return source;
    }

    unreadable(name: string): ViewerSource {
        const source = this.viewer.unreadable(name);
        this.order.push(source.id);

        return source;
    }

    remove(id: number): void {
        this.viewer.remove(id);
        this.order = this.order.filter((item) => item !== id);
        this.grouped = null;
        this.ascii.delete(id);

        for (const key of this.losses.keys()) {
            if (key.startsWith(`${id}:`)) this.losses.delete(key);
        }
    }

    clear(): void {
        this.viewer.clear();
        this.order = [];
        this.grouped = null;
        this.ascii.clear();
        this.losses.clear();
    }

    /** Takes a new order; ignored unless it names exactly the files open. */
    reorder(ids: readonly number[]): boolean {
        const same = ids.length === this.order.length && new Set(ids).size === ids.length && ids.every((id) => this.order.includes(id));

        if (same) {
            this.order = [...ids];
        }

        return same;
    }

    /** The files in the reader's order. */
    sources(): ViewerSource[] {
        const byId = new Map(this.viewer.sources().map((source) => [source.id, source]));

        return this.order.flatMap((id) => byId.get(id) ?? []);
    }

    /** A file's records, in the order they are written in it. */
    entries(sourceId: number): IndexEntry[] {
        if (this.grouped === null) {
            this.grouped = new Map();

            for (const entry of this.viewer.index()) {
                const list = this.grouped.get(entry.record.sourceId) ?? [];
                list.push(entry);
                this.grouped.set(entry.record.sourceId, list);
            }
        }

        return this.grouped.get(sourceId) ?? [];
    }

    /** Every record, files in the reader's order: the order of the output and of the preview. */
    ordered(): IndexEntry[] {
        return this.order.flatMap((id) => this.entries(id));
    }

    raw(record: ViewerRecord): string {
        return this.viewer.raw(record);
    }

    /**
     * Whether a file holds nothing but ASCII, which reads the same in UTF-8
     * and every single-byte encoding, so it can join a file in any of them
     * (research.md R5). UTF-16 never can.
     */
    isAscii(source: ViewerSource): boolean {
        if (source.encoding.startsWith('utf-16')) {
            return false;
        }

        let ascii = this.ascii.get(source.id);

        if (ascii === undefined) {
            ascii = this.entries(source.id).every((entry) => !/[^\x00-\x7f]/.test(this.raw(entry.record)));
            this.ascii.set(source.id, ascii);
        }

        return ascii;
    }

    /** The files with what the merge makes of each, for the file list and its Details. */
    summaries(): MergeSource[] {
        return this.sources().map((source) => {
            const issues: RecordIssue[] = [];
            let included = 0;
            let leftOut = 0;
            let withWarnings = 0;

            for (const { record } of this.entries(source.id)) {
                const code = leftOutCode(record);

                if (code !== null) {
                    leftOut++;
                    issues.push({ ordinal: record.ordinal, kind: 'left-out', code });
                    continue;
                }

                included++;

                if (record.diagnostics.length > 0) {
                    withWarnings++;
                    issues.push({ ordinal: record.ordinal, kind: 'warning', code: record.diagnostics[0]?.code ?? '' });
                }
            }

            return { ...source, included, leftOut, withWarnings, issues: issues.slice(0, ISSUES_LISTED), issueCount: issues.length };
        });
    }
}
