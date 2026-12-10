import { describe, expect, test } from 'vitest';
import { indexRecord, initials, runQuery, type IndexEntry } from '../../source/_assets/js/tools/contact-engine/viewer/query';
import { ViewerSession } from '../../source/_assets/js/tools/contact-engine/viewer/session';
import type { ViewerQuery } from '../../source/_assets/js/tools/contact-engine/viewer/types';

const card = (...lines: string[]) => ['BEGIN:VCARD', 'VERSION:3.0', ...lines, 'END:VCARD'].join('\r\n');

async function index(...cards: string[]): Promise<IndexEntry[]> {
    const session = new ViewerSession();
    await session.add('a.vcf', new TextEncoder().encode(cards.join('\r\n') + '\r\n'));

    return session.index();
}

const query = (overrides: Partial<ViewerQuery> = {}): ViewerQuery => ({ search: '', sort: 'original', direction: 'asc', filters: [], limit: 100, ...overrides });
const names = (entries: IndexEntry[], q: Partial<ViewerQuery>, selected: string | null = null, locale = 'en') => runQuery(entries, query(q), selected, locale).rows.map((row) => row.name);

const people = [
    card('FN:Elise Fabre', 'N:Fabre;Elise;;;', 'TEL:06 12 34 56 78', 'EMAIL:elise@example.fr', 'BDAY:--0312'),
    card('FN:Élise Martin', 'N:Martin;Élise;;;', 'ORG:Studio North', 'TEL:+33 7 00 00 00 00'),
    card('FN:Zoé Bernard', 'N:Bernard;Zoé;;;', 'NICKNAME:Zozo', 'EMAIL:zoe@example.com', 'BDAY:1990-01-01'),
    card('EMAIL:deliveries@example.com'),
    card('FN:Ελένη Παππά', 'N:Παππά;Ελένη;;;', 'ORG:Atelier Lune'),
    card('FN:山田 太郎', 'N:山田;太郎;;;', 'BDAY:2023-02-30'),
];

describe('search (R6)', () => {
    test('every term must match, ignoring case and accents; phones by digits', async () => {
        const entries = await index(...people);

        expect(names(entries, { search: 'elise' })).toEqual(['Elise Fabre', 'Élise Martin']);
        expect(names(entries, { search: 'ÉLISE 0612' })).toEqual(['Elise Fabre']);
        expect(names(entries, { search: '06 12 34' })).toEqual(['Elise Fabre']);
        expect(names(entries, { search: 'elise studio' })).toEqual(['Élise Martin']);
        expect(names(entries, { search: 'zozo' })).toEqual(['Zoé Bernard']);
        expect(names(entries, { search: 'deliveries' })).toEqual(['']);
        expect(names(entries, { search: 'ελένη' })).toEqual(['Ελένη Παππά']);
        expect(names(entries, { search: '山田' })).toEqual(['山田 太郎']);
        expect(names(entries, { search: 'nobody' })).toEqual([]);
    });

    test('notes are not searched', async () => {
        const entries = await index(card('FN:Ann', 'NOTE:secret word'));

        expect(names(entries, { search: 'secret' })).toEqual([]);
    });
});

describe('sort', () => {
    test('by name with the page’s collation, missing values last both ways, ties in file order', async () => {
        const entries = await index(...people);

        expect(names(entries, { sort: 'lastName' })).toEqual(['Zoé Bernard', 'Elise Fabre', 'Élise Martin', 'Ελένη Παππά', '山田 太郎', '']);
        expect(names(entries, { sort: 'lastName', direction: 'desc' }).at(-1)).toBe('');
        expect(names(entries, { sort: 'company' })).toEqual(['Ελένη Παππά', 'Élise Martin', 'Elise Fabre', 'Zoé Bernard', '', '山田 太郎']);
    });

    test('original order is the file’s, and sorting changes no identity', async () => {
        const entries = await index(...people);
        const before = entries.map((e) => e.record.id);

        names(entries, { sort: 'displayName', direction: 'desc' });
        expect(entries.map((e) => e.record.id)).toEqual(before);
        expect(names(entries, {})).toEqual(['Elise Fabre', 'Élise Martin', 'Zoé Bernard', '', 'Ελένη Παππά', '山田 太郎']);
    });
});

describe('filters', () => {
    test('OR within a group, AND across groups, AND with the search', async () => {
        const entries = await index(...people);

        expect(names(entries, { filters: ['email', 'phone'] })).toEqual(['Elise Fabre', 'Élise Martin', 'Zoé Bernard', '']);
        expect(names(entries, { filters: ['bday', 'noemail'] })).toEqual([]);
        expect(names(entries, { filters: ['phone', 'noemail'] })).toEqual(['Élise Martin']);
        expect(names(entries, { filters: ['issues'] })).toEqual(['山田 太郎']);
        expect(names(entries, { filters: ['bday'], search: 'zoe' })).toEqual(['Zoé Bernard']);
    });

    test('a yearless birthday counts, an invalid one does not', async () => {
        const entries = await index(...people);

        expect(names(entries, { filters: ['bday'] })).toEqual(['Elise Fabre', 'Zoé Bernard']);
    });

    test('counts are per filter, whatever is chosen, and the totals never change', async () => {
        const entries = await index(...people);
        const result = runQuery(entries, query({ search: 'elise', filters: ['email'] }), null, 'en');

        expect(result).toMatchObject({ count: 1, total: 6 });
        expect(result.filterCounts).toMatchObject({ email: 3, noemail: 3, phone: 2, nophone: 4, bday: 2, issues: 1 });
    });
});

describe('selection', () => {
    test('stays while visible, else moves to the first readable match, else none', async () => {
        const entries = await index(...people);
        const zoe = entries[2]?.record.id ?? '';

        expect(runQuery(entries, query({ sort: 'displayName' }), zoe, 'en').selected).toBe(zoe);
        expect(runQuery(entries, query({ search: 'elise' }), zoe, 'en').selected).toBe(entries[0]?.record.id);
        expect(runQuery(entries, query({ search: 'nobody' }), zoe, 'en').selected).toBeNull();
    });

    test('an unreadable record is never selected on its own', async () => {
        const entries = await index('BEGIN:VCARD\r\nVERSION:3.0\r\nFN:Broken', card('FN:Fine'));

        expect(runQuery(entries, query(), null, 'en').selected).toBe(entries[1]?.record.id);
    });

    test('the list sends `limit` rows and counts them all', async () => {
        const entries = await index(...Array.from({ length: 250 }, (_, i) => card(`FN:Person ${i}`)));
        const result = runQuery(entries, query({ limit: 100 }), null, 'en');

        expect(result.rows).toHaveLength(100);
        expect(result.count).toBe(250);
    });
});

test('initials come from the name only', () => {
    expect(initials('Alice Claire Martin')).toBe('AM');
    expect(initials('élise')).toBe('É');
    expect(initials('')).toBe('');
    expect(initials('(Work) 06')).toBe('W');
});

test('indexRecord does not read notes or custom properties', async () => {
    const entries = await index(card('FN:Ann', 'NOTE:hidden', 'X-FOO:hidden'));

    expect(indexRecord(entries[0]!.record, 'a.vcf').text).not.toContain('hidden');
});
