import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { LIMITS } from '../../source/_assets/js/tools/contact-engine/types';
import { ViewerSession } from '../../source/_assets/js/tools/contact-engine/viewer/session';
import { synthetic } from '../../scripts/fixtures/synthetic.mjs';

const bytesOf = (name: string) => new Uint8Array(readFileSync(join(import.meta.dirname, '../fixtures/viewer', name)));

describe('viewer session', () => {
    test('files keep the order they were added in, and totals reconcile', async () => {
        const session = new ViewerSession();
        await session.add('broken.vcf', bytesOf('broken.vcf'));
        await session.add('duplicates.vcf', bytesOf('duplicates.vcf'));

        expect(session.sources().map((source) => source.name)).toEqual(['broken.vcf', 'duplicates.vcf']);
        expect(session.totals()).toEqual({ records: 9, readable: 8, unreadable: 1, withIssues: 1 });
        expect(session.index().map((entry) => entry.record.id)).toEqual(['1:1', '1:2', '1:3', '1:4', '2:1', '2:2', '2:3', '2:4', '2:5']);
    });

    test('a file with no vCard in it is listed, failed, and holds nothing', async () => {
        const session = new ViewerSession();
        const source = await session.add('no-records.txt', bytesOf('no-records.txt'));

        expect(source).toMatchObject({ failed: true, failure: 'file-not-vcard', records: 0 });
        expect(session.totals().records).toBe(0);
    });

    test('removing a file removes its records; ids are never reused', async () => {
        const session = new ViewerSession();
        const first = await session.add('a.vcf', bytesOf('lf-only.vcf'));
        await session.remove(first?.id ?? 0);
        const second = await session.add('b.vcf', bytesOf('lf-only.vcf'));

        expect(second?.id).not.toBe(first?.id);
        expect(session.index().map((entry) => entry.record.id)).toEqual([`${second?.id}:1`, `${second?.id}:2`]);
        expect(session.entry(`${first?.id}:1`)).toBeUndefined();

        session.clear();
        expect(session.sources()).toEqual([]);
    });

    test('limits are checked on the whole request, before reading', () => {
        const session = new ViewerSession();

        expect(session.refusal(Array.from({ length: LIMITS.files + 1 }, () => 1))).toBe('too-many-files');
        expect(session.refusal([LIMITS.bytes, 1])).toBe('file-too-large');
        expect(session.refusal([LIMITS.bytes])).toBeNull();
    });

    test('records past the limit are left out and said so', async () => {
        const session = new ViewerSession();
        const text = synthetic(LIMITS.contacts + 3);
        const source = await session.add('big.vcf', new TextEncoder().encode(text));

        expect(source?.records).toBe(LIMITS.contacts);
        expect(source?.diagnostics).toEqual([expect.objectContaining({ code: 'too-many-contacts', recordIndex: LIMITS.contacts + 1 })]);
    }, 60_000);

    test('a cancel heard at a pause drops the file', async () => {
        const session = new ViewerSession();
        let pauses = 0;
        const source = await session.add('big.vcf', new TextEncoder().encode(synthetic(2000)), undefined, () => ++pauses >= 2);

        expect(source).toBeNull();
        expect(session.sources()).toEqual([]);
    });

    test('the raw text is the record exactly as written', async () => {
        const session = new ViewerSession();
        await session.add('bom.vcf', bytesOf('bom-crlf-multibyte.vcf'));
        const entry = session.entry(session.index()[1]?.record.id ?? '');

        expect(session.raw(entry!.record)).toBe('BEGIN:VCARD\r\nVERSION:3.0\r\nFN:山田 太郎\r\nN:山田;太郎;;;\r\nNOTE:𠀋 is a four-byte character.\r\nTEL:+81 3-5555-0101\r\nEND:VCARD\r\n');
    });

    test('5,000 ordinary contacts are read and indexed in well under two seconds', async () => {
        const bytes = new TextEncoder().encode(synthetic(5000));
        const session = new ViewerSession();
        const started = performance.now();
        await session.add('big.vcf', bytes);

        expect(session.index()).toHaveLength(5000);
        expect(performance.now() - started).toBeLessThan(2000);
    });
});
