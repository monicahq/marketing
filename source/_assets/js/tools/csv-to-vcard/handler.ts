import { CsvBatch, ExportRefused } from '../contact-engine/csv-batch';
import type { Reply, Request, View } from './protocol';

export type Post = (reply: Reply, transfer?: Transferable[]) => void;

/**
 * Answers the page's requests. Kept apart from worker.ts, which only wires it
 * to the worker's messages, so the unit tests can drive it with no worker.
 *
 * It holds the batch, the only copy of the files and the contacts: nothing is
 * stored anywhere else, and the page ends it all by terminating the worker.
 * It calls no network API.
 */
export function createHandler(post: Post): (request: Request) => Promise<void> {
    const batch = new CsvBatch();
    const state = (id: number, view: View) =>
        post({ type: 'state', id, summary: batch.summary(view.options), preview: batch.preview(view.options, view.page, view.query) });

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

                        // A folder dropped as a file, or a file deleted since it was
                        // chosen, fails on its own; the other files are still read.
                        try {
                            bytes = new Uint8Array(await file.arrayBuffer());
                        } catch {
                            batch.refuse(file.name, 0, 'file-not-csv');
                            continue;
                        }

                        batch.add(file.name, bytes, (share, rows) =>
                            post({ type: 'progress', id: request.id, file: position, files: request.files.length, share, rows }),
                        );
                    }

                    state(request.id, request.view);
                    break;
                }

                case 'remove':
                    batch.remove(request.fileIndex);
                    state(request.id, request.view);
                    break;

                case 'configure':
                    batch.configure(request.fileIndex, request.csv);
                    state(request.id, request.view);
                    break;

                case 'map':
                    batch.setMapping(request.mapping);
                    state(request.id, request.view);
                    break;

                case 'suggest':
                    batch.suggest(request.schemaKey, request.keepManual);
                    state(request.id, request.view);
                    break;

                case 'view':
                    state(request.id, request.view);
                    break;

                case 'export': {
                    const file = batch.export(request.options, request.acknowledged);
                    const bytes = file.bytes.buffer.slice(file.bytes.byteOffset, file.bytes.byteOffset + file.bytes.byteLength) as ArrayBuffer;

                    post({ type: 'export', id: request.id, bytes, filename: file.filename, contacts: file.contacts }, [bytes]);
                    break;
                }
            }
        } catch (error) {
            if (error instanceof ExportRefused) {
                post({ type: 'error', id: request.id, code: error.code });
            } else {
                post({ type: 'error', id: request.id, code: error instanceof RangeError ? 'out-of-memory' : 'internal' });
            }
        }
    };
}
