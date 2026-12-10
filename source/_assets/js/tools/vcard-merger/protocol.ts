import type { MergeOutput, MergePlan, MergeSettings, MergeSource } from '../contact-engine/merger/types';
import type { ListRow } from '../contact-engine/viewer/types';

/**
 * The messages between the merger's page and its worker
 * (specs/011-vcard-merger/contracts/worker-protocol.md). Every request
 * carries an id and every reply repeats it, so the page drops a reply to a
 * request it has since replaced.
 */
export type Request =
    | { type: 'add'; id: number; files: File[] }
    | { type: 'cancel'; id: number; of: number }
    | { type: 'remove'; id: number; sourceId: number }
    | { type: 'clear'; id: number }
    | { type: 'order'; id: number; sourceIds: number[] }
    | { type: 'plan'; id: number; settings: MergeSettings }
    | { type: 'preview'; id: number; search: string; limit: number }
    | { type: 'build'; id: number; settings: MergeSettings };

/** A row of the preview: the viewer's, with its place in the file and whether it carries a note. */
export interface PreviewRow extends ListRow {
    position: number;
    warned: boolean;
}

export type Reply =
    | { type: 'progress'; id: number; stage: 'reading' | 'building'; file: number; files: number; share: number }
    | { type: 'sources'; id: number; sources: MergeSource[]; refused?: 'too-many-files' | 'file-too-large'; cancelled?: boolean }
    | { type: 'plan'; id: number; plan: MergePlan }
    | { type: 'rows'; id: number; rows: PreviewRow[]; matched: number; total: number }
    | { type: 'output'; id: number; output: MergeOutput }
    | { type: 'cancelled'; id: number }
    | { type: 'error'; id: number; code: 'out-of-memory' | 'build-failed' | 'internal' };
