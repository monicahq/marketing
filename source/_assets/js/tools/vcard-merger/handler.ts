import { buildMerge, MergeBlockedError, MergeCancelledError } from '../contact-engine/merger/build';
import { leftOutCode, planMerge } from '../contact-engine/merger/plan';
import { MergeSession } from '../contact-engine/merger/session';
import { fold } from '../contact-engine/search';
import { matchesSearch, row } from '../contact-engine/viewer/query';
import type { PreviewRow, Reply, Request } from './protocol';

export type Post = (reply: Reply, transfer?: Transferable[]) => void;

export interface Handler {
    handle: (request: Request) => Promise<void>;
    /** Heard at once, not queued behind the read or the build it stops. */
    cancel: (of: number) => void;
}

/**
 * Answers the page's requests. Kept apart from worker.ts, which only wires it
 * to the worker's messages, so the unit tests can drive it with no worker.
 *
 * It holds the session, the only copy of the files' contents. It calls no
 * network API, and nothing it replies with is ever sent elsewhere: the
 * plan carries counts, ordinals and property names, never a value.
 */
export function createHandler(post: Post): Handler {
    const session = new MergeSession();
    const cancelled = new Set<number>();

    const sources = (id: number, extra: { refused?: 'too-many-files' | 'file-too-large'; cancelled?: boolean } = {}) =>
        post({ type: 'sources', id, sources: session.summaries(), ...extra });

    const handle = async (request: Request) => {
        try {
            switch (request.type) {
                case 'add': {
                    const refused = session.refusal(request.files.map((file) => file.size));

                    if (refused !== null) {
                        sources(request.id, { refused });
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
                            (progress) => post({ type: 'progress', id: request.id, stage: 'reading', file: position, files: request.files.length, share: progress.share }),
                            () => cancelled.has(request.id),
                        );

                        if (source !== null) {
                            added.push(source.id);
                        }
                    }

                    // Cancelling keeps the files already read (product spec §3.1).
                    if (cancelled.has(request.id)) {
                        cancelled.delete(request.id);
                        sources(request.id, { cancelled: true });
                        break;
                    }

                    sources(request.id);
                    break;
                }

                case 'cancel':
                    break;

                case 'remove':
                    session.remove(request.sourceId);
                    sources(request.id);
                    break;

                case 'clear':
                    session.clear();
                    sources(request.id);
                    break;

                case 'order':
                    session.reorder(request.sourceIds);
                    sources(request.id);
                    break;

                case 'plan':
                    post({ type: 'plan', id: request.id, plan: planMerge(session, request.settings) });
                    break;

                case 'preview': {
                    // Only what goes in the file, in its order: the preview is the output.
                    const included = session.ordered().filter((entry) => leftOutCode(entry.record) === null);
                    const search = request.search.trim();
                    const rows: PreviewRow[] = [];
                    let matched = 0;

                    for (const [index, entry] of included.entries()) {
                        if (search !== '' && !matchesSearch(entry, search) && !fold(entry.sourceName).includes(fold(search))) {
                            continue;
                        }

                        matched++;

                        if (rows.length < request.limit) {
                            rows.push({ ...row(entry), position: index + 1, warned: entry.record.diagnostics.length > 0 });
                        }
                    }

                    post({ type: 'rows', id: request.id, rows, matched, total: included.length });
                    break;
                }

                case 'build': {
                    try {
                        const output = await buildMerge(
                            session,
                            request.settings,
                            (share) => post({ type: 'progress', id: request.id, stage: 'building', file: 0, files: 1, share }),
                            () => cancelled.has(request.id),
                        );

                        post({ type: 'output', id: request.id, output }, output.bytes === undefined ? [] : [output.bytes]);
                    } catch (error) {
                        if (error instanceof MergeCancelledError) {
                            post({ type: 'cancelled', id: request.id });
                        } else if (error instanceof MergeBlockedError) {
                            post({ type: 'error', id: request.id, code: 'build-failed' });
                        } else {
                            throw error;
                        }
                    } finally {
                        cancelled.delete(request.id);
                    }
                    break;
                }
            }
        } catch (error) {
            post({ type: 'error', id: request.id, code: error instanceof RangeError ? 'out-of-memory' : 'internal' });
        }
    };

    return { handle, cancel: (of) => cancelled.add(of) };
}
