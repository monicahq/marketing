import ICAL from 'ical.js';
import { describe, expect, test } from 'vitest';
import { normalizeCard } from '../../source/_assets/js/tools/contact-engine/normalize';
import { splitCards } from '../../source/_assets/js/tools/contact-engine/split';
import type { Contact, VCardVersion } from '../../source/_assets/js/tools/contact-engine/types';
import { fold, quotedPrintableLine } from '../../source/_assets/js/tools/contact-engine/vcard/fold';
import { serializeCard } from '../../source/_assets/js/tools/contact-engine/vcard/serialize';

const bytes = (text: string) => new TextEncoder().encode(text).length;

function contact(overrides: Partial<Contact> = {}): Contact {
    return {
        source: { fileIndex: 0, recordIndex: 1, version: 'csv' },
        name: { given: 'Alice', family: 'Martin', formatted: 'Alice Martin' },
        nicknames: [],
        emails: [],
        phones: [],
        addresses: [],
        organization: [],
        titles: [],
        roles: [],
        urls: [],
        notes: [],
        categories: [],
        ...overrides,
    };
}

/** The card read back by the vCard to CSV converter's own parser. */
function readBack(card: string): Contact {
    const split = splitCards(card);
    const card0 = split.cards[0];

    if (card0 === undefined) {
        throw new Error('no card');
    }

    const result = normalizeCard(card0, 0, 'utf-8');

    if (result.contact === null) {
        throw new Error('card skipped');
    }

    return result.contact;
}

describe('fold', () => {
    test('leaves a short line alone', () => {
        expect(fold('FN:Alice')).toBe('FN:Alice\r\n');
    });

    test('cuts at 75 bytes, continuations at 74 after their space', () => {
        const lines = fold(`NOTE:${'x'.repeat(200)}`).split('\r\n').slice(0, -1);

        expect(lines.map(bytes)).toEqual([75, 75, 57]);
        expect(lines.slice(1).every((line) => line.startsWith(' '))).toBe(true);
    });

    test('never cuts inside a character, four-byte ones included', () => {
        const folded = fold(`NOTE:${'é🍵日'.repeat(40)}`);

        for (const line of folded.split('\r\n')) {
            expect(bytes(line)).toBeLessThanOrEqual(75);
            expect(line).not.toMatch(/�/);
        }

        expect(folded.replace(/\r\n /g, '')).toBe(`NOTE:${'é🍵日'.repeat(40)}\r\n`);
    });
});

describe('quotedPrintableLine', () => {
    test('encodes UTF-8, line breaks, spaces and equals signs', () => {
        expect(quotedPrintableLine('NOTE;CHARSET=UTF-8;ENCODING=QUOTED-PRINTABLE:', 'é = a\nb')).toBe(
            'NOTE;CHARSET=UTF-8;ENCODING=QUOTED-PRINTABLE:=C3=A9=20=3D=20a=0D=0Ab\r\n',
        );
    });

    test('soft breaks keep every line within 76 bytes and never cut an escape', () => {
        const lines = quotedPrintableLine('NOTE;CHARSET=UTF-8;ENCODING=QUOTED-PRINTABLE:', 'é'.repeat(60)).split('\r\n').slice(0, -1);

        expect(lines.every((line) => line.length <= 76)).toBe(true);
        expect(lines.slice(0, -1).every((line) => line.endsWith('='))).toBe(true);
        // Every `=` starts an escape or a soft break: none is cut in two.
        expect(lines.every((line) => /^([^=]|=[0-9A-F]{2})*=?$/.test(line.replace(/^NOTE[^:]*:/, '')))).toBe(true);
    });
});

