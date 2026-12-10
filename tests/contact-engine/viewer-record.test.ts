import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { ViewerSession } from '../../source/_assets/js/tools/contact-engine/viewer/session';
import { issueCount } from '../../source/_assets/js/tools/contact-engine/viewer/record';
import { safeFilename } from '../../source/_assets/js/tools/contact-engine/viewer/detail';

const bytesOf = (name: string, dir = 'viewer') => new Uint8Array(readFileSync(join(import.meta.dirname, '../fixtures', dir, name)));

async function open(name: string, dir = 'viewer') {
    const session = new ViewerSession();
    const source = await session.add(name, bytesOf(name, dir));

    return { session, source, records: session.index().map((entry) => entry.record) };
}

describe('viewer records (data-model.md ViewerRecord)', () => {
    test('keeps every property in file order, groups and repeated TYPE values included, custom ones marked', async () => {
        const { records } = await open('icloud-groups.vcf');
        const alice = records[0];
        const names = alice?.properties.map((property) => property.name) ?? [];

        expect(names.slice(0, 5)).toEqual(['VERSION', 'PRODID', 'N', 'FN', 'NICKNAME']);
        expect(alice?.properties.find((p) => p.name === 'TEL' && p.group === 'item1')?.params).toEqual([['TYPE', ['pref']]]);
        expect(alice?.properties.find((p) => p.name === 'EMAIL')?.params).toEqual([['TYPE', ['INTERNET', 'HOME', 'pref']]]);
        expect(alice?.properties.find((p) => p.name === 'X-SOCIALPROFILE')?.known).toBe(false);
        expect(alice?.properties.find((p) => p.name === 'EMAIL')?.known).toBe(true);
        expect(alice?.diagnostics).toEqual([]);
    });

    test('a binary value is listed by its size, never by its text', async () => {
        const { records } = await open('icloud-groups.vcf');
        const photo = records[0]?.properties.find((p) => p.name === 'PHOTO');

        expect(photo?.value).toBeNull();
        expect(photo?.binaryBytes).toBeGreaterThan(50);
        expect(records[0]?.photo).toMatchObject({ kind: 'embedded', format: 'png', width: 8, height: 8 });
    });

    test('a card that never ended is an error record with no contact (R4); the others are read', async () => {
        const { records, source } = await open('broken.vcf');

        expect(records.map((r) => r.contact?.name.formatted ?? null)).toEqual(['Fine Contact', null, 'No Version', 'After The Break']);
        expect(records[1]?.diagnostics).toEqual([expect.objectContaining({ severity: 'error', code: 'card-unterminated' })]);
        expect(source).toMatchObject({ records: 4, readable: 3, unreadable: 1, withIssues: 1 });
    });

    test('names problems by severity, property and line, without any value', async () => {
        const { records } = await open('broken.vcf');
        const codes = records[2]?.diagnostics.map((d) => [d.severity, d.code, d.property ?? null]);

        expect(codes).toEqual(
            expect.arrayContaining([
                ['warning', 'version-missing', null],
                ['warning', 'line-unreadable', null],
                ['warning', 'date-unreadable', 'BDAY'],
                ['info', 'photo-remote', 'PHOTO'],
            ]),
        );
        expect(records[2]?.diagnostics.find((d) => d.code === 'date-unreadable')?.line).toBe(13);
        expect(issueCount(records[2]!)).toBe(3);
        expect(JSON.stringify(records[2]?.diagnostics)).not.toContain('2023-02-30');
    });

    test('an unknown version is reported, not guessed; a card with no name is a note', async () => {
        const versions = await open('versions.vcf');
        expect(versions.records[3]?.diagnostics).toEqual([expect.objectContaining({ code: 'version-unknown', severity: 'warning' })]);
        expect(versions.records[0]?.contact?.name.formatted).toBe('Théo Dubois');

        const duplicates = await open('duplicates.vcf');
        expect(duplicates.records.map((r) => r.diagnostics.map((d) => d.code))).toEqual([[], [], ['record-no-name'], ['record-no-name'], ['record-no-name']]);
        expect(duplicates.records[4]?.contact).not.toBeNull();
        expect(new Set(duplicates.records.map((r) => r.id)).size).toBe(5);
    });

    test('a multi-byte legacy encoding has no byte range, and the file says why', async () => {
        const { records, source } = await open('shift-jis.vcf');

        expect(records[0]?.byteRange).toBeNull();
        expect(records[0]?.contact?.name.formatted).toBe('山田 太郎');
        expect(source?.diagnostics).toEqual([expect.objectContaining({ code: 'range-unreliable', severity: 'info' })]);
    });

    test.each([
        ['Alice Martin', 'Alice Martin'],
        ['../../etc/passwd', 'etc passwd'],
        ['a:b*c?"d"<e>|f', 'a b c d e f'],
        ['\u0000‮evil', 'evil'],
        ['...', ''],
        ['山田 太郎', '山田 太郎'],
    ])('safeFilename(%j) is %j', (name, expected) => {
        expect(safeFilename(name)).toBe(expected);
    });

    test('safeFilename keeps 80 characters at most, without splitting one', () => {
        expect([...safeFilename('𠀋'.repeat(100))]).toHaveLength(80);
    });
});
