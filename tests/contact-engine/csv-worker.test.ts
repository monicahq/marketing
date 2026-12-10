import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { syntheticCsv } from '../../scripts/fixtures/synthetic.mjs';
import { CsvBatch } from '../../source/_assets/js/tools/contact-engine/csv-batch';
import { DEFAULT_VCARD_OPTIONS, LIMITS, type Mapping } from '../../source/_assets/js/tools/contact-engine/types';
import { createHandler } from '../../source/_assets/js/tools/csv-to-vcard/handler';
import type { Reply, View } from '../../source/_assets/js/tools/csv-to-vcard/protocol';

const bytes = (name: string) => new Uint8Array(readFileSync(join(import.meta.dirname, '../fixtures/csv', name)));
const fixture = (name: string) => new File([bytes(name)], name);
const view: View = { options: DEFAULT_VCARD_OPTIONS, page: 0, query: '' };
const options = DEFAULT_VCARD_OPTIONS;

function batchOf(...names: string[]): CsvBatch {
    const batch = new CsvBatch();

    for (const name of names) {
        batch.add(name, bytes(name));
    }

    return batch;
}

describe('CsvBatch', () => {
    test('describes each file: delimiter, encoding, rows, columns', () => {
        const [file] = batchOf('semicolon-1252.csv').summary(options).files;

        expect(file).toMatchObject({ failed: false, rows: 2, options: { delimiter: ';', encoding: 'windows-1252', hasHeader: true } });
        expect(file?.columns.map((column) => column.heading)).toEqual(['Prénom', 'Nom', 'Courriel', 'Ville']);
        expect(file?.examples).toEqual(['Hélène', 'Lefèvre', 'helene@example.fr', 'Besançon']);
    });

    test('says the encoding was assumed', () => {
        expect(batchOf('semicolon-1252.csv').summary(options).diagnostics.map((d) => d.code)).toContain('encoding-assumed');
    });

    test('reads a tab-separated file and a UTF-16 one', () => {
        const summary = batchOf('contacts.tsv', 'utf16-bom.csv').summary(options);

        expect(summary.files.map((file) => [file.options.delimiter, file.options.encoding, file.contacts])).toEqual([
            ['\t', 'utf-8', 2],
            [',', 'utf-16le', 1],
        ]);
    });

    test('refuses a spreadsheet and a file whose quote never closes, keeping the others', () => {
        const summary = batchOf('report.xlsx', 'unterminated-quote.csv', 'common-headings.csv').summary(options);

        expect(summary.files.map((file) => file.failed)).toEqual([true, true, false]);
        expect(summary.diagnostics.filter((d) => d.severity === 'error').map((d) => [d.code, d.recordIndex])).toEqual([
            ['file-spreadsheet', undefined],
            ['csv-unterminated-quote', 2],
        ]);
        expect(summary.eligible).toBe(3);
    });

    test('reports rows too wide and too short, never moving a cell', () => {
        const batch = batchOf('ragged-rows.csv');
        const summary = batch.summary(options);

        // Rows of three different widths also leave the delimiter in doubt.
        expect(summary.diagnostics.map((d) => [d.code, d.recordIndex])).toEqual([
            ['delimiter-uncertain', undefined],
            ['row-too-wide', 2],
            ['row-too-short', 3],
        ]);
        expect(summary.needsAcknowledgement).toBe(true);
        expect(batch.preview(options, 0, '').rows.map((row) => row.emails)).toEqual([['rosa@example.com'], [], ['tess@example.com']]);
    });

    test('a file without headings maps nothing until the reader does', () => {
        const batch = new CsvBatch();
        batch.add('headerless.csv', bytes('headerless.csv'));
        const before = batch.summary(options);
        const [file] = before.files;

        batch.configure(file?.index ?? 0, { ...(file?.options ?? options), delimiter: ',', encoding: 'utf-8', hasHeader: false });

        const after = batch.summary(options);

        expect(after.files[0]).toMatchObject({ rows: 2, columns: [{ heading: '' }, { heading: '' }, { heading: '' }] });
        expect(after.eligible).toBe(0);
        expect(after.unmapped).toHaveLength(3);

        const schemaKey = after.files[0]?.schemaKey ?? '';
        batch.setMapping({
            schemaKey,
            columns: [
                { column: 0, target: { key: 'givenName' }, origin: 'manual' },
                { column: 1, target: { key: 'familyName' }, origin: 'manual' },
                { column: 2, target: { key: 'email', group: 1 }, origin: 'manual' },
            ],
        });

        expect(batch.summary(options)).toMatchObject({ eligible: 2, unmapped: [], needsAcknowledgement: false });
    });

    test('files with the same headings share one mapping; others get their own', () => {
        const batch = new CsvBatch();
        batch.add('a.csv', bytes('common-headings.csv'));
        batch.add('b.csv', bytes('common-headings.csv'));
        batch.add('c.csv', bytes('crm-export.csv'));
        const summary = batch.summary(options);

        expect(summary.mappings).toHaveLength(2);
        expect(summary.files[0]?.schemaKey).toBe(summary.files[1]?.schemaKey);
        expect(summary.eligible).toBe(8);
    });

    test('a collision blocks the export; an unassigned column needs a go-ahead', () => {
        const batch = batchOf('crm-export.csv');
        const summary = batch.summary(options);

        expect(summary.unmapped.map((u) => [u.column, u.rows])).toEqual([
            [0, 2],
            [2, 1],
            [6, 1],
        ]);
        expect(() => batch.export(options, false)).toThrow('not-acknowledged');
        expect(batch.export(options, true).contacts).toBe(2);

        const mapping = summary.mappings[0] as Mapping;
        batch.setMapping({ ...mapping, columns: [{ column: 6, target: { key: 'company' }, origin: 'manual' }] });

        expect(batch.summary(options).problems.map((p) => p.column)).toEqual([5, 6]);
        expect(() => batch.export(options, true)).toThrow('mapping-blocked');
    });

    test('a mapping from the page cannot name a property outside the registry', () => {
        const batch = batchOf('common-headings.csv');
        const mapping = batch.summary(options).mappings[0] as Mapping;

        batch.setMapping({
            schemaKey: mapping.schemaKey,
            columns: [
                { column: 0, target: { key: 'X-EVIL' as never }, origin: 'manual' },
                { column: 2, target: { key: 'email', group: 1e9, fixedType: 'pager' as never }, origin: 'manual' },
            ],
        });

        expect(batch.summary(options).mappings[0]?.columns.slice(0, 3).map((c) => c.target)).toEqual([null, { key: 'familyName' }, { key: 'email', group: 1 }]);
    });

    test('the reader’s CSV settings read the file again, the mapping kept while the headings match', () => {
        const batch = batchOf('semicolon-1252.csv');
        const index = batch.summary(options).files[0]?.index ?? 0;

        batch.configure(index, { delimiter: ';', encoding: 'utf-8', hasHeader: true });
        expect(batch.summary(options).files[0]?.columns[0]?.heading).toBe('Pr�nom');

        batch.configure(index, { delimiter: ';', encoding: 'windows-1252', hasHeader: true });
        expect(batch.summary(options).eligible).toBe(2);
        expect(batch.summary(options).files[0]?.columns[0]?.heading).toBe('Prénom');
    });

    test('the date format and the version change what the preview shows', () => {
        const batch = batchOf('ambiguous-dates.csv');

        expect(batch.preview(options, 0, '').rows.map((row) => row.birthday)).toEqual(['', '', '1992-07-08', '', '']);
        // 12/30/85 too: until a format is chosen, its two-digit year is not even looked at.
        expect(batch.summary(options).counts['date-ambiguous']).toBe(4);

        const dmy = { ...options, dateFormat: 'dmy' as const };
        expect(batch.preview(dmy, 0, '').rows.map((row) => row.birthday)).toEqual(['1990-04-03', '1988-12-25', '1992-07-08', '', '']);

        const partial = batchOf('partial-dates.csv');
        expect(partial.summary({ ...options, version: '4.0', dateFormat: 'dmy' }).counts['date-partial-unsupported']).toBeUndefined();
        expect(partial.summary({ ...options, dateFormat: 'dmy' }).counts['date-partial-unsupported']).toBe(3);
    });

    test('the fallback name is off by default and counted when on', () => {
        const batch = batchOf('email-only.csv');

        // The fourth row is blank: counted as blank, not skipped.
        expect(batch.summary(options)).toMatchObject({ eligible: 0, skipped: 3 });
        expect(batch.summary({ ...options, nameFallback: true })).toMatchObject({ eligible: 3, skipped: 0, generatedNames: 3 });
    });

    test('the search filters the preview and nothing else', () => {
        const batch = batchOf('common-headings.csv');

        expect(batch.preview(options, 0, 'chloe')).toMatchObject({ matches: 1, total: 3, rows: [{ name: 'Chloé Dupont', position: 3 }] });
        expect(batch.export(options, true).contacts).toBe(3);
    });

    test('stops at the row limit across files, and says so', () => {
        const batch = new CsvBatch();
        const big = new TextEncoder().encode(syntheticCsv(LIMITS.contacts - 1));

        batch.add('big.csv', big);
        batch.add('more.csv', bytes('common-headings.csv'));

        const summary = batch.summary(options);

        expect(summary.rows).toBe(LIMITS.contacts);
        expect(summary.diagnostics.map((d) => d.code)).toContain('too-many-rows');
    });

    test('10,000 rows map and write quickly', () => {
        const started = performance.now();
        const batch = new CsvBatch();

        batch.add('synthetic.csv', new TextEncoder().encode(syntheticCsv(10_000)));
        const { contacts } = batch.export(options, true);

        expect(contacts).toBe(10_000);
        expect(performance.now() - started).toBeLessThan(5_000);
    });
});

