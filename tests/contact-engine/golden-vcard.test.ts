import { existsSync, readdirSync, readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import ICAL from 'ical.js';
import { describe, expect, test } from 'vitest';
import { CsvBatch } from '../../source/_assets/js/tools/contact-engine/csv-batch';
import type { VCardVersion } from '../../source/_assets/js/tools/contact-engine/types';

/**
 * Every CSV fixture, mapped automatically and converted to every version,
 * compared byte for byte with the file in golden-vcard/. 3.0 and 4.0 are also
 * read by ical.js, a parser we did not write (specs/009-csv-to-vcard/
 * research.md R11). Dates written day first are read as such, so the
 * ambiguous fixture shows its dates rather than none.
 *
 * Regenerate after a deliberate change with `UPDATE_GOLDEN=1 npm test`, and
 * read the diff before committing it.
 */
const fixtures = join(import.meta.dirname, '../fixtures/csv');
const golden = join(import.meta.dirname, 'golden-vcard');
const update = process.env.UPDATE_GOLDEN === '1';
const versions: VCardVersion[] = ['2.1', '3.0', '4.0'];

const names = readdirSync(fixtures).filter((name) => /\.(csv|tsv)$/.test(name));

describe.each(names)('%s', (name) => {
    const batch = new CsvBatch();
    batch.add(name, new Uint8Array(readFileSync(join(fixtures, name))));

    test.each(versions)('%s', (version) => {
        const options = { version, dateFormat: 'dmy' as const, nameFallback: true };
        const summary = batch.summary(options);

        if (summary.eligible === 0) {
            expect(() => batch.export(options, true)).toThrow();
            return;
        }

        const { bytes } = batch.export(options, true);
        const path = join(golden, `${name.replace(/\.(csv|tsv)$/, '')}.${version}.vcf`);

        if (update || !existsSync(path)) {
            writeFileSync(path, bytes);
        }

        expect(Buffer.from(bytes).equals(readFileSync(path)), `${path} differs`).toBe(true);

        const text = new TextDecoder().decode(bytes);

        expect(text.split('\r\n').slice(0, -1).every((line) => new TextEncoder().encode(line).length <= 76)).toBe(true);
        expect(text.match(/^BEGIN:VCARD\r$/gm)?.length ?? text.match(/^BEGIN:VCARD/gm)?.length).toBe(summary.eligible);

        if (version !== '2.1') {
            const parsed = ICAL.parse(text);
            const cards = (Array.isArray(parsed[0]) ? parsed : [parsed]) as unknown[];

            expect(cards).toHaveLength(summary.eligible);

            for (const card of cards) {
                expect(new ICAL.Component(card as never).getFirstPropertyValue('fn')).toBeTruthy();
            }
        }
    });
});
