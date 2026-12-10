import { readdirSync, readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { Batch } from '../../source/_assets/js/tools/contact-engine/batch';
import { CsvBatch } from '../../source/_assets/js/tools/contact-engine/csv-batch';
import { readCsv } from '../../source/_assets/js/tools/contact-engine/csv-read';
import { FIELD_KEYS, type ExportOptions, type VCardVersion } from '../../source/_assets/js/tools/contact-engine/types';
import { allowedTypes, KNOWN_TYPES, TYPE_SYNONYMS } from '../../source/_assets/js/tools/contact-engine/vcard/profiles';

/**
 * The circle (specs/009-csv-to-vcard/research.md R12): every vCard fixture of
 * the first converter, written as Standard CSV, read back by this one into
 * vCards, and written as Standard CSV again. The two CSV files must agree,
 * cell for cell, except for what the vCard version written cannot carry,
 * which the converter warns about: labels and types the version does not
 * define, and, below 4.0, partial dates, nicknames, categories and
 * anniversaries.
 */
const fixtures = join(import.meta.dirname, '../fixtures/vcard');
const standard: ExportOptions = { profile: 'standard', fields: [...FIELD_KEYS], delimiter: ',', bom: true };
const names = readdirSync(fixtures).filter((name) => name.endsWith('.vcf') && name !== 'not-a-vcard.vcf');

function toCsv(name: string, bytes: Uint8Array): Uint8Array {
    const batch = new Batch();
    batch.add(name, bytes);

    return batch.export(standard).bytes;
}

function table(bytes: Uint8Array): string[][] {
    return readCsv(new TextDecoder().decode(bytes), ',').records.map((record) => record.cells);
}

/** A type cell as the version can carry it: its known types that the version writes, and `pref`. */
function expectedType(cell: string, kind: 'email' | 'phone' | 'address' | 'url', version: VCardVersion): string {
    const words = cell.split(', ').filter((word) => word !== '');
    const pref = words.includes('pref');
    const rest = words.filter((word) => word !== 'pref').map((word) => TYPE_SYNONYMS[word] ?? word);
    const allowed = allowedTypes(version, kind);
    const kept = rest.every((word) => KNOWN_TYPES.has(word)) ? rest.filter((word) => allowed.has(word)) : [];

    return [...kept, ...(pref ? ['pref'] : [])].join(', ');
}

/** A full ISO date that exists on the calendar. */
function realDate(cell: string): boolean {
    const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(cell);

    if (match === null) {
        return false;
    }

    const date = new Date(Date.UTC(Number(match[1]), Number(match[2]) - 1, Number(match[3])));

    return date.toISOString().startsWith(cell);
}

function kindOf(header: string): 'email' | 'phone' | 'address' | 'url' | null {
    const match = /^(Email|Phone|Website|Address) \d+ Type$/.exec(header);

    return match === null ? null : (({ Email: 'email', Phone: 'phone', Website: 'url', Address: 'address' }) as const)[match[1] as 'Email'];
}

describe.each(names)('%s', (name) => {
    const first = toCsv(name, new Uint8Array(readFileSync(join(fixtures, name))));

    test.each<VCardVersion>(['4.0', '3.0'])('round trip through vCard %s', (version) => {
        const csv = new CsvBatch();
        csv.add('contacts.csv', first);

        const summary = csv.summary({ version, dateFormat: 'iso', nameFallback: false });

        expect(summary.problems).toEqual([]);
        expect(summary.unmapped).toEqual([]);

        const vcf = csv.export({ version, dateFormat: 'iso', nameFallback: false }, true).bytes;
        const before = table(first);
        const after = table(toCsv('back.vcf', vcf));
        const header = before[0] ?? [];
        const expected = before.map((row, r) =>
            r === 0
                ? row
                : row.map((cell, c) => {
                      const column = header[c] ?? '';
                      const kind = kindOf(column);

                      if (kind !== null) return cell === '' ? '' : expectedType(cell, kind, version);
                      if (version === '3.0' && ['Nickname', 'Anniversary', 'Categories'].includes(column)) return column === 'Anniversary' ? '' : cell;
                      // A full date survives every version; 4.0 keeps the rest too, as partial or text dates,
                      // except dates written with separators, which wait for the reader to choose a format.
                      if (column === 'Birthday' && !realDate(cell)) {
                          const iso = /^'?(?:--\d{2}(?:-\d{2})?|---\d{2}|\d{4}(?:-\d{2})?)$/.test(cell);

                          return version === '3.0' || (!iso && /^[\d\s/.'-]+$/.test(cell)) ? '' : cell;
                      }

                      return cell;
                  }),
        );

        // A row the second pass skipped (a card with no name) is a row fewer.
        expect(after.length).toBe(1 + summary.eligible);

        // Columns the first pass had but the second has nothing for (a type no value keeps) may disappear.
        const keep = (rows: string[][]) => rows.map((row) => Object.fromEntries((after[0] ?? []).map((h) => [h, row[header.indexOf(h)] ?? ''])));
        const lost = header.filter((h) => !(after[0] ?? []).includes(h));

        expect(lost.every((h) => expected.slice(1).every((row) => (row[header.indexOf(h)] ?? '') === ''))).toBe(true);
        expect(after.slice(1).map((row) => Object.fromEntries((after[0] ?? []).map((h, i) => [h, row[i] ?? ''])))).toEqual(
            keep(expected.slice(1)).filter((_, i) => summary.eligible === before.length - 1 || i < summary.eligible),
        );
    });
});
