import { existsSync, readdirSync, readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { Batch } from '../../source/_assets/js/tools/contact-engine/batch';
import { FIELD_KEYS, type ExportOptions, type Profile } from '../../source/_assets/js/tools/contact-engine/types';

/**
 * Every fixture, converted to every profile, compared byte for byte with the
 * file in golden/. Standard CSV is written with every column, so that a
 * change to any column shows up here.
 *
 * A golden file is the reviewed output, not whatever the engine says today:
 * after a deliberate change, regenerate with `UPDATE_GOLDEN=1 npm test`, then
 * read the diff before committing it.
 */
const fixtures = join(import.meta.dirname, '../fixtures/vcard');
const golden = join(import.meta.dirname, 'golden');
const update = process.env.UPDATE_GOLDEN === '1';

const options: Record<Profile, ExportOptions> = {
    standard: { profile: 'standard', fields: [...FIELD_KEYS], delimiter: ',', bom: true },
    google: { profile: 'google', fields: [], delimiter: ',', bom: false },
    outlook: { profile: 'outlook', fields: [], delimiter: ',', bom: true },
};

function compare(path: string, actual: Uint8Array | string): void {
    const bytes = typeof actual === 'string' ? new TextEncoder().encode(actual) : actual;

    if (update || !existsSync(path)) {
        writeFileSync(path, bytes);
    }

    expect(Buffer.from(bytes).equals(readFileSync(path)), `${path} differs`).toBe(true);
}

const names = readdirSync(fixtures).filter((name) => name.endsWith('.vcf'));

describe.each(names)('%s', (name) => {
    const batch = new Batch();
    batch.add(name, new Uint8Array(readFileSync(join(fixtures, name))));
    const base = name.replace(/\.vcf$/, '');

    test('summary', () => {
        compare(join(golden, `${base}.summary.json`), JSON.stringify(batch.summary(), null, 2) + '\n');
    });

    test.each(Object.keys(options) as Profile[])('%s', (profile) => {
        if (batch.count() === 0) {
            return;
        }

        compare(join(golden, `${base}.${profile}.csv`), batch.export(options[profile]).bytes);
    });
});
