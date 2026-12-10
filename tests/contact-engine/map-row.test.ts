import { describe, expect, test } from 'vitest';
import { parseCsvDate, parseTypeCell } from '../../source/_assets/js/tools/contact-engine/csv-values';
import { unguardCell } from '../../source/_assets/js/tools/contact-engine/guard';
import { mapRow } from '../../source/_assets/js/tools/contact-engine/map-row';
import { type ColumnMapping, DEFAULT_VCARD_OPTIONS, type MappingTarget, type VCardOptions } from '../../source/_assets/js/tools/contact-engine/types';

const mapping = (...targets: (MappingTarget | null)[]): ColumnMapping[] => targets.map((target, column) => ({ column, target, origin: 'manual' }));
const row = (cells: string[], targets: ColumnMapping[], options: Partial<VCardOptions> = {}) =>
    mapRow({ recordIndex: 7, line: 9, cells }, targets, { ...DEFAULT_VCARD_OPTIONS, ...options }, 0);

describe('parseTypeCell', () => {
    test('types, names for types, and the preference', () => {
        expect(parseTypeCell('work, voice')).toEqual({ types: ['work', 'voice'] });
        expect(parseTypeCell('Mobile')).toEqual({ types: ['cell'] });
        expect(parseTypeCell('home, pref')).toEqual({ types: ['home'], preference: 1 });
        expect(parseTypeCell('* Home')).toEqual({ types: ['home'], preference: 1 });
    });

    test('anything else is a label, kept as written', () => {
        expect(parseTypeCell('iPhone, pref')).toEqual({ types: [], label: 'iPhone', preference: 1 });
        expect(parseTypeCell('Gaming')).toEqual({ types: [], label: 'Gaming' });
    });
});

describe('parseCsvDate', () => {
    test('reads ISO dates whatever the format', () => {
        expect(parseCsvDate('1990-03-14', 'iso')).toEqual({ date: { raw: '1990-03-14', year: 1990, month: 3, day: 14 } });
        expect(parseCsvDate('19900314', 'dmy')).toEqual({ date: { raw: '19900314', year: 1990, month: 3, day: 14 } });
        expect(parseCsvDate('--03-14', 'iso')).toEqual({ date: { raw: '--03-14', month: 3, day: 14 } });
        expect(parseCsvDate('1990-03', 'iso')).toEqual({ date: { raw: '1990-03', year: 1990, month: 3 } });
        expect(parseCsvDate('1990-03-14T08:00:00Z', 'iso')).toEqual({ date: { raw: '1990-03-14T08:00:00Z', year: 1990, month: 3, day: 14 } });
    });

    test('never guesses the order of day and month', () => {
        expect(parseCsvDate('03/04/1990', 'iso')).toEqual({ problem: 'date-ambiguous' });
        expect(parseCsvDate('25/12/1990', 'iso')).toEqual({ problem: 'date-ambiguous' });
        expect(parseCsvDate('03/04/1990', 'dmy')).toEqual({ date: { raw: '03/04/1990', year: 1990, month: 4, day: 3 } });
        expect(parseCsvDate('03.04.1990', 'mdy')).toEqual({ date: { raw: '03.04.1990', year: 1990, month: 3, day: 4 } });
        expect(parseCsvDate('14/03', 'dmy')).toEqual({ date: { raw: '14/03', month: 3, day: 14 } });
    });

    test('checks the calendar, leap years included', () => {
        expect(parseCsvDate('2000-02-29', 'iso')).toHaveProperty('date');
        expect(parseCsvDate('1900-02-29', 'iso')).toEqual({ problem: 'date-unreadable' });
        expect(parseCsvDate('31/02/2000', 'dmy')).toEqual({ problem: 'date-unreadable' });
        expect(parseCsvDate('--02-29', 'iso')).toHaveProperty('date');
        expect(parseCsvDate('1990-13-01', 'iso')).toEqual({ problem: 'date-unreadable' });
    });

    test('does not read two-digit years, serial numbers or words', () => {
        expect(parseCsvDate('12/30/85', 'mdy')).toEqual({ problem: 'date-unreadable' });
        expect(parseCsvDate('32874', 'iso')).toEqual({ problem: 'date-unreadable' });
        expect(parseCsvDate('March 14', 'iso')).toEqual({ problem: 'date-unreadable' });
    });

    test('an empty cell and Outlook’s 0/0/00 are no date', () => {
        expect(parseCsvDate('  ', 'iso')).toBeNull();
        expect(parseCsvDate('0/0/00', 'mdy')).toBeNull();
    });
});

describe('unguardCell', () => {
    test('removes only the apostrophe the formula guard adds', () => {
        expect(unguardCell("'=SUM(1)")).toBe('=SUM(1)');
        expect(unguardCell("'+33 6 12")).toBe('+33 6 12');
        expect(unguardCell("'til Tuesday")).toBe("'til Tuesday");
        expect(unguardCell('plain')).toBe('plain');
    });
});

