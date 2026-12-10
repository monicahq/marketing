import type { ListRow, PhotoFormat, RecordDetail, Totals, ViewerQuery, ViewerSource } from '../contact-engine/viewer/types';

/**
 * The messages between the viewer's page and its worker
 * (specs/010-vcard-viewer/contracts/worker-protocol.md). Every request
 * carries an id and every reply repeats it, so the page drops a reply to a
 * request it has since replaced.
 */
export type Request =
    | { type: 'add'; id: number; files: File[] }
    | { type: 'cancel'; id: number; of: number }
    | { type: 'remove'; id: number; sourceId: number }
    | { type: 'clear'; id: number }
    | { type: 'query'; id: number; query: ViewerQuery; selected: string | null; locale: string }
    | { type: 'detail'; id: number; recordId: string }
    | { type: 'raw'; id: number; recordId: string }
    | { type: 'photos'; id: number; recordIds: string[] };

export type Reply =
    | { type: 'progress'; id: number; file: number; files: number; share: number; records: number }
    | { type: 'summary'; id: number; sources: ViewerSource[]; totals: Totals; refused?: 'too-many-files' | 'file-too-large'; cancelled?: boolean }
    | { type: 'list'; id: number; rows: ListRow[]; count: number; total: number; filterCounts: Record<string, number>; selected: string | null }
    | { type: 'detail'; id: number; detail: RecordDetail | null }
    | { type: 'raw'; id: number; recordId: string; text: string }
    | { type: 'photo'; id: number; recordId: string; bytes: ArrayBuffer; format: PhotoFormat }
    | { type: 'error'; id: number; code: 'out-of-memory' | 'internal' };
