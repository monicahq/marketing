import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { overview } from '../../source/_assets/js/tools/contact-engine/viewer/overview';
import { ViewerSession } from '../../source/_assets/js/tools/contact-engine/viewer/session';

async function sections(name: string, index = 0) {
    const session = new ViewerSession();
    await session.add(name, new Uint8Array(readFileSync(join(import.meta.dirname, '../fixtures/viewer', name))));
    const record = session.index()[index]?.record;

    return record === undefined ? [] : overview(record);
}

const rows = (all: Awaited<ReturnType<typeof sections>>, key: string) => all.find((section) => section.key === key)?.rows.map((row) => [row.labelKey, row.value, row.label]);

describe('Overview sections (product spec §3.4)', () => {
    test('Alice Martin: every repeated value, with the file’s own labels', async () => {
        const all = await sections('icloud-groups.vcf');

        expect(all.map((section) => section.key)).toEqual(['identity', 'contact', 'work', 'addresses', 'dates', 'websites', 'relationships', 'notes', 'media', 'metadata']);
        expect(rows(all, 'contact')).toEqual([
            ['email', 'alice.martin@example.com', 'home'],
            ['email', 'alice@studionorth.example', 'work'],
            ['phone', '+1 514-555-0101', 'Mobile'],
            ['phone', '+1 514-555-0144', 'work, voice'],
            ['impp', 'skype:alice.martin', 'HOME'],
        ]);
        expect(rows(all, 'work')).toEqual([
            ['company', 'Studio North', ''],
            ['department', 'Design', ''],
            ['title', 'Lead designer', ''],
        ]);
        expect(rows(all, 'relationships')).toEqual([['related', 'Théo Martin', 'Brother']]);
        expect(rows(all, 'websites')).toEqual([['website', 'https://alicemartin.example/portfolio', 'Portfolio']]);
        expect(rows(all, 'addresses')?.[0]?.[1]).toBe('4410 Av. du Parc\nMontréal QC H2V 4E7\nCanada');
    });

    test('a birthday without a year gets none, and notes keep their line breaks', async () => {
        const all = await sections('icloud-groups.vcf');
        const birthday = all.find((section) => section.key === 'dates')?.rows[0];

        expect(birthday?.date).toEqual({ month: 3, day: 12 });
        expect(rows(all, 'notes')?.[0]?.[1]).toBe('Met at Camille’s wedding in Lyon.\nPrefers a text to a call.\nAllergic to peanuts.');
        expect(rows(all, 'notes')?.[1]).toEqual(['categories', 'Friends, Montréal', '']);
    });

    test('vCard 4.0 RELATED, LABEL and ANNIVERSARY', async () => {
        const all = await sections('icloud-groups.vcf', 1);

        expect(rows(all, 'relationships')).toEqual([['related', 'urn:uuid:03a0e51f-d1aa-4385-8a53-e29025acd8af', 'spouse']]);
        expect(rows(all, 'addresses')).toEqual([['addressLabel', '1 Harbour St\nToronto', 'work']]);
        expect(all.find((section) => section.key === 'dates')?.rows[0]).toMatchObject({ labelKey: 'anniversary', date: { year: 2015, month: 6, day: 20 } });
    });

    test('an invalid date is shown as written, with a note', async () => {
        const all = await sections('broken.vcf', 2);

        expect(all.find((section) => section.key === 'dates')?.rows[0]).toEqual({ labelKey: 'birthday', label: '', value: '2023-02-30', noteKey: 'invalidDate' });
        expect(all.find((section) => section.key === 'media')?.rows[0]?.noteKey).toBe('photo.uri');
    });

    test('sections with nothing in them are left out; an unreadable record has none', async () => {
        expect((await sections('lf-only.vcf', 1)).map((section) => section.key)).toEqual(['identity', 'metadata']);
        expect(await sections('broken.vcf', 1)).toEqual([]);
    });
});