describe('mapRow', () => {
    test('builds the display name from the parts, never splitting a full name', () => {
        const parts = row(['Ada', 'Lovelace'], mapping({ key: 'givenName' }, { key: 'familyName' }));
        const full = row(['Ada King Lovelace'], mapping({ key: 'fullName' }));

        expect(parts.contact?.name).toEqual({ given: 'Ada', family: 'Lovelace', formatted: 'Ada Lovelace' });
        expect(full.contact?.name).toEqual({ formatted: 'Ada King Lovelace' });
    });

    test('keeps phone numbers and postal codes as written', () => {
        const { contact } = row(['Ada', '0612345678', '+44 20 7946 0000', '01234'], mapping(
            { key: 'fullName' },
            { key: 'phone', group: 1 },
            { key: 'phone', group: 2, fixedType: 'cell' },
            { key: 'addressPostalCode', group: 1 },
        ));

        expect(contact?.phones).toEqual([{ value: '0612345678', types: [] }, { value: '+44 20 7946 0000', types: ['cell'] }]);
        expect(contact?.addresses).toEqual([{ value: { postalCode: '01234' }, types: [] }]);
    });

    test('a type column wins over a fixed type, and an empty one leaves it', () => {
        const targets = mapping({ key: 'fullName' }, { key: 'email', group: 1, fixedType: 'home' }, { key: 'emailType', group: 1 });

        expect(row(['A', 'a@example.com', 'work'], targets).contact?.emails).toEqual([{ value: 'a@example.com', types: ['work'] }]);
        expect(row(['A', 'a@example.com', ''], targets).contact?.emails).toEqual([{ value: 'a@example.com', types: ['home'] }]);
    });

    test('drops a label with a warning naming its column', () => {
        const result = row(['A', '+1 555', 'iPhone'], mapping({ key: 'fullName' }, { key: 'phone', group: 1 }, { key: 'phoneType', group: 1 }));

        expect(result.contact?.phones).toEqual([{ value: '+1 555', types: [] }]);
        expect(result.diagnostics).toEqual([{ severity: 'warning', code: 'label-dropped', fileIndex: 0, recordIndex: 7, column: 2 }]);
    });

    test('keeps a note’s white space and line breaks', () => {
        expect(row(['A', '  line one\r\nline two  '], mapping({ key: 'fullName' }, { key: 'note' })).contact?.notes).toEqual(['  line one\nline two  ']);
    });

    test('keeps every value of a repeatable target, in column order', () => {
        const { contact } = row(['A', 'x', 'y', 'Friends ::: Family'], mapping({ key: 'fullName' }, { key: 'note' }, { key: 'note' }, { key: 'category' }));

        expect(contact?.notes).toEqual(['x', 'y']);
        expect(contact?.categories).toEqual(['Friends', 'Family']);
    });

    test('skips a row with no name, unless the reader asked for a fallback', () => {
        const targets = mapping({ key: 'email', group: 1 }, { key: 'company' });

        expect(row(['a@example.com', ''], targets)).toMatchObject({ contact: null, diagnostics: [{ code: 'row-no-identity' }] });
        expect(row(['a@example.com', ''], targets, { nameFallback: true })).toMatchObject({ contact: { name: { formatted: 'a@example.com' } }, generatedName: true });
        expect(row(['a@example.com', 'Acme'], targets, { nameFallback: true }).contact?.name.formatted).toBe('Acme');
    });

    test('leaves out what the version cannot hold, naming the column', () => {
        const targets = mapping({ key: 'fullName' }, { key: 'nickname' }, { key: 'birthday' }, { key: 'anniversary' });
        const cells = ['A', 'Al', '--03-14', '2015-06-20'];

        expect(row(cells, targets, { version: '4.0' }).diagnostics).toEqual([]);
        expect(row(cells, targets, { version: '3.0' }).diagnostics.map((d) => [d.code, d.column])).toEqual([
            ['date-partial-unsupported', 2],
            ['property-unsupported', 3],
        ]);
        expect(row(cells, targets, { version: '2.1' }).diagnostics.map((d) => [d.code, d.column])).toEqual([
            ['property-unsupported', 1],
            ['date-partial-unsupported', 2],
            ['property-unsupported', 3],
        ]);
    });

    test('company and department make the organization', () => {
        expect(row(['A', 'Acme', 'Research'], mapping({ key: 'fullName' }, { key: 'company' }, { key: 'department' })).contact?.organization).toEqual(['Acme', 'Research']);
        expect(row(['A', '', 'Research'], mapping({ key: 'fullName' }, { key: 'company' }, { key: 'department' })).contact?.organization).toEqual(['', 'Research']);
    });
});