describe('serializeCard', () => {
    const full = contact({
        name: { given: 'Alice', family: 'Martin', prefix: 'Dr.', formatted: 'Dr. Alice Martin' },
        nicknames: ['Ali'],
        emails: [{ value: 'alice@example.com', types: ['home'], preference: 1 }],
        phones: [{ value: '+1 514 555 0101', types: ['cell'] }],
        addresses: [{ value: { street: '1 Main St; Apt 2', locality: 'Montréal', postalCode: 'H2X 1Y4', country: 'Canada' }, types: ['work'] }],
        organization: ['Example, Inc.', 'Research'],
        titles: ['Designer'],
        urls: [{ value: 'https://example.com/a,b', types: [] }],
        birthday: { raw: '1990-03-14', year: 1990, month: 3, day: 14 },
        anniversary: { raw: '2015-06-20', year: 2015, month: 6, day: 20 },
        notes: ['Line one\nLine two, with a comma; and a semicolon\\'],
        categories: ['Friends', 'Work, mostly'],
        uid: 'abc-123',
    });

    test('3.0', () => {
        expect(serializeCard(full, '3.0')).toBe(
            [
                'BEGIN:VCARD',
                'VERSION:3.0',
                'N:Martin;Alice;;Dr.;',
                'FN:Dr. Alice Martin',
                'NICKNAME:Ali',
                'ORG:Example\\, Inc.;Research',
                'TITLE:Designer',
                'EMAIL;TYPE=INTERNET,HOME,PREF:alice@example.com',
                'TEL;TYPE=CELL:+1 514 555 0101',
                'ADR;TYPE=WORK:;;1 Main St\\; Apt 2;Montréal;;H2X 1Y4;Canada',
                'URL:https://example.com/a,b',
                'BDAY:1990-03-14',
                'NOTE:Line one\\nLine two\\, with a comma; and a semicolon\\\\',
                'CATEGORIES:Friends,Work\\, mostly',
                'UID:abc-123',
                'END:VCARD',
                '',
            ].join('\r\n'),
        );
    });

    test('4.0', () => {
        const card = serializeCard(full, '4.0');

        expect(card).toContain('\r\nEMAIL;TYPE=home;PREF=1:alice@example.com\r\n');
        expect(card).toContain('\r\nTEL;TYPE=cell:+1 514 555 0101\r\n');
        expect(card).toContain('\r\nBDAY:19900314\r\nANNIVERSARY:20150620\r\n');
        expect(card).toContain('\r\nUID;VALUE=text:abc-123\r\n');
        expect(card.startsWith('BEGIN:VCARD\r\nVERSION:4.0\r\n')).toBe(true);
    });

    test('2.1', () => {
        const card = serializeCard(full, '2.1');

        expect(card).toContain('\r\nEMAIL;INTERNET;HOME;PREF:alice@example.com\r\n');
        expect(card).toContain('\r\nTEL;CELL:+1 514 555 0101\r\n');
        expect(card).toContain('\r\nADR;WORK;CHARSET=UTF-8;ENCODING=QUOTED-PRINTABLE:;;1=20Main=20St\\;=20Apt=20=\r\n2;Montr=C3=A9al;;H2X=201Y4;Canada\r\n');
        expect(card).toContain('\r\nBDAY:19900314\r\n');
        expect(card).not.toMatch(/NICKNAME|CATEGORIES|ANNIVERSARY/);
    });

    test('partial dates only in 4.0', () => {
        const partial = contact({ birthday: { raw: '--03-14', month: 3, day: 14 } });

        expect(serializeCard(partial, '4.0')).toContain('\r\nBDAY:--0314\r\n');
        expect(serializeCard(partial, '3.0')).not.toContain('BDAY');
    });

    test('a URI UID needs no VALUE in 4.0', () => {
        expect(serializeCard(contact({ uid: 'urn:uuid:1234' }), '4.0')).toContain('\r\nUID:urn:uuid:1234\r\n');
    });

    test.each<VCardVersion>(['2.1', '3.0', '4.0'])('%s: a cell cannot add a property or a card', (version) => {
        const hostile = contact({
            name: { formatted: 'Gus\r\nEND:VCARD\r\nBEGIN:VCARD\r\nFN:Evil' },
            emails: [{ value: 'gus@example.com;TYPE=x\r\nTEL:1', types: [] }],
            urls: [{ value: 'https://example.com/\r\nNOTE:injected', types: [] }],
        });
        const card = serializeCard(hostile, version);

        expect(card.match(/^BEGIN:VCARD/gm)).toHaveLength(1);
        expect(card.match(/^END:VCARD/gm)).toHaveLength(1);
        expect(card).not.toMatch(/^(TEL|NOTE|FN:Evil)/m);
    });

    test.each<VCardVersion>(['2.1', '3.0', '4.0'])('%s reads back through the first converter’s parser', (version) => {
        const back = readBack(serializeCard(full, version));

        expect(back.name).toEqual(full.name);
        expect(back.emails[0]?.value).toBe('alice@example.com');
        expect(back.emails[0]?.preference).toBe(1);
        expect(back.addresses[0]?.value).toEqual(full.addresses[0]?.value);
        expect(back.organization).toEqual(full.organization);
        expect(back.notes).toEqual(full.notes);
        expect(back.birthday).toMatchObject({ year: 1990, month: 3, day: 14 });
    });

    test.each<VCardVersion>(['3.0', '4.0'])('%s is valid for an independent parser', (version) => {
        const component = new ICAL.Component(ICAL.parse(serializeCard(full, version)));

        expect(component.getFirstPropertyValue('fn')).toBe('Dr. Alice Martin');
        expect(component.getFirstPropertyValue('note')).toBe(full.notes[0]);
        expect(component.getFirstProperty('n')?.getValues()[0]).toEqual(['Martin', 'Alice', '', 'Dr.', '']);
        expect(component.getFirstProperty('categories')?.getValues()).toEqual(['Friends', 'Work, mostly']);
    });
});
