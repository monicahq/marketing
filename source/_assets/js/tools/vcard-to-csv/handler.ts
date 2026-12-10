import { Batch } from '../contact-engine/batch';
import { TooManyColumns } from '../contact-engine/schema';
import type { Reply, Request } from './protocol';

export type Post = (reply: Reply, transfer?: Transferable[]) => void;

/**
 * Answers the page's requests. Kept apart from worker.ts, which only wires it
 * to the worker's messages, so the unit tests can drive it with no worker.
 *
 * It holds the batch, the only copy of the contacts: nothing is stored
 * anywhere else, and the page ends it all by terminating the worker. It calls
 * no network API.
 */
export function createHandler(post: Post): (request: Request) => Promise<void> {
    const batch = new Batch();

    return async (request) => {
        try {
            switch (request.type) {
                case 'add': {
                    for (const [position, file] of request.files.entries()) {
                        const refusal = batch.refusal(file.size);

                        if (refusal !== null) {
                            batch.refuse(file.name, file.size, refusal);
                            continue;
                        }

                        let bytes: Uint8Array;

                        // A folder dropped as a file, or a file deleted since it
                        // was chosen, cannot be read: it fails on its own and
                        // the other files of the request are still read.
                        try {
                            bytes = new Uint8Array(await file.arrayBuffer());
                        } catch {
                            batch.refuse(file.name, 0, 'file-not-vcard');
                            continue;
                        }

                        batch.add(file.name, bytes, (share, contacts) =>
                            post({ type: 'progress', id: request.id, file: position, files: request.files.length, share, contacts }),
                        );
                    }

                    post({ type: 'summary', id: request.id, summary: batch.summary() });
                    break;
                }

                case 'remove':
                    batch.remove(request.fileIndex);
                    post({ type: 'summary', id: request.id, summary: batch.summary() });
                    break;

                case 'preview':
                    post({ type: 'preview', id: request.id, preview: batch.preview(request.options, request.page, request.query) });
                    break;

                case 'export': {
                    const file = batch.export(request.options);
                    const bytes = file.bytes.buffer.slice(file.bytes.byteOffset, file.bytes.byteOffset + file.bytes.byteLength) as ArrayBuffer;

                    post({ type: 'export', id: request.id, bytes, filename: file.filename, rows: file.rows, columns: file.columns }, [bytes]);
                    break;
                }
            }
        } catch (error) {
            if (error instanceof TooManyColumns) {
                post({ type: 'error', id: request.id, code: 'too-many-columns', columns: error.count });
            } else {
                post({ type: 'error', id: request.id, code: error instanceof RangeError ? 'out-of-memory' : 'internal' });
            }
        }
    };
}
