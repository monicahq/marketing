import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import type { MergeSettings } from '../../source/_assets/js/tools/contact-engine/merger/types';
import { LIMITS } from '../../source/_assets/js/tools/contact-engine/types';
import { createHandler } from '../../source/_assets/js/tools/vcard-merger/handler';
import type { Reply } from '../../source/_assets/js/tools/vcard-merger/protocol';
import { synthetic } from '../../scripts/fixtures/synthetic.mjs';

const fixture = (name: string) => new File([readFileSync(join(import.meta.dirname, '../fixtures/merger', name))], name);
const preserve: MergeSettings = { mode: 'preserve', version: '3.0', revision: 1 };

function setUp() {
    const replies: Reply[] = [];
    const handler = createHandler((reply) => replies.push(reply));

    return { replies, ...handler, last: () => replies.at(-1) };
}

describe('merger worker handler (contracts/worker-protocol.md)', () => {
    test('reads files in order and answers the sources under the request id', async () => {
        const { replies, handle, last } = setUp();
        await handle({ type: 'add', id: 3, files: [fixture('a.vcf'), fixture('broken.vcf'), new File([synthetic(1200)], 'big.vcf')] });

        expect(replies.filter((r) => r.type === 'progress').every((r) => r.id === 3)).toBe(true);
        const reply = last();
        expect(reply?.type).toBe('sources');
        expect(reply?.type === 'sources' && reply.sources.map((source) => [source.name, source.included, source.leftOut])).toEqual([
            ['a.vcf', 2, 0],
            ['broken.vcf', 2, 2],
            ['big.vcf', 1200, 0],
        ]);
    });

    test('a request past a limit adds nothing', async () => {
        const { handle, last } = setUp();
        const files = Array.from({ length: LIMITS.files + 1 }, (_, i) => new File(['BEGIN:VCARD\r\nEND:VCARD\r\n'], `${i}.vcf`));
        await handle({ type: 'add', id: 1, files });

        expect(last()).toMatchObject({ type: 'sources', id: 1, refused: 'too-many-files', sources: [] });
    });

    test('order, plan, preview and build follow the files as the reader arranged them', async () => {
        const { handle, last } = setUp();
        await handle({ type: 'add', id: 1, files: [fixture('a.vcf'), fixture('b.vcf')] });
        const ids = (last() as Extract<Reply, { type: 'sources' }>).sources.map((source) => source.id).reverse();

        await handle({ type: 'order', id: 2, sourceIds: ids });
        await handle({ type: 'plan', id: 3, settings: preserve });
        expect(last()).toMatchObject({ type: 'plan', id: 3, plan: { readable: 5, blocked: null } });

        await handle({ type: 'preview', id: 4, search: '', limit: 2 });
        expect(last()).toMatchObject({ type: 'rows', id: 4, matched: 5, total: 5, rows: [{ position: 1, name: 'Alice Martin', source: 'b.vcf' }, { position: 2, name: 'Noor Haddad' }] });

        await handle({ type: 'preview', id: 5, search: 'martin', limit: 20 });
        expect(last()).toMatchObject({ matched: 2, total: 5 });

        await handle({ type: 'build', id: 6, settings: preserve });
        expect(last()).toMatchObject({ type: 'output', id: 6, output: { count: 5, revision: 1 } });
    });

    test('a blocked plan builds nothing', async () => {
        const { handle, last } = setUp();
        await handle({ type: 'add', id: 1, files: [fixture('a.vcf')] });
        await handle({ type: 'build', id: 2, settings: preserve });

        expect(last()).toEqual({ type: 'error', id: 2, code: 'build-failed' });
    });

    test('a cancelled build answers cancelled and keeps the files', async () => {
        const { handle, cancel, last } = setUp();
        await handle({ type: 'add', id: 1, files: [new File([synthetic(1200)], 'one.vcf'), new File([synthetic(1200)], 'two.vcf')] });
        cancel(2);
        await handle({ type: 'build', id: 2, settings: { ...preserve, mode: 'convert' } });
        expect(last()).toEqual({ type: 'cancelled', id: 2 });

        await handle({ type: 'plan', id: 3, settings: preserve });
        expect(last()).toMatchObject({ plan: { readable: 2400 } });
    });
});
