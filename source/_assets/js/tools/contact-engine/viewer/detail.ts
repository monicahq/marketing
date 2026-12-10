import { overview } from './overview';
import type { IndexEntry } from './query';
import type { RecordDetail } from './types';

/** Characters of a record's raw text sent with its detail; the rest only on request. */
export const RAW_PREVIEW = 6000;

/** The longest file name offered for a downloaded card, before `.vcf`. */
const FILENAME_LENGTH = 80;

/**
 * A name made safe to save a file under (research.md R10): no path
 * separators, no characters a file system refuses, no control characters,
 * no leading dots. Empty when nothing is left, and the page then names the
 * file after its "Unnamed contact".
 */
export function safeFilename(name: string): string {
    const clean = name
        .replace(/[\p{Cc}\p{Cf}]/gu, '')
        .replace(/[\\/:*?"<>|]+/g, ' ')
        .replace(/\s+/g, ' ')
        .replace(/^[\s.]+|[\s.]+$/g, '');

    return [...clean].slice(0, FILENAME_LENGTH).join('').trim();
}

/** Everything the detail pane shows for one record. */
export function recordDetail(entry: IndexEntry, raw: string): RecordDetail {
    const record = entry.record;
    const contact = record.contact;
    const role = contact === null ? '' : [contact.titles[0], contact.organization[0]].filter((part) => part !== undefined && part !== '').join(' · ');

    return {
        id: record.id,
        ordinal: record.ordinal,
        readable: contact !== null,
        name: entry.name,
        initials: entry.initials,
        role,
        secondary: entry.name === '' ? entry.secondary : '',
        source: entry.sourceName,
        version: record.version,
        sections: overview(record),
        properties: record.properties,
        raw: raw.slice(0, RAW_PREVIEW),
        rawLength: raw.length,
        downloadable: record.byteRange !== null,
        byteRange: record.byteRange,
        sourceId: record.sourceId,
        filename: safeFilename(entry.name),
        diagnostics: record.diagnostics,
        photo: record.photo,
    };
}
