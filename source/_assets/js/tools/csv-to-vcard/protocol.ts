import type { CsvBatchSummary, CsvPreview } from '../contact-engine/csv-batch';
import type { CsvOptions, Mapping, VCardOptions } from '../contact-engine/types';

/**
 * The messages between the page and the CSV to vCard worker
 * (specs/009-csv-to-vcard/contracts/worker-protocol.md). Every request
 * carries an id and every reply repeats it, so the page drops a reply to a
 * request it has since replaced. Every request but `export` carries what the
 * page is showing (`view`), and is answered with the whole state: the
 * summary and the preview page, computed together, so they never disagree.
 */
export interface View {
    options: VCardOptions;
    page: number;
    query: string;
}

export type Request =
    | { type: 'add'; id: number; view: View; files: File[] }
    | { type: 'remove'; id: number; view: View; fileIndex: number }
    | { type: 'configure'; id: number; view: View; fileIndex: number; csv: CsvOptions }
    | { type: 'map'; id: number; view: View; mapping: Mapping }
    | { type: 'suggest'; id: number; view: View; schemaKey: string; keepManual: boolean }
    | { type: 'view'; id: number; view: View }
    | { type: 'export'; id: number; options: VCardOptions; acknowledged: boolean };

export type Reply =
    | { type: 'progress'; id: number; file: number; files: number; share: number; rows: number }
    | { type: 'state'; id: number; summary: CsvBatchSummary; preview: CsvPreview }
    | { type: 'export'; id: number; bytes: ArrayBuffer; filename: string; contacts: number }
    | { type: 'error'; id: number; code: WorkerErrorCode };

export type WorkerErrorCode = 'mapping-blocked' | 'not-acknowledged' | 'empty' | 'out-of-memory' | 'internal';
