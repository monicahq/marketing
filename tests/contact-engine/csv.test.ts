import { describe, expect, test } from 'vitest';
import { quote, writeCsv } from '../../source/_assets/js/tools/contact-engine/csv';
import { guardCell } from '../../source/_assets/js/tools/contact-engine/guard';
import type { Contact, Schema } from '../../source/_assets/js/tools/contact-engine/types';

const contact = (notes: string[]): Contact => ({
    source: { fileIndex: 0, recordIndex: 1, version: '3.0' },
    name: { formatted: 'A' },
    nicknames: [],
    emails: [],
    phones: [],
    addresses: [],
    organization: [],
    titles: [],
    roles: [],
    urls: [],
    notes,
    categories: [],
});

describe('guardCell', () => {
    test.each([
        '=1+1',
        '+1+1',
        '-2+3',
        '@SUM(A1)',
        '\t=1',
        '\r=1',
        '\n=1',
        '  =1+1',
        ' =1+1',
        '　=1+1',
        '＝1+1',
        '＋1',
        '+33 1 23 45 67 89',
        '--03-14',
    ])('neutralises %j', (value) => {
        expect(guardCell(value)).toBe(`'${value}`);
    });

    test.each(['Alice', 'a=b', '1+1', 'Safe, =Unsafe', '', "'already quoted"])('leaves %j alone', (value) => {
        expect(guardCell(value)).toBe(value);
    });

    test.each(['+33 1 23 45 67 89', '+1 (514) 555-0101', '514.555.0101', '+961-3-123456;ext=42', '+1 555 0100 ext. 7'])(
        'leaves a plain phone %j alone in a preset phone column',
        (value) => {
            expect(guardCell(value, 'phone')).toBe(value);
        },
    );

    test.each(['+1+1', '+1 =A1', '-1', '+HYPERLINK("x")', '=1'])('still neutralises %j in a preset phone column', (value) => {
        expect(guardCell(value, 'phone')).toBe(`'${value}`);
    });

    test.each(['--03-14', '1989-03-14', '3/14/1989'])('leaves a plain date %j alone in a preset date column', (value) => {
        expect(guardCell(value, 'date')).toBe(value);
    });

    test('still neutralises a formula in a preset date column', () => {
        expect(guardCell('-1+1', 'date')).toBe("'-1+1");
    });
});

describe('quote', () => {
    test.each([
        ['plain', ',', 'plain'],
        ['a,b', ',', '"a,b"'],
        ['a;b', ',', 'a;b'],
        ['a;b', ';', '"a;b"'],
        ['say "hi"', ',', '"say ""hi"""'],
        ['two\nlines', ',', '"two\nlines"'],
        ['carriage\rreturn', ',', '"carriage\rreturn"'],
    ])('writes %j with %j as %j', (field, delimiter, expected) => {
        expect(quote(field, delimiter)).toBe(expected);
    });
});

describe('writeCsv', () => {
    const schema = (bom: boolean, delimiter: ',' | ';'): Schema => ({
        columns: [
            { header: 'Full Name', read: (c) => c.name.formatted ?? '' },
            { header: 'Notes', read: (c) => c.notes.join('\n\n') },
        ],
        delimiter,
        bom,
        filename: 'contacts.csv',
        drops: () => false,
    });

    test('writes CRLF after every record, with a byte order mark when asked', () => {
        const bytes = writeCsv(schema(true, ','), [contact(['one', 'two']), contact([])]);
        expect(Array.from(bytes.slice(0, 3))).toEqual([0xef, 0xbb, 0xbf]);
        expect(new TextDecoder().decode(bytes)).toBe('Full Name,Notes\r\nA,"one\n\ntwo"\r\nA,\r\n');
    });

    test('uses the semicolon, and no mark, when asked', () => {
        const bytes = writeCsv(schema(false, ';'), [contact(['a;b, c'])]);
        expect(bytes[0]).toBe('F'.charCodeAt(0));
        expect(new TextDecoder().decode(bytes)).toBe('Full Name;Notes\r\nA;"a;b, c"\r\n');
    });

    test('writes only the header when there is no contact', () => {
        expect(new TextDecoder().decode(writeCsv(schema(false, ','), []))).toBe('Full Name,Notes\r\n');
    });
});
