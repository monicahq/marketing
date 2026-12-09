import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { Batch, PAGE_SIZE } from '../../source/_assets/js/tools/contact-engine/batch';
import { quote } from '../../source/_assets/js/tools/contact-engine/csv';
import { buildSchema, TooManyColumns } from '../../source/_assets/js/tools/contact-engine/schema';
import { matches } from '../../source/_assets/js/tools/contact-engine/search';
import { OUTLOOK_HEADERS } from '../../source/_assets/js/tools/contact-engine/profiles/outlook';
import { DEFAULT_FIELDS, FIELD_KEYS, LIMITS, type Contact, type ExportOptions } from '../../source/_assets/js/tools/contact-engine/types';
import { synthetic } from '../../scripts/fixtures/synthetic.mjs';

const fixtures = join(import.meta.dirname, '../fixtures');
const read = (name: string) => new Uint8Array(readFileSync(join(fixtures, 'vcard', name)));
const encode = (text: string) => new TextEncoder().encode(text);
const standard: ExportOptions = { profile: 'standard', fields: [...DEFAULT_FIELDS], delimiter: ',', bom: true };

function csvHeader(path: string): string[] {
    const text = readFileSync(join(fixtures, 'presets', path), 'utf8').split(/\r?\n/)[0] ?? '';

    return text.split(',');
}

describe('Batch', () => {
    test('keeps files and contacts in order, duplicates included', () => {
        const batch = new Batch();
        batch.add('b.vcf', encode('BEGIN:VCARD\nFN:B1\nEND:VCARD\nBEGIN:VCARD\nFN:B2\nEND:VCARD'));
        batch.add('a.vcf', encode('BEGIN:VCARD\nFN:A1\nEND:VCARD\nBEGIN:VCARD\nFN:A1\nEND:VCARD'));
        expect(batch.contacts().map((c) => c.name.formatted)).toEqual(['B1', 'B2', 'A1', 'A1']);
    });

    test('removes one file and keeps the others', () => {
        const batch = new Batch();
        const first = batch.add('one.vcf', read('google.vcf'));
        batch.add('two.vcf', read('rtl-cjk.vcf'));
        batch.remove(first.index);
        expect(batch.summary().files.map((file) => file.name)).toEqual(['two.vcf']);
        expect(batch.count()).toBe(3);
    });

    test('keeps the contacts of a good file beside a bad one', () => {
        const batch = new Batch();
        batch.add('list.vcf', read('not-a-vcard.vcf'));
        batch.add('google.vcf', read('google.vcf'));
        const summary = batch.summary();
        expect(summary.files.map((file) => file.failed)).toEqual([true, false]);
        expect(summary.contacts).toBe(2);
        expect(summary.diagnostics[0]).toEqual({ severity: 'error', code: 'file-not-vcard', fileIndex: 0 });
    });

    test('refuses a file over the size limit, and the 51st file', () => {
        const batch = new Batch();
        expect(batch.refusal(LIMITS.bytes + 1)).toBe('file-too-large');

        for (let i = 0; i < LIMITS.files; i++) {
            batch.add(`${i}.vcf`, encode('BEGIN:VCARD\nFN:A\nEND:VCARD'));
        }

        expect(batch.refusal(10)).toBe('too-many-files');
        const refused = batch.refuse('extra.vcf', 10, 'too-many-files');
        expect(refused.failed).toBe(true);
        expect(batch.count()).toBe(LIMITS.files);
    });

    test('counts the size of the files it read, not of those it refused', () => {
        const batch = new Batch();
        batch.refuse('huge.vcf', LIMITS.bytes + 1, 'file-too-large');
        expect(batch.refusal(LIMITS.bytes - 10)).toBeNull();
        batch.add('half.vcf', new Uint8Array(LIMITS.bytes / 2));
        expect(batch.refusal(LIMITS.bytes / 2)).toBeNull();
        expect(batch.refusal(LIMITS.bytes / 2 + 1)).toBe('file-too-large');
    });

    test('stops at the contact limit and says where', () => {
        const batch = new Batch();
        batch.add('big.vcf', encode(synthetic(LIMITS.contacts)));
        batch.add('more.vcf', encode(synthetic(3)));
        const summary = batch.summary();
        expect(summary.contacts).toBe(LIMITS.contacts);
        expect(summary.diagnostics.at(-1)).toEqual({ severity: 'error', code: 'too-many-contacts', fileIndex: 1, recordIndex: 1 });
    }, 30_000);

    test('previews with the same cells as the download', () => {
        const batch = new Batch();
        batch.add('apple.vcf', read('apple-icloud.vcf'));
        const preview = batch.preview(standard, 0, '');
        const lines = new TextDecoder().decode(batch.export(standard).bytes).replace(/^﻿/, '').split('\r\n');
        expect(lines[0]).toBe(preview.headers.join(','));
        preview.rows.forEach((row, i) => expect(row.map((cell) => quote(cell, ',')).join(',')).toBe(lines[i + 1]));
    });

    test('pages twenty rows at a time and numbers them in the whole export', () => {
        const batch = new Batch();
        batch.add('s.vcf', encode(synthetic(45)));
        expect(batch.preview(standard, 0, '').rows).toHaveLength(PAGE_SIZE);
        const last = batch.preview(standard, 2, '');
        expect(last.rows).toHaveLength(5);
        expect(last.rowNumbers).toEqual([41, 42, 43, 44, 45]);
        expect(batch.preview(standard, 99, '')).toMatchObject({ page: 2, pages: 3 });
        expect(batch.preview(standard, 99, '').rowNumbers[0]).toBe(41);
        expect(batch.preview(standard, 0, 'nobody at all')).toMatchObject({ page: 0, pages: 1, rows: [], matches: 0 });
    });

    test('searches the preview only', () => {
        const batch = new Batch();
        batch.add('apple.vcf', read('apple-icloud.vcf'));
        const preview = batch.preview(standard, 0, 'theo');
        expect(preview.matches).toBe(1);
        expect(preview.total).toBe(3);
        expect(preview.rowNumbers).toEqual([2]);
        expect(batch.export(standard).rows).toBe(3);
    });

    test('counts the contacts a preset cannot hold whole', () => {
        const batch = new Batch();
        batch.add('many.vcf', read('many-values.vcf'));
        expect(batch.preview({ ...standard, profile: 'outlook' }, 0, '').presetDropped).toBe(1);
        expect(batch.preview({ ...standard, profile: 'google' }, 0, '').presetDropped).toBe(1);
        expect(batch.preview(standard, 0, '').presetDropped).toBe(0);
    });

    test('names each profile’s file', () => {
        const batch = new Batch();
        batch.add('g.vcf', read('google.vcf'));
        expect(['standard', 'google', 'outlook'].map((profile) => batch.export({ ...standard, profile } as ExportOptions).filename)).toEqual([
            'contacts.csv',
            'contacts-google.csv',
            'contacts-outlook.csv',
        ]);
    });
});

