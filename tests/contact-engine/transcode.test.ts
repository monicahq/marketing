import { describe, expect, test } from 'vitest';
import { splitCards } from '../../source/_assets/js/tools/contact-engine/split';
import { transcodeCard, type TargetVersion } from '../../source/_assets/js/tools/contact-engine/vcard/transcode';

const card = (lines: string[]) => {
    const parsed = splitCards(['BEGIN:VCARD', ...lines, 'END:VCARD', ''].join('\r\n'), undefined, { binary: 'keep' }).cards[0];

    if (parsed === undefined) throw new Error('no card');

    return parsed;
};
const convert = (lines: string[], target: TargetVersion, encoding = 'utf-8') => transcodeCard(card(lines), encoding, target);
const body = (text: string) => text.split('\r\n').slice(2, -2);
const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

describe('transcode (research.md R6, R7)', () => {
    test('frames the card in the target version', () => {
        const { text } = convert(['VERSION:2.1', 'FN:Amara Okafor'], '4.0');

        expect(text).toBe('BEGIN:VCARD\r\nVERSION:4.0\r\nFN:Amara Okafor\r\nEND:VCARD\r\n');
    });

    test('2.1 bare types and PREF become TYPE and PREF the target way', () => {
        expect(body(convert(['VERSION:2.1', 'TEL;CELL;PREF:+1 514 555 0199'], '3.0').text)).toEqual(['TEL;TYPE=CELL,PREF:+1 514 555 0199']);
        expect(body(convert(['VERSION:2.1', 'TEL;CELL;PREF:+1 514 555 0199'], '4.0').text)).toEqual(['TEL;TYPE=cell;PREF=1:+1 514 555 0199']);
        expect(body(convert(['VERSION:4.0', 'EMAIL;TYPE=work;PREF=1:r@example.com'], '3.0').text)).toEqual(['EMAIL;TYPE=WORK,PREF:r@example.com']);
    });

    test('quoted-printable becomes plain UTF-8 text, escaped', () => {
        const { text } = convert(['VERSION:2.1', 'NOTE;ENCODING=QUOTED-PRINTABLE;CHARSET=UTF-8:Caf=C3=A9, then=0D=0Alunch'], '3.0');

        expect(body(text)).toEqual(['NOTE:Café\\, then\\nlunch']);
    });

    test('a 3.0 value is kept as written, group and custom property included', () => {
        const lines = ['item1.EMAIL;TYPE=INTERNET:i@example.com', 'item1.X-ABLabel:school', 'X-SOCIALPROFILE;TYPE=mastodon:https://example.social/@i', 'NOTE:a\\, b\\nc'];
        const { text, losses } = convert(['VERSION:3.0', ...lines], '4.0');

        // Property names are case insensitive, and the parser hands them back in capitals.
        expect(body(text)).toEqual(['item1.EMAIL:i@example.com', 'item1.X-ABLABEL:school', 'X-SOCIALPROFILE;TYPE=mastodon:https://example.social/@i', 'NOTE:a\\, b\\nc']);
        expect(losses).toEqual([]);
    });

    test('structured 2.1 values are escaped by component', () => {
        expect(body(convert(['VERSION:2.1', 'N:Okafor;Amara, Jr.'], '3.0').text)).toEqual(['N:Okafor;Amara\\, Jr.']);
    });

    test('embedded photos move between encodings, links stay links and are never fetched', () => {
        expect(body(convert(['VERSION:2.1', `PHOTO;ENCODING=BASE64;TYPE=PNG:${PNG}`, ''], '4.0').text).join('\r\n').replace(/\r\n /g, '')).toBe(`PHOTO:data:image/png;base64,${PNG}`);
        expect(body(convert(['VERSION:4.0', `PHOTO:data:image/png;base64,${PNG}`], '3.0').text).join('\r\n').replace(/\r\n /g, '')).toBe(`PHOTO;ENCODING=b;TYPE=PNG:${PNG}`);
        expect(body(convert(['VERSION:3.0', 'PHOTO;VALUE=uri:https://example.com/p.jpg'], '4.0').text)).toEqual(['PHOTO:https://example.com/p.jpg']);
        expect(body(convert(['VERSION:4.0', 'PHOTO:https://example.com/p.jpg'], '3.0').text)).toEqual(['PHOTO;VALUE=uri:https://example.com/p.jpg']);
    });

    test('dates: full dates in the target form, partial ones only in 4.0, never a guessed year', () => {
        expect(body(convert(['VERSION:4.0', 'BDAY:19900314'], '3.0').text)).toEqual(['BDAY:1990-03-14']);
        expect(body(convert(['VERSION:3.0', 'BDAY:1990-03-14'], '4.0').text)).toEqual(['BDAY:19900314']);
        expect(body(convert(['VERSION:3.0', 'BDAY;X-APPLE-OMIT-YEAR=1604:1604-03-12'], '3.0').text)).toEqual(['BDAY;X-APPLE-OMIT-YEAR=1604:1604-03-12']);
        expect(body(convert(['VERSION:4.0', 'BDAY:--0312'], '4.0').text)).toEqual(['BDAY:--0312']);

        const partial = convert(['VERSION:4.0', 'BDAY:--0312'], '3.0');
        expect(body(partial.text)).toEqual([]);
        expect(partial.losses).toEqual([{ property: 'BDAY', reason: 'partial-date' }]);
    });

    test('a tel: URI is a number in 3.0', () => {
        expect(body(convert(['VERSION:4.0', 'TEL;VALUE=uri;TYPE=cell:tel:+1-514-555-0142'], '3.0').text)).toEqual(['TEL;TYPE=CELL:+1-514-555-0142']);
    });

    test('what the target cannot hold is reported, never dropped silently', () => {
        expect(convert(['VERSION:4.0', 'KIND:group', 'GENDER:F', 'ANNIVERSARY:20150612', 'FN:X'], '3.0').losses.map((loss) => loss.property)).toEqual(['KIND', 'GENDER', 'ANNIVERSARY']);
        expect(convert(['VERSION:3.0', 'LABEL;TYPE=HOME:12 Rue des Lilas', 'MAILER:Old', 'FN:X'], '4.0').losses.map((loss) => loss.property)).toEqual(['LABEL', 'MAILER']);
    });

    test('long lines are folded at 75 octets', () => {
        const { text } = convert(['VERSION:3.0', `NOTE:${'é'.repeat(80)}`], '4.0');

        expect(text.split('\r\n').every((line) => new TextEncoder().encode(line).length <= 75)).toBe(true);
    });
});
