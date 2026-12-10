import { splitCards } from '../contact-engine/split';
import { recordDetail } from '../contact-engine/viewer/detail';
import { photoBytes, pictureLine } from '../contact-engine/viewer/photo';
import { runQuery } from '../contact-engine/viewer/query';
import { ViewerSession } from '../contact-engine/viewer/session';
import type { Reply, Request } from './protocol';

export type Post = (reply: Reply, transfer?: Transferable[]) => void;

export interface Handler {
    handle: (request: Request) => Promise<void>;
    /** Heard at once, not queued behind the read it stops (research.md R9). */
    cancel: (of: number) => void;
}

/**
 * Answers the page's requests. Kept apart from worker.ts, which only wires it
 * to the worker's messages, so the unit tests can drive it with no worker.
 *
 * It holds the session, the only copy of the files' contents. It calls no
 * network API, and nothing it replies with is ever sent elsewhere.
 */
export function createHandler(post: Post): Handler {
    const session = new ViewerSession();
    const cancelled = new Set<number>();

    const summary = (id: number, extra: { refused?: 'too-many-files' | 'file-too-large'; cancelled?: boolean } = {}) =>
        post({ type: 'summary', id, sources: session.sources(), totals: session.totals(), ...extra });

    const handle = async (request: Request) => {
        try {
            switch (request.type) {
                case 'add': {
                    const refused = session.refusal(request.files.map((file) => file.size));

                    if (refused !== null) {
                        summary(request.id, { refused });
                        break;
                    }

                    const added: number[] = [];

                    for (const [position, file] of request.files.entries()) {
                        if (cancelled.has(request.id)) {
                            break;
                        }

                        let bytes: Uint8Array;

                        // A folder dropped as a file, or a file deleted since it was
                        // chosen: it fails on its own and the others are still read.
                        try {
                            bytes = new Uint8Array(await file.arrayBuffer());
                        } catch {
                            added.push(session.unreadable(file.name).id);
                            continue;
                        }

                        const source = await session.add(
                            file.name,
                            bytes,
                            (progress) => post({ type: 'progress', id: request.id, file: position, files: request.files.length, ...progress }),
                            () => cancelled.has(request.id),
                        );

                        if (source !== null) {
                            added.push(source.id);
                        }
                    }

                    // A cancelled request leaves the viewer as it found it.
                    if (cancelled.has(request.id)) {
                        added.forEach((id) => session.remove(id));
                        cancelled.delete(request.id);
                        summary(request.id, { cancelled: true });
                        break;
                    }

                    summary(request.id);
                    break;
                }

                case 'cancel':
                    break;

                case 'remove':
                    session.remove(request.sourceId);
                    summary(request.id);
                    break;

                case 'clear':
                    session.clear();
                    summary(request.id);
                    break;

                case 'query': {
                    const result = runQuery(session.index(), request.query, request.selected, request.locale);
                    post({ type: 'list', id: request.id, ...result });
                    break;
                }

                case 'detail': {
                    const entry = session.entry(request.recordId);
                    post({ type: 'detail', id: request.id, detail: entry === undefined ? null : recordDetail(entry, session.raw(entry.record)) });
                    break;
                }

                case 'raw': {
                    const entry = session.entry(request.recordId);
                    post({ type: 'raw', id: request.id, recordId: request.recordId, text: entry === undefined ? '' : session.raw(entry.record) });
                    break;
                }

                case 'photos':
                    for (const recordId of request.recordIds) {
                        const entry = session.entry(recordId);

                        if (entry?.record.photo?.kind !== 'embedded') {
                            continue;
                        }

                        // The photo is read again from the card's own text, so its
                        // base64 is never kept twice.
                        const card = splitCards(session.raw(entry.record), undefined, { binary: 'keep' }).cards[0];
                        const line = card === undefined ? undefined : pictureLine(card.lines);
                        const photo = line === undefined ? null : photoBytes(line);

                        if (photo !== null) {
                            const buffer = photo.bytes.buffer.slice(photo.bytes.byteOffset, photo.bytes.byteOffset + photo.bytes.byteLength) as ArrayBuffer;
                            post({ type: 'photo', id: request.id, recordId, bytes: buffer, format: photo.format }, [buffer]);
                        }
                    }
                    break;
            }
        } catch (error) {
            post({ type: 'error', id: request.id, code: error instanceof RangeError ? 'out-of-memory' : 'internal' });
        }
    };

    return { handle, cancel: (of) => cancelled.add(of) };
}
