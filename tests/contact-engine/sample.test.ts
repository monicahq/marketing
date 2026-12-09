import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { expect, test } from 'vitest';
import { Batch } from '../../source/_assets/js/tools/contact-engine/batch';

// The file behind "Try it with a sample file": every contact is read, and it
// shows one note of each kind a first visit should see.
test('the sample file converts, with a photo and a field left out', () => {
    const batch = new Batch();
    batch.add('sample.vcf', new Uint8Array(readFileSync(join(import.meta.dirname, '../../source/assets/tools/vcard-sample.vcf'))));
    const summary = batch.summary();
    expect(summary.contacts).toBe(6);
    expect(summary.skipped).toBe(0);
    expect(summary.diagnostics.map((d) => d.code)).toEqual(['photo-skipped', 'property-unmapped']);
    expect(batch.contacts().map((c) => c.name.formatted)).toEqual(['Alice Martin', 'Théo Dubois', 'Hana Tanaka', 'Jonas Weber', 'Lucía García', 'Chidi Okafor']);
});
