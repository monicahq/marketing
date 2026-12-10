import { describe, expect, test } from 'vitest';
import { decodeFile } from '../../source/_assets/js/tools/contact-engine/decode';

const card = 'BEGIN:VCARD\r\nVERSION:3.0\r\nFN:Zoé Müller\r\nEND:VCARD\r\n';

function utf16(text: string, littleEndian: boolean, bom: boolean): Uint8Array {
    const bytes: number[] = bom ? (littleEndian ? [0xff, 0xfe] : [0xfe, 0xff]) : [];

    for (const unit of Array.from(text, (char) => char.charCodeAt(0))) {
        bytes.push(...(littleEndian ? [unit & 0xff, unit >> 8] : [unit >> 8, unit & 0xff]));
    }

    return Uint8Array.from(bytes);
}

function latin1(text: string): Uint8Array {
    return Uint8Array.from(text, (char) => char.charCodeAt(0));
}

describe('decodeFile', () => {
    test('reads UTF-8 and drops its byte order mark', () => {
        const bytes = new Uint8Array([0xef, 0xbb, 0xbf, ...new TextEncoder().encode(card)]);
        expect(decodeFile(bytes)).toEqual({ text: card, encoding: 'utf-8', warnings: [] });
    });

    test('reads UTF-8 without a mark', () => {
        expect(decodeFile(new TextEncoder().encode(card))).toEqual({ text: card, encoding: 'utf-8', warnings: [] });
    });

    test.each([
        [true, true, 'utf-16le'],
        [false, true, 'utf-16be'],
        [true, false, 'utf-16le'],
        [false, false, 'utf-16be'],
    ])('reads UTF-16 (little endian %s, mark %s)', (littleEndian, bom, encoding) => {
        const decoded = decodeFile(utf16(card, littleEndian, bom));
        expect(decoded.text).toBe(card);
        expect(decoded.encoding).toBe(encoding);
        expect(decoded.warnings).toEqual([]);
    });

    test('follows a CHARSET parameter when the file is not UTF-8', () => {
        const text = 'BEGIN:VCARD\r\nVERSION:2.1\r\nN;CHARSET=ISO-8859-1:Müller;Zoé\r\nEND:VCARD\r\n';
        const decoded = decodeFile(latin1(text));
        expect(decoded.text).toBe(text);
        expect(decoded.encoding).toBe('windows-1252');
        expect(decoded.warnings).toEqual([]);
    });

    test('skips a CHARSET=UTF-8 declaration that the bytes contradict', () => {
        const text = 'BEGIN:VCARD\r\nVERSION:2.1\r\nX-A;CHARSET=utf-8:x\r\nN;CHARSET=windows-1252:Müller\r\nEND:VCARD\r\n';
        expect(decodeFile(latin1(text)).warnings).toEqual([]);
    });

    test('says so when it has to assume windows-1252', () => {
        const decoded = decodeFile(latin1('BEGIN:VCARD\r\nFN:Zoé\r\nEND:VCARD\r\n'));
        expect(decoded.text).toContain('Zoé');
        expect(decoded.warnings).toEqual(['encoding-assumed']);
    });

    test('says so when the declared charset is unknown', () => {
        const decoded = decodeFile(latin1('BEGIN:VCARD\r\nFN;CHARSET=X-NOPE:Zoé\r\nEND:VCARD\r\n'));
        expect(decoded.warnings).toEqual(['charset-unsupported']);
    });
});
