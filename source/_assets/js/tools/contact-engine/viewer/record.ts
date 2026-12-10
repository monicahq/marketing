import { normalizeCard } from '../normalize';
import type { RawCard } from '../split';
import type { Contact, Diagnostic, DiagnosticCode } from '../types';
import { decodeValue } from '../values';
import { photoInfo, pictureLine, base64Size } from './photo';
import type { ViewerProperty, ViewerRecord } from './types';

/** Properties the Overview reads (research.md R5). Everything else is shown as Custom, never as a problem. */
const KNOWN = new Set([
    'BEGIN', 'END', 'VERSION', 'FN', 'N', 'NICKNAME', 'EMAIL', 'TEL', 'IMPP', 'ORG', 'TITLE', 'ROLE', 'ADR', 'LABEL',
    'BDAY', 'ANNIVERSARY', 'URL', 'RELATED', 'X-ABRELATEDNAMES', 'NOTE', 'CATEGORIES', 'PHOTO', 'LOGO', 'UID', 'REV',
    'PRODID', 'X-ABLABEL', 'X-ABDATE', 'X-ABADR',
]);

const BINARY = new Set(['PHOTO', 'LOGO', 'SOUND', 'KEY']);
const VERSIONS = new Set(['2.1', '3.0', '4.0']);

/**
 * Diagnostics of the converters that say nothing to someone reading a file:
 * a property with no CSV column is not a problem when nothing is converted,
 * and photos are no longer skipped.
 */
const CONVERTER_ONLY = new Set<DiagnosticCode>(['property-unmapped', 'photo-skipped', 'card-empty']);

export function emptyContact(fileIndex: number, recordIndex: number, version: string): Contact {
    return {
        source: { fileIndex, recordIndex, version },
        name: {},
        nicknames: [],
        emails: [],
        phones: [],
        addresses: [],
        organization: [],
        titles: [],
        roles: [],
        urls: [],
        notes: [],
        categories: [],
    };
}

/**
 * One card as the viewer shows it (data-model.md, `ViewerRecord`). The card
 * must have been split with `ranges` and `binary: 'keep'`. The contact is the
 * converters' own `Contact`, so the Overview reads what they would write.
 */
export function viewerRecord(raw: RawCard, sourceId: number, encoding: string, byteRange: { start: number; end: number } | null): ViewerRecord {
    const diagnostics: Diagnostic[] = [];
    const note = (severity: Diagnostic['severity'], code: DiagnosticCode, property?: string, line?: number) => {
        const diagnostic: Diagnostic = { severity, code, fileIndex: sourceId, recordIndex: raw.recordIndex };

        if (property !== undefined) diagnostic.property = property;
        if (line !== undefined) diagnostic.line = line;

        diagnostics.push(diagnostic);
    };
    const lineOf = (name: string | undefined) => (name === undefined ? undefined : raw.lines.find((line) => line.name === name)?.line);

    const properties: ViewerProperty[] = raw.lines.map((line) => {
        const property: ViewerProperty = {
            name: line.name,
            params: [...line.params.entries()].map(([key, values]) => [key, [...values]]),
            value: null,
            line: line.line,
            known: KNOWN.has(line.name),
        };

        if (line.group !== undefined) {
            property.group = line.group;
        }

        const encoded = BINARY.has(line.name) && (line.droppedLength !== undefined || /^(B|BASE64)$/i.test(line.params.get('ENCODING')?.[0] ?? '') || /^data:[^,]*;base64,/i.test(line.value));

        if (encoded) {
            const length = line.droppedLength ?? line.value.replace(/\s+/g, '').replace(/^data:[^,]*;base64,/i, '').length;
            property.binaryBytes = base64Size(length, line.value.trimEnd());
        } else {
            property.value = decodeValue(line, encoding).text;
        }

        return property;
    });

    if (raw.version !== undefined && !VERSIONS.has(raw.version)) {
        note('warning', 'version-unknown', 'VERSION', lineOf('VERSION'));
    }

    const firstLine = (raw.lines[0]?.line ?? 2) - 1;
    let contact: Contact | null = null;

    if (raw.unterminated) {
        // Where it stops is uncertain, so it is not shown as somebody (R4).
        note('error', 'card-unterminated', 'END', firstLine);
    } else {
        // The converters' reader, given the card without its binary values,
        // which it would otherwise report as properties it cannot export.
        const textual: RawCard = { ...raw, lines: raw.lines.filter((line) => !BINARY.has(line.name)), binary: [] };
        const result = normalizeCard(textual, sourceId, encoding);

        contact = result.contact ?? emptyContact(sourceId, raw.recordIndex, raw.version ?? '3.0');

        for (const diagnostic of result.diagnostics) {
            if (!CONVERTER_ONLY.has(diagnostic.code)) {
                const line = diagnostic.code === 'line-unreadable' ? undefined : (lineOf(diagnostic.property) ?? (diagnostic.code === 'version-missing' ? firstLine : undefined));
                diagnostics.push(line === undefined ? diagnostic : { ...diagnostic, line });
            }
        }

        const { formatted, given, family } = contact.name;

        if (formatted === undefined && given === undefined && family === undefined) {
            note('info', 'record-no-name', 'FN', firstLine);
        }
    }

    const picture = pictureLine(raw.lines);
    let photo = null;

    if (picture !== undefined) {
        const result = photoInfo(picture);
        photo = result.info;

        if (result.code !== undefined) {
            note(result.code === 'photo-remote' ? 'info' : 'warning', result.code, picture.name, picture.line);
        }
    }

    return {
        id: `${sourceId}:${raw.recordIndex}`,
        sourceId,
        ordinal: raw.recordIndex,
        contact,
        version: raw.version ?? null,
        properties,
        textRange: raw.range ?? { start: 0, end: 0 },
        byteRange,
        diagnostics,
        photo,
    };
}

/** Errors and warnings: what the list marks and the "Has issues" filter finds. Notes are not issues. */
export function issueCount(record: ViewerRecord): number {
    return record.diagnostics.filter((diagnostic) => diagnostic.severity !== 'info').length;
}
