import { splitCards } from '../split';
import { transcodeCard, type TargetVersion } from '../vcard/transcode';
import type { ViewerRecord } from '../viewer/types';
import type { MergeSession } from './session';
import type { LeftOut, LeftOutCode, MergeBlock, MergeLoss, MergePlan, MergeSettings } from './types';

const VERSIONS = new Set(['2.1', '3.0', '4.0']);

/**
 * Why a record cannot go in the merged file, or null when it can
 * (research.md R2): it never reached END:VCARD, or it does not say which
 * version it is written in, so it can neither be kept as it is nor converted
 * without guessing.
 */
export function leftOutCode(record: ViewerRecord): LeftOutCode | null {
    if (record.contact === null) {
        return 'card-unterminated';
    }

    if (record.version === null) {
        return 'version-missing';
    }

    return VERSIONS.has(record.version) ? null : 'version-unknown';
}

/**
 * What merging the files open, in their order, with these settings would
 * give: the counts the summary shows, what is left out, what conversion
 * loses, and whatever blocks the download. Cheap enough to run on every
 * change, since conversion losses are worked out once per file and target.
 */
export function planMerge(session: MergeSession, settings: MergeSettings): MergePlan {
    const sources = session.sources();
    const leftOut: LeftOut[] = [];
    const versions = new Set<string>();
    const encodings = new Set<string>();
    const special = new Set<string>();
    let readableFiles = 0;
    let readable = 0;
    let withWarnings = 0;
    let unreliable = false;

    for (const source of sources) {
        let included = 0;

        for (const { record } of session.entries(source.id)) {
            const code = leftOutCode(record);

            if (code !== null) {
                leftOut.push({ sourceId: source.id, ordinal: record.ordinal, code });
                continue;
            }

            included++;
            versions.add(record.version ?? '');

            if (record.diagnostics.length > 0) withWarnings++;
            if (record.byteRange === null) unreliable = true;
        }

        if (included > 0) {
            readableFiles++;
            readable += included;
            encodings.add(source.encoding);

            if (!session.isAscii(source)) {
                special.add(source.encoding);
            }
        }
    }

    const convert = settings.mode === 'convert';
    const losses = convert ? sources.flatMap((source) => lossesOf(session, source.id, source.encoding, settings.version)) : [];
    let blocked: MergeBlock | null = null;

    if (readableFiles < 2) {
        blocked = 'too-few-files';
    } else if (!convert && unreliable) {
        blocked = 'range-unreliable';
    } else if (!convert && special.size > 1) {
        blocked = 'encoding-mixed';
    }

    return {
        revision: settings.revision,
        files: sources.length,
        readableFiles,
        readable,
        leftOut,
        withWarnings,
        versions: convert ? [settings.version] : [...versions].sort(),
        // Mixed: the encodings that clash. Otherwise every one in use.
        encodings: special.size > 1 ? [...special] : [...encodings],
        blocked,
        losses,
        lossContacts: new Set(losses.map((loss) => `${loss.sourceId}:${loss.ordinal}`)).size,
    };
}

/** The encoding a preserved file is written in: the one encoding beyond ASCII, else UTF-8. */
export function preservedEncoding(session: MergeSession): string {
    for (const source of session.sources()) {
        if (!session.isAscii(source) && session.entries(source.id).some((entry) => leftOutCode(entry.record) === null)) {
            return source.encoding;
        }
    }

    return 'utf-8';
}

/** A record as a card the transcoder reads, its binary values kept. */
export function cardOf(session: MergeSession, record: ViewerRecord) {
    return splitCards(session.raw(record), undefined, { binary: 'keep' }).cards[0];
}

function lossesOf(session: MergeSession, sourceId: number, encoding: string, target: TargetVersion): MergeLoss[] {
    const key = `${sourceId}:${target}`;
    let losses = session.losses.get(key);

    if (losses === undefined) {
        losses = [];

        for (const { record } of session.entries(sourceId)) {
            if (leftOutCode(record) !== null) {
                continue;
            }

            const card = cardOf(session, record);

            for (const loss of card === undefined ? [] : transcodeCard(card, encoding, target).losses) {
                losses.push({ sourceId, ordinal: record.ordinal, ...loss });
            }
        }

        session.losses.set(key, losses);
    }

    return losses;
}
