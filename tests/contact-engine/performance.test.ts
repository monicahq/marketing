import { describe, expect, test } from 'vitest';
import { Batch } from '../../source/_assets/js/tools/contact-engine/batch';
import { DEFAULT_FIELDS } from '../../source/_assets/js/tools/contact-engine/types';
import { largePhotos, synthetic } from '../../scripts/fixtures/synthetic.mjs';

/**
 * The engine's share of the spec's target (10,000 contacts ready to download
 * within 5 seconds, SC-002), measured in Node. The browser test measures the
 * whole page; this one fails first when the engine itself gets slower. The
 * bound is the target itself, which a CI runner meets with a wide margin.
 */
describe('performance', () => {
    test('reads, previews and writes 10,000 contacts within the target', () => {
        const bytes = new TextEncoder().encode(synthetic(10_000));
        const started = performance.now();
        const batch = new Batch();
        batch.add('s.vcf', bytes);
        batch.preview({ profile: 'standard', fields: [...DEFAULT_FIELDS], delimiter: ',', bom: true }, 0, '');
        const file = batch.export({ profile: 'standard', fields: [...DEFAULT_FIELDS], delimiter: ',', bom: true });
        const elapsed = performance.now() - started;

        expect(batch.count()).toBe(10_000);
        expect(file.rows).toBe(10_000);
        expect(elapsed).toBeLessThan(5_000);
    }, 20_000);

    test('skips multi-megabyte photos without decoding them', () => {
        const bytes = new TextEncoder().encode(largePhotos(4));
        const started = performance.now();
        const batch = new Batch();
        batch.add('photos.vcf', bytes);
        const elapsed = performance.now() - started;

        expect(batch.count()).toBe(3);
        expect(batch.summary().diagnostics.filter((d) => d.code === 'photo-skipped')).toHaveLength(3);
        expect(elapsed).toBeLessThan(2_000);
    }, 20_000);
});
