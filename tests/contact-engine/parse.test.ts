import { describe, expect, test } from 'vitest';
import { parseContentLine } from '../../source/_assets/js/tools/contact-engine/content-line';
import { splitCards } from '../../source/_assets/js/tools/contact-engine/split';

describe('parseContentLine', () => {
    test('reads the group, the name, the parameters and the value', () => {
        const line = parseContentLine('item1.email;type=INTERNET;type=HOME,pref:alice@example.com', 4, '3.0');
        expect(line).toEqual({
            group: 'item1',
            name: 'EMAIL',
            params: new Map([['TYPE', ['INTERNET', 'HOME', 'pref']]]),
            value: 'alice@example.com',
            line: 4,
        });
    });

    test('turns vCard 2.1 bare parameters into TYPE and ENCODING', () => {
        const line = parseContentLine('TEL;CELL;PREF;QUOTED-PRINTABLE:123', 1, '2.1');
        expect(line?.params).toEqual(
            new Map([
                ['TYPE', ['CELL', 'PREF']],
                ['ENCODING', ['QUOTED-PRINTABLE']],
            ]),
        );
    });

    test('keeps ; : and , inside a quoted parameter value', () => {
        const line = parseContentLine('ADR;LABEL="1 Main St; Town: Here, There";TYPE=home:;;1 Main St;Town;;;', 1, '4.0');
        expect(line?.params.get('LABEL')).toEqual(['1 Main St; Town: Here, There']);
        expect(line?.value).toBe(';;1 Main St;Town;;;');
    });

    test('splits a quoted TYPE list', () => {
        expect(parseContentLine('TEL;TYPE="cell,voice":1', 1, '4.0')?.params.get('TYPE')).toEqual(['cell', 'voice']);
    });

    test('decodes RFC 6868 caret escapes in vCard 4.0 only', () => {
        expect(parseContentLine('ADR;LABEL="a^nb ^\'c^\' ^^":x', 1, '4.0')?.params.get('LABEL')).toEqual(['a\nb "c" ^']);
        expect(parseContentLine('ADR;LABEL="a^nb":x', 1, '3.0')?.params.get('LABEL')).toEqual(['a^nb']);
    });

    test('keeps a colon in the value', () => {
        expect(parseContentLine('URL:https://example.com:8080/a', 1, '3.0')?.value).toBe('https://example.com:8080/a');
    });

    test.each(['no colon here', ':no name', 'BAD NAME:x', 'bad_group.FN:x'])('refuses %j', (text) => {
        expect(parseContentLine(text, 1, '3.0')).toBeNull();
    });
});

describe('splitCards', () => {
    const lines = (text: string) =>
        splitCards(text).cards.map((card) => card.lines.map((line) => `${line.name}=${line.value}`));

    test('unfolds vCard 3.0 by dropping the white space after the line break', () => {
        expect(lines('BEGIN:VCARD\r\nVERSION:3.0\r\nNOTE:abc\r\n def\r\n\tghi\r\nEND:VCARD')).toEqual([['VERSION=3.0', 'NOTE=abcdefghi']]);
    });

    test('unfolds vCard 2.1 keeping the white space, as RFC 822 does', () => {
        expect(lines('BEGIN:VCARD\nVERSION:2.1\nNOTE:abc\n def\nEND:VCARD')).toEqual([['VERSION=2.1', 'NOTE=abc def']]);
    });

    test('joins quoted-printable soft line breaks', () => {
        const text = 'BEGIN:VCARD\r\nVERSION:2.1\r\nNOTE;ENCODING=QUOTED-PRINTABLE:abc=\r\ndef=\r\nghi\r\nEND:VCARD\r\n';
        expect(lines(text)).toEqual([['VERSION=2.1', 'NOTE=abcdefghi']]);
    });

    test('does not join a line ending in = outside quoted-printable', () => {
        expect(lines('BEGIN:VCARD\nVERSION:3.0\nNOTE:a=\nFN:b\nEND:VCARD')).toEqual([['VERSION=3.0', 'NOTE=a=', 'FN=b']]);
    });

    test('skips binary values without reading them, folded or not', () => {
        const text = [
            'BEGIN:VCARD',
            'VERSION:2.1',
            'PHOTO;ENCODING=BASE64;JPEG:AAAA',
            'BBBBBBBB',
            'CCCC==',
            '',
            'FN:After the photo',
            'LOGO;ENCODING=b:DDDD',
            ' EEEE',
            'END:VCARD',
        ].join('\r\n');
        const [card] = splitCards(text).cards;
        expect(card?.binary).toEqual(['PHOTO', 'LOGO']);
        expect(card?.lines.map((line) => line.name)).toEqual(['VERSION', 'FN']);
        expect(card?.unreadable).toBe(0);
    });

    test('keeps a card that was never closed, and marks it', () => {
        const result = splitCards('BEGIN:VCARD\nFN:A\nBEGIN:VCARD\nFN:B\nEND:VCARD\nBEGIN:VCARD\nFN:C');
        expect(result.cards.map((card) => [card.recordIndex, card.unterminated, card.lines[0]?.value])).toEqual([
            [1, true, 'A'],
            [2, false, 'B'],
            [3, true, 'C'],
        ]);
    });

    test('leaves a nested 2.1 AGENT card out of its parent', () => {
        const text = 'BEGIN:VCARD\nVERSION:2.1\nFN:Boss\nAGENT:BEGIN:VCARD\nFN:Assistant\nEND:VCARD\nTEL:1\nEND:VCARD';
        const result = splitCards(text);
        expect(result.cards).toHaveLength(1);
        expect(result.cards[0]?.lines.map((line) => line.value)).toEqual(['2.1', 'Boss', '1']);
        expect(result.cards[0]?.nested).toEqual(['AGENT']);
    });

    test('counts unreadable lines, their continuations with them, without losing the card', () => {
        const [card] = splitCards('BEGIN:VCARD\nFN:A\nnonsense\n continued\nTEL:1\nEND:VCARD').cards;
        expect(card?.unreadable).toBe(1);
        expect(card?.lines.map((line) => line.value)).toEqual(['A', '1']);
    });

    test('counts a continuation with nothing before it as unreadable', () => {
        const [card] = splitCards('BEGIN:VCARD\n orphan\nFN:A\nEND:VCARD').cards;
        expect(card?.unreadable).toBe(1);
        expect(card?.lines.map((line) => line.value)).toEqual(['A']);
    });

    test('reports whether there was any card at all', () => {
        expect(splitCards('just text').found).toBe(false);
        expect(splitCards('begin:vcard\nend:vcard').found).toBe(true);
    });

    test('accepts CR, LF and CRLF line endings alike', () => {
        expect(lines('BEGIN:VCARD\rFN:A\rEND:VCARD')).toEqual([['FN=A']]);
    });
});
