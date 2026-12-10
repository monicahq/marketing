import { describe, expect, test } from 'vitest';
import { binaryKind, delimiterHint, detectDelimiter, looksLikeText } from '../../source/_assets/js/tools/contact-engine/csv-detect';
import { readCsv } from '../../source/_assets/js/tools/contact-engine/csv-read';
import { decodeCsv } from '../../source/_assets/js/tools/contact-engine/decode';

const cells = (text: string, delimiter: ',' | ';' | '\t' = ',') => readCsv(text, delimiter).records.map((record) => record.cells);

describe('readCsv', () => {
    test('reads plain records with CRLF, LF and lone CR', () => {
        expect(cells('a,b\r\nc,d\ne,f\rg,h')).toEqual([['a', 'b'], ['c', 'd'], ['e', 'f'], ['g', 'h']]);
    });

    test('keeps delimiters, doubled quotes and line breaks inside quotes', () => {
        expect(cells('"a,b","say ""hi""","one\r\ntwo"\n')).toEqual([['a,b', 'say "hi"', 'one\ntwo']]);
    });

    test('a quote in the middle of a cell is text', () => {
        expect(cells('O"Neil,x')).toEqual([['O"Neil', 'x']]);
    });

    test('keeps trailing empty cells, a final delimiter included', () => {
        expect(cells('a,,\nb,c,')).toEqual([['a', '', ''], ['b', 'c', '']]);
    });

    test('counts blank records without returning them, and numbers records logically', () => {
        const read = readCsv('h1,h2\n\n,,\n"x\ny",z\nlast,row', ',');

        expect(read.blank).toBe(2);
        expect(read.records.map((record) => [record.recordIndex, record.line])).toEqual([[1, 1], [4, 4], [5, 6]]);
    });

    test('stops at a quote never closed and says where', () => {
        const read = readCsv('a,b\n"never closed\nc,d\n', ',');

        expect(read.records).toHaveLength(1);
        expect(read.unterminated).toEqual({ recordIndex: 2, line: 2 });
    });

    test('keeps text after a closing quote and reports the record', () => {
        const read = readCsv('"a"b,c\n', ',');

        expect(read.records[0]?.cells).toEqual(['ab', 'c']);
        expect(read.malformed).toEqual([1]);
    });

    test('stops at the record limit and says so', () => {
        const read = readCsv('a\nb\nc\n', ',', 2);

        expect(read.records).toHaveLength(2);
        expect(read.truncated).toBe(true);
    });

    test('splits on the delimiter given and nothing else', () => {
        expect(cells('a;b,c\td', ';')).toEqual([['a', 'b,c\td']]);
        expect(cells('a;b,c\td', '\t')).toEqual([['a;b,c', 'd']]);
    });

    test('ignores a byte order mark left in the text', () => {
        expect(cells('﻿Name\nA')).toEqual([['Name'], ['A']]);
    });
});

describe('detectDelimiter', () => {
    test('finds comma, semicolon and tab', () => {
        expect(detectDelimiter('a,b,c\n1,2,3\n', null)).toEqual({ delimiter: ',', certain: true });
        expect(detectDelimiter('a;b;c\n1;2,5;3\n', null)).toEqual({ delimiter: ';', certain: true });
        expect(detectDelimiter('a\tb\n1\t2\n', null)).toEqual({ delimiter: '\t', certain: true });
    });

    test('is not fooled by delimiters inside quotes', () => {
        expect(detectDelimiter('a;b\n"x,y,z";2\n"p,q,r";3\n', null).delimiter).toBe(';');
    });

    test('a one-column file is certain', () => {
        expect(detectDelimiter('Name\nAda\nBen\n', null)).toEqual({ delimiter: ',', certain: true });
    });

    test('a tie is uncertain unless the extension settles it', () => {
        const text = 'a,b;c\n1,2;3\n';

        expect(detectDelimiter(text, null).certain).toBe(false);
        expect(detectDelimiter(text, ';').certain).toBe(true);
    });

    test('ragged widths are uncertain', () => {
        expect(detectDelimiter('a,b\n1\n2\n3\n4,5\n', null).certain).toBe(false);
    });

    test('the extension hints at tabs', () => {
        expect(delimiterHint('contacts.TSV')).toBe('\t');
        expect(delimiterHint('contacts.csv')).toBeNull();
    });
});

describe('binary files', () => {
    test('ZIP and OLE files are spreadsheets', () => {
        expect(binaryKind(new Uint8Array([0x50, 0x4b, 0x03, 0x04, 0]))).toBe('spreadsheet');
        expect(binaryKind(new Uint8Array([0xd0, 0xcf, 0x11, 0xe0, 0xa1, 0xb1, 0x1a, 0xe1]))).toBe('spreadsheet');
        expect(binaryKind(new Uint8Array([0x25, 0x50, 0x44, 0x46]))).toBe('binary');
        expect(binaryKind(new TextEncoder().encode('Name\n'))).toBeNull();
    });

    test('text with NUL or many control characters is not text', () => {
        expect(looksLikeText('a,b\n')).toBe(true);
        expect(looksLikeText('a\u0000b')).toBe(false);
        expect(looksLikeText('\u0001\u0002\u0003abc')).toBe(false);
    });
});

describe('decodeCsv', () => {
    test('reads UTF-8, with or without a mark, and UTF-16 by its mark', () => {
        expect(decodeCsv(new Uint8Array([0xef, 0xbb, 0xbf, 0x43, 0xc3, 0xa9]))).toEqual({ text: 'Cé', encoding: 'utf-8', warnings: [] });
        expect(decodeCsv(new Uint8Array([0xff, 0xfe, 0x43, 0, 0xe9, 0]))).toEqual({ text: 'Cé', encoding: 'utf-16le', warnings: [] });
    });

    test('falls back to windows-1252 and says it was assumed', () => {
        expect(decodeCsv(new Uint8Array([0x43, 0xe9]))).toEqual({ text: 'Cé', encoding: 'windows-1252', warnings: ['encoding-assumed'] });
    });

    test('follows the reader’s choice', () => {
        expect(decodeCsv(new Uint8Array([0x43, 0xc3, 0xa9]), 'windows-1252').text).toBe('CÃ©');
    });
});