describe('worker handler', () => {
    function setUp() {
        const replies: Reply[] = [];
        const handle = createHandler((reply) => replies.push(reply));

        return { replies, handle, last: () => replies.at(-1) };
    }

    test('answers add with progress, then the state, under the request id', async () => {
        const { replies, handle, last } = setUp();
        await handle({ type: 'add', id: 4, view, files: [fixture('common-headings.csv'), fixture('crm-export.csv')] });

        expect(replies.filter((r) => r.type === 'progress').every((r) => r.id === 4)).toBe(true);
        expect(last()).toMatchObject({ type: 'state', id: 4, summary: { eligible: 5 }, preview: { total: 5, rows: { length: 5 } } });
    });

    test('refuses a file over the limit without reading it', async () => {
        const { handle, last } = setUp();
        const huge = new File([], 'huge.csv');
        Object.defineProperty(huge, 'size', { value: LIMITS.bytes + 1 });
        huge.arrayBuffer = () => {
            throw new Error('read');
        };

        await handle({ type: 'add', id: 1, view, files: [huge] });
        expect(last()).toMatchObject({ type: 'state', summary: { files: [{ name: 'huge.csv', failed: true }], diagnostics: [{ code: 'file-too-large' }] } });
    });

    test('exports a transferable file, or says why not', async () => {
        const { handle, last } = setUp();
        await handle({ type: 'add', id: 1, view, files: [fixture('crm-export.csv')] });

        await handle({ type: 'export', id: 2, options, acknowledged: false });
        expect(last()).toEqual({ type: 'error', id: 2, code: 'not-acknowledged' });

        await handle({ type: 'export', id: 3, options, acknowledged: true });
        const reply = last();

        expect(reply).toMatchObject({ type: 'export', id: 3, filename: 'contacts.vcf', contacts: 2 });
        expect(new TextDecoder().decode((reply as { bytes: ArrayBuffer }).bytes)).toMatch(/^BEGIN:VCARD\r\nVERSION:3\.0\r\n/);
    });

    test('runs the automatic mapping again, keeping or resetting the reader’s choices', async () => {
        const { handle, last } = setUp();
        await handle({ type: 'add', id: 1, view, files: [fixture('crm-export.csv')] });
        const mapping = (last() as { summary: { mappings: Mapping[] } }).summary.mappings[0] as Mapping;

        await handle({ type: 'map', id: 2, view, mapping: { ...mapping, columns: [{ column: 4, target: { key: 'note' }, origin: 'manual' }] } });
        await handle({ type: 'suggest', id: 3, view, schemaKey: mapping.schemaKey, keepManual: true });
        expect((last() as { summary: { mappings: Mapping[] } }).summary.mappings[0]?.columns[4]?.target).toEqual({ key: 'note' });

        await handle({ type: 'suggest', id: 4, view, schemaKey: mapping.schemaKey, keepManual: false });
        expect((last() as { summary: { mappings: Mapping[] } }).summary.mappings[0]?.columns[4]?.target).toEqual({ key: 'phone', group: 1, fixedType: 'cell' });
    });

    test('never reaches for the network', () => {
        const source = ['handler.ts', 'worker.ts'].map((name) => readFileSync(join(import.meta.dirname, '../../source/_assets/js/tools/csv-to-vcard', name), 'utf8')).join('\n');

        expect(source).not.toMatch(/fetch\(|XMLHttpRequest|WebSocket|sendBeacon|importScripts/);
    });
});
