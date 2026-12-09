import type { BatchSummary, Preview } from '../contact-engine/batch';
import type { ExportOptions } from '../contact-engine/types';

/**
 * The messages between the page and the worker
 * (specs/008-vcard-to-csv/contracts/worker-protocol.md). Every request
 * carries an id and every reply repeats it, so the page can drop a reply to a
 * request it has since replaced: a preview for settings the reader already
 * changed, say.
 */
export type Request =
    | { type: 'add'; id: number; files: File[] }
    | { type: 'remove'; id: number; fileIndex: number }
    | { type: 'preview'; id: number; options: ExportOptions; page: number; query: string }
    | { type: 'export'; id: number; options: ExportOptions };

export type Reply =
    | { type: 'progress'; id: number; file: number; files: number; share: number; contacts: number }
    | { type: 'summary'; id: number; summary: BatchSummary }
    | { type: 'preview'; id: number; preview: Preview }
    | { type: 'export'; id: number; bytes: ArrayBuffer; filename: string; rows: number; columns: number }
    | { type: 'error'; id: number; code: WorkerErrorCode; columns?: number };

export type WorkerErrorCode = 'too-many-columns' | 'out-of-memory' | 'internal';
