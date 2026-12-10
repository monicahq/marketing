import { transcodeCard } from '../vcard/transcode';
import { cardOf, leftOutCode, planMerge, preservedEncoding } from './plan';
import type { MergeSession } from './session';
import type { MergeOutput, MergeSettings, OutputPart } from './types';

/** Cards written between two pauses, so a cancel is heard while a large file is built. */
const STEP = 500;

export class MergeBlockedError extends Error {}
export class MergeCancelledError extends Error {}

/**
 * Builds the merged file from the files open, in their order.
 *
 * Preserve (research.md R4) returns no bytes at all: only where each record
 * is in the reader's own files, which the page joins with `File.slice()`, so
 * every record is exactly as it was written and no photo is ever copied.
 * Convert (R6) rewrites every record into the target version, UTF-8, CRLF.
 *
 * Refuses, rather than writing anything, when the plan for these settings
 * is blocked.
 */
export async function buildMerge(session: MergeSession, settings: MergeSettings, onProgress?: (share: number) => void, cancelled: () => boolean = () => false): Promise<MergeOutput> {
    const plan = planMerge(session, settings);

    if (plan.blocked !== null) {
        throw new MergeBlockedError(plan.blocked);
    }

    const records = session.ordered().filter((entry) => leftOutCode(entry.record) === null).map((entry) => entry.record);
    const base = { revision: settings.revision, count: records.length, versions: plan.versions };

    if (settings.mode === 'preserve') {
        const encoding = preservedEncoding(session);
        const parts: OutputPart[] = [];
        let size = 0;
        const add = (part: OutputPart) => {
            parts.push(part);
            size += 'bytes' in part ? part.bytes.length : part.end - part.start;
        };

        // The files' own byte order marks are outside every record's range;
        // UTF-16 needs one, once, at the very start.
        if (encoding === 'utf-16le') add({ bytes: [0xff, 0xfe] });
        if (encoding === 'utf-16be') add({ bytes: [0xfe, 0xff] });

        for (const record of records) {
            const range = record.byteRange;

            if (range === null) {
                throw new MergeBlockedError('range-unreliable');
            }

            add({ sourceId: record.sourceId, start: range.start, end: range.end });

            // Only the last card of a file can end without its line break,
            // and the next card must not start on the same line.
            if (!/[\r\n]$/.test(session.raw(record))) {
                add({ bytes: lineBreak(encoding) });
            }
        }

        return { ...base, parts, encoding, size };
    }

    const encoder = new TextEncoder();
    const chunks: Uint8Array[] = [];
    let size = 0;
    const encodingOf = new Map(session.sources().map((source) => [source.id, source.encoding]));

    for (const [i, record] of records.entries()) {
        const card = cardOf(session, record);

        if (card !== undefined) {
            const chunk = encoder.encode(transcodeCard(card, encodingOf.get(record.sourceId) ?? 'utf-8', settings.version).text);
            chunks.push(chunk);
            size += chunk.length;
        }

        if ((i + 1) % STEP === 0) {
            onProgress?.((i + 1) / records.length);
            await pause();

            if (cancelled()) {
                throw new MergeCancelledError();
            }
        }
    }

    const bytes = new Uint8Array(size);
    let offset = 0;

    for (const chunk of chunks) {
        bytes.set(chunk, offset);
        offset += chunk.length;
    }

    onProgress?.(1);

    return { ...base, bytes: bytes.buffer, encoding: 'utf-8', size };
}

/** CRLF in the output's encoding: two bytes in UTF-16, ASCII everywhere else. */
function lineBreak(encoding: string): number[] {
    if (encoding === 'utf-16le') return [0x0d, 0x00, 0x0a, 0x00];
    if (encoding === 'utf-16be') return [0x00, 0x0d, 0x00, 0x0a];

    return [0x0d, 0x0a];
}

function pause(): Promise<void> {
    return new Promise((resolve) => setTimeout(resolve, 0));
}
