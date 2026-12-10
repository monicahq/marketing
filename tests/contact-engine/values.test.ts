import { describe, expect, test } from 'vitest';
import { parseContentLine } from '../../source/_assets/js/tools/contact-engine/content-line';
import {
    decodeValue,
    parseDate,
    phoneNumber,
    quotedPrintableBytes,
    splitEscaped,
    structured,
    unescapeText,
} from '../../source/_assets/js/tools/contact-engine/values';

const line = (text: string, version = '3.0') => {
    const parsed = parseContentLine(text, 1, version);

    if (parsed === null) {
        throw new Error(`Could not parse ${text}`);
    }

    return parsed;
};

describe('quoted-printable', () => {
    test('decodes UTF-8 through its CHARSET', () => {
        expect(decodeValue(line('N;CHARSET=UTF-8;ENCODING=QUOTED-PRINTABLE:M=C3=BCller', '2.1'), 'utf-8')).toEqual({
            text: 'Müller',
            charsetUnsupported: false,
        });
    });

    test('decodes windows-1252 through its CHARSET', () => {
        expect(decodeValue(line('NOTE;CHARSET=windows-1252;QUOTED-PRINTABLE:Pr=E9f=E8re', '2.1'), 'utf-8').text).toBe('Préfère');
    });

    test('falls back to the file encoding without a CHARSET', () => {
        expect(decodeValue(line('NOTE;ENCODING=QUOTED-PRINTABLE:=E9t=E9', '2.1'), 'windows-1252').text).toBe('été');
    });

    test('reports a CHARSET it cannot decode', () => {
        expect(decodeValue(line('NOTE;CHARSET=X-UNKNOWN;ENCODING=QUOTED-PRINTABLE:abc', '2.1'), 'utf-8')).toEqual({
            text: 'abc',
            charsetUnsupported: true,
        });
    });

    test('keeps an = that is not an escape', () => {
        expect(Array.from(quotedPrintableBytes('a=zb=4'))).toEqual(Array.from(new TextEncoder().encode('a=zb=4')));
    });

    test('decodes a base64 text value', () => {
        expect(decodeValue(line('NOTE;ENCODING=BASE64:SMOpbMOobmU=', '2.1'), 'utf-8').text).toBe('Hélène');
    });

    test('leaves a plain value alone', () => {
        expect(decodeValue(line('NOTE:a\\,b'), 'utf-8').text).toBe('a\\,b');
    });
});

describe('escapes', () => {
    test('undoes the escapes of RFC 6350 and keeps any other backslash', () => {
        expect(unescapeText('a\\,b\\;c\\\\d\\ne\\Nf\\:g\\qh')).toBe('a,b;c\\d\ne\nf:g\\qh');
    });

    test('splits on unescaped separators only', () => {
        expect(splitEscaped('a\\,b,c\\\\,d', ',')).toEqual(['a,b', 'c\\', 'd']);
    });

    test('splits a structured value, and its components in 3.0 and 4.0', () => {
        expect(structured('Martin;Alice,Claire;;;Jr.,M.D.', '3.0')).toEqual([['Martin'], ['Alice', 'Claire'], [], [], ['Jr.', 'M.D.']]);
        expect(structured('Martin;Alice,Claire;;;', '2.1')).toEqual([['Martin'], ['Alice,Claire'], [''], [''], ['']]);
    });

    test('keeps an escaped semicolon inside a component', () => {
        expect(structured('a\\;b;c', '3.0')).toEqual([['a;b'], ['c']]);
    });

    test('reads a tel: URI as its number, extension kept', () => {
        expect(phoneNumber('tel:+1-555-0100;ext=42')).toBe('+1-555-0100;ext=42');
        expect(phoneNumber(' (514) 555-0101 ')).toBe('(514) 555-0101');
    });
});

describe('parseDate', () => {
    const date = (raw: string, text = `BDAY:${raw}`) => parseDate(raw, line(text));

    test.each([
        ['1989-03-14', { year: 1989, month: 3, day: 14 }],
        ['19890314', { year: 1989, month: 3, day: 14 }],
        ['1989-03-14T08:30:00Z', { year: 1989, month: 3, day: 14 }],
        ['1989-03', { year: 1989, month: 3 }],
        ['1989', { year: 1989 }],
        ['--0314', { month: 3, day: 14 }],
        ['--03-14', { month: 3, day: 14 }],
        ['--03', { month: 3 }],
        ['---14', { day: 14 }],
        ['2000-02-29', { year: 2000, month: 2, day: 29 }],
        ['--02-29', { month: 2, day: 29 }],
        ['0000-03-14', { month: 3, day: 14 }],
    ])('reads %s, inventing no year', (raw, expected) => {
        expect(date(raw)).toEqual({ raw, ...expected });
    });

    test("honours Apple's omitted year", () => {
        expect(date('1604-03-14', 'BDAY;X-APPLE-OMIT-YEAR=1604:1604-03-14')).toEqual({ raw: '1604-03-14', month: 3, day: 14 });
    });

    test('keeps a text date as text', () => {
        expect(parseDate('circa 1800', line('BDAY;VALUE=text:circa 1800', '4.0'))).toEqual({ raw: 'circa 1800' });
    });

    test.each(['2001-02-29', '1989-13-01', '1989-04-31', '14.03.1989', 'March 14'])('refuses %s', (raw) => {
        expect(date(raw)).toBeNull();
    });
});