describe('schemas', () => {
    test('Standard follows the field order, whatever order the fields are given in', () => {
        const batch = new Batch();
        batch.add('g.vcf', read('google.vcf'));
        const reversed = [...FIELD_KEYS].reverse();
        const headers = buildSchema({ ...standard, fields: reversed }, batch.contacts()).columns.map((column) => column.header);
        expect(headers.slice(0, 3)).toEqual(['First Name', 'Last Name', 'Middle Name']);
        expect(headers.at(-1)).toBe('UID');
    });

    test('Standard writes no column for an empty selection', () => {
        expect(buildSchema({ ...standard, fields: [] }, []).columns).toEqual([]);
    });

    test('refuses more columns than the limit rather than cutting any', () => {
        const contact = new Batch();
        const emails = Array.from({ length: 260 }, (_, i) => `EMAIL:${i}@example.com`).join('\n');
        contact.add('wide.vcf', encode(`BEGIN:VCARD\nFN:Wide\n${emails}\nEND:VCARD`));
        expect(() => buildSchema(standard, contact.contacts())).toThrow(TooManyColumns);
    });

    test("Outlook's header row is Microsoft's sample, exactly", () => {
        expect([...OUTLOOK_HEADERS]).toEqual(csvHeader('outlook-sample.csv'));
        expect(buildSchema({ ...standard, profile: 'outlook' }, []).columns.map((c) => c.header)).toEqual([...OUTLOOK_HEADERS]);
    });

    test("Google's headers are the template's names, in the template's order", () => {
        const template = csvHeader('google-template.csv');
        const batch = new Batch();
        ['many-values.vcf', 'thunderbird.vcf', 'apple-icloud.vcf'].forEach((name) => batch.add(name, read(name)));
        const headers = buildSchema({ ...standard, profile: 'google' }, batch.contacts()).columns.map((c) => c.header.replace(/ \d+ - /, ' 1 - '));
        const unique = [...new Set(headers)];
        const positions = unique.map((header) => template.indexOf(header));
        expect(positions.filter((position) => position === -1)).toEqual([]);
        expect(positions).toEqual([...positions].sort((a, b) => a - b));
    });
});

describe('search', () => {
    const batch = new Batch();
    batch.add('apple.vcf', read('apple-icloud.vcf'));
    const [alice, theo] = batch.contacts() as [Contact, Contact];

    test.each([
        ['ALICE', alice],
        ['martin', alice],
        ['claire martin', alice],
        ['studio@example', alice],
        ['theo', theo],
        ['Théo', theo],
        ['5550101', alice],
        ['(514) 555', alice],
        ['+33 6', theo],
    ])('%j finds the contact', (query, contact) => {
        expect(matches(contact, query)).toBe(true);
    });

    test('an empty query finds everyone, a stranger nobody', () => {
        expect(matches(alice, '  ')).toBe(true);
        expect(matches(alice, 'zzz')).toBe(false);
        expect(matches(theo, '55')).toBe(false);
    });
});
