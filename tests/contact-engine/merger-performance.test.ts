import { describe, expect, test } from 'vitest';
import { synthetic } from '../../scripts/fixtures/synthetic.mjs';
import { createHandler } from '../../source/_assets/js/tools/vcard-merger/handler';
import type { Reply } from '../../source/_assets/js/tools/vcard-merger/protocol';

// Quickstart scenario 15: 50,000 simple records over three files are read,
// planned and built in both modes. The timings are printed for the pull
// request; the bounds only catch a change that makes it many times slower.
describe('merger at the record limit', () => {
    test('50,000 records over three files', async () => {
        const replies: Reply[] = [];
        const { handle } = createHandler((reply) => replies.push(reply));
        const files = [25000, 16666, 8334].map((count, index) => new File([synthetic(count, 17 + index)], `part-${index + 1}.vcf`));
        const time = async (label: string, work: () => Promise<void>) => {
            const start = performance.now();
            await work();
            const ms = Math.round(performance.now() - start);
            console.log(`${label}: ${ms} ms`);

            return ms;
        };

        await time('read', () => handle({ type: 'add', id: 1, files }));
        expect(replies.at(-1)).toMatchObject({ type: 'sources' });

        for (const mode of ['preserve', 'convert'] as const) {
            const settings = { mode, version: '3.0' as const, revision: 1 };
            await time(`plan ${mode}`, () => handle({ type: 'plan', id: 2, settings }));
            expect(replies.at(-1)).toMatchObject({ type: 'plan', plan: { readable: 50000, blocked: null } });

            const ms = await time(`build ${mode}`, () => handle({ type: 'build', id: 3, settings }));
            expect(replies.at(-1)).toMatchObject({ type: 'output', output: { count: 50000 } });
            expect(ms).toBeLessThan(60000);
        }
    }, 180000);
});
