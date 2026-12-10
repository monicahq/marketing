import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { LIMITS } from '../../source/_assets/js/tools/contact-engine/types';
import type { ViewerQuery } from '../../source/_assets/js/tools/contact-engine/viewer/types';
import { createHandler } from '../../source/_assets/js/tools/vcard-viewer/handler';
import type { Reply } from '../../source/_assets/js/tools/vcard-viewer/protocol';
import { synthetic } from '../../scripts/fixtures/synthetic.mjs';

const fixture = (name: string) => new File([readFileSync(join(import.meta.dirname, '../fixtures/viewer', name))], name);
const query: ViewerQuery = { search: '', sort: 'original', direction: 'asc', filters: [], limit: 100 };

function setUp() {
    const replies: Reply[] = [];
    const handler = createHandler((reply) => replies.push(reply));

    return { replies, ...handler, last: () => replies.at(-1) };
}

describe('viewer worker handler (contracts/worker-protocol.md)', () => {
    test('reads files with progress, then the summary, under the request id', async () => {
        const { replies, handle, last } = setUp();
        await handle({ type: 'add', id: 3, files: [fixture('broken.vcf'), new File([synthetic(1200)], 'big.vcf')] });

        expect(replies.filter((r) => r.type === 'progress').every((r) => r.id === 3)).toBe(true);
        expect(last()).toMatchObject({ type: 'summary', id: 3, totals: { records: 1204, readable: 1203 } });
    });

    test('a request past a limit adds nothing', async () => {
        const { handle, last } = setUp();
        const huge = new File([], 'huge.vcf');
        Object.defineProperty(huge, 'size', { value: LIMITS.bytes + 1 });
        await handle({ type: 'add', id: 1, files: [huge] });

        expect(last()).toMatchObject({ type: 'summary', refused: 'file-too-large', sources: [] });
    });

    test('a cancelled request removes every file it had read, and keeps the earlier ones', async () => {
        const { handle, cancel, last } = setUp();
        await handle({ type: 'add', id: 1, files: [fixture('lf-only.vcf')] });

        const reading = handle({ type: 'add', id: 2, files: [fixture('duplicates.vcf'), new File([synthetic(3000)], 'big.vcf')] });
        cancel(2);
        await reading;

        expect(last()).toMatchObject({ type: 'summary', id: 2, cancelled: true, totals: { records: 2 } });
    });

    test('query, detail, raw and photos', async () => {
        const { handle, replies, last } = setUp();
        await handle({ type: 'add', id: 1, files: [fixture('icloud-groups.vcf'), fixture('photos.vcf')] });
        await handle({ type: 'query', id: 2, query: { ...query, filters: ['photo'] }, selected: null, locale: 'en' });

        const list = last();
        expect(list).toMatchObject({ type: 'list', count: 8, selected: '1:1' });

        await handle({ type: 'detail', id: 3, recordId: '1:1' });
        expect(last()).toMatchObject({ type: 'detail', detail: { name: 'Alice Martin', role: 'Lead designer · Studio North', downloadable: true, filename: 'Alice Martin' } });

        await handle({ type: 'raw', id: 4, recordId: '1:1' });
        expect(last()).toMatchObject({ type: 'raw', recordId: '1:1', text: expect.stringMatching(/^BEGIN:VCARD\r\n[\s\S]*END:VCARD\r\n$/) });

        await handle({ type: 'photos', id: 5, recordIds: ['1:1', '2:1', '2:4', '2:7'] });
        const photos = replies.filter((r) => r.type === 'photo');
        expect(photos.map((r) => r.type === 'photo' && [r.recordId, r.format])).toEqual([['1:1', 'png'], ['2:1', 'jpeg']]);
    });

    test('an unknown record has no detail', async () => {
        const { handle, last } = setUp();
        await handle({ type: 'detail', id: 1, recordId: '9:9' });

        expect(last()).toEqual({ type: 'detail', id: 1, detail: null });
    });
});
