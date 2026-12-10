import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { planMerge } from '../../source/_assets/js/tools/contact-engine/merger/plan';
import { MergeSession } from '../../source/_assets/js/tools/contact-engine/merger/session';
import type { MergeSettings } from '../../source/_assets/js/tools/contact-engine/merger/types';

const bytesOf = (name: string) => new Uint8Array(readFileSync(join(import.meta.dirname, '../fixtures/merger', name)));
const preserve: MergeSettings = { mode: 'preserve', version: '3.0', revision: 1 };

async function open(...names: string[]): Promise<MergeSession> {
    const session = new MergeSession();

    for (const name of names) {
        await session.add(name, bytesOf(name));
    }

    return session;
}

describe('merge plan (data-model.md MergePlan)', () => {
    test('counts every record of every file, duplicates included, and nothing is "unique"', async () => {
        const plan = planMerge(await open('a.vcf', 'b.vcf'), preserve);

        expect(plan).toMatchObject({ revision: 1, files: 2, readableFiles: 2, readable: 5, leftOut: [], blocked: null, versions: ['3.0'] });
    });

    test('one readable file is not enough', async () => {
        expect(planMerge(await open('a.vcf'), preserve).blocked).toBe('too-few-files');
        expect(planMerge(await open('a.vcf', 'no-records.txt'), preserve)).toMatchObject({ files: 2, readableFiles: 1, blocked: 'too-few-files' });
    });

    test('an unterminated card and a card without VERSION are left out; the counts reconcile', async () => {
        const session = await open('a.vcf', 'broken.vcf');
        const plan = planMerge(session, preserve);
        const records = session.sources().reduce((sum, source) => sum + source.records, 0);

        expect(plan.leftOut.map((item) => [item.ordinal, item.code])).toEqual([[2, 'version-missing'], [3, 'card-unterminated']]);
        expect(plan.readable + plan.leftOut.length).toBe(records);
        expect(plan.readable).toBe(4);
    });

    test('warnings overlap readable records and are never added to them', async () => {
        const plan = planMerge(await open('a.vcf', 'photos.vcf'), preserve);

        expect(plan.readable).toBe(6);
        expect(plan.withWarnings).toBeGreaterThan(0);
        expect(plan.withWarnings).toBeLessThanOrEqual(plan.readable);
    });

    test('files in two encodings beyond ASCII cannot be preserved together, and can be converted', async () => {
        const session = await open('a.vcf', 'latin1.vcf');

        expect(planMerge(session, preserve)).toMatchObject({ blocked: 'encoding-mixed', encodings: ['utf-8', 'windows-1252'] });
        expect(planMerge(session, { ...preserve, mode: 'convert' }).blocked).toBeNull();
    });

    test('a pure ASCII file joins a file in any single-byte encoding', async () => {
        expect(planMerge(await open('ascii.vcf', 'latin1.vcf'), preserve).blocked).toBeNull();
    });

    test('preserve lists the versions found; convert lists the target and its losses', async () => {
        const session = await open('a.vcf', 'mixed-versions.vcf');

        expect(planMerge(session, preserve).versions).toEqual(['2.1', '3.0', '4.0']);

        const to3 = planMerge(session, { ...preserve, mode: 'convert', version: '3.0' });
        expect(to3.versions).toEqual(['3.0']);
        expect(to3.losses.map((loss) => `${loss.ordinal}:${loss.property}:${loss.reason}`)).toEqual([
            '3:KIND:not-in-target',
            '3:GENDER:not-in-target',
            '3:ANNIVERSARY:not-in-target',
            '3:BDAY:partial-date',
        ]);
        expect(to3.lossContacts).toBe(1);

        const to4 = planMerge(session, { ...preserve, mode: 'convert', version: '4.0' });
        expect(to4.losses.map((loss) => `${loss.ordinal}:${loss.property}`)).toEqual(['1:LABEL']);
    });

    test('moving a file changes the order and nothing else', async () => {
        const session = await open('a.vcf', 'b.vcf');
        const [a, b] = session.sources().map((source) => source.id);

        expect(session.reorder([b ?? 0, a ?? 0])).toBe(true);
        expect(session.ordered().map((entry) => entry.record.id)).toEqual([`${b}:1`, `${b}:2`, `${b}:3`, `${a}:1`, `${a}:2`]);
        expect(session.reorder([a ?? 0])).toBe(false);
    });

    test('file summaries list left out records and warnings by ordinal, never content', async () => {
        const [, broken] = (await open('a.vcf', 'broken.vcf')).summaries();

        expect(broken).toMatchObject({ included: 2, leftOut: 2, issueCount: 2 });
        expect(broken?.issues).toEqual([
            { ordinal: 2, kind: 'left-out', code: 'version-missing' },
            { ordinal: 3, kind: 'left-out', code: 'card-unterminated' },
        ]);
    });
});
