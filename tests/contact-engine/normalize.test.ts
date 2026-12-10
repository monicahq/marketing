import { describe, expect, test } from 'vitest';
import { normalizeCard } from '../../source/_assets/js/tools/contact-engine/normalize';
import { splitCards } from '../../source/_assets/js/tools/contact-engine/split';

function normalize(...lines: string[]) {
    const [card] = splitCards(['BEGIN:VCARD', ...lines, 'END:VCARD'].join('\r\n')).cards;

    if (card === undefined) {
        throw new Error('No card');
    }

    return normalizeCard(card, 0, 'utf-8');
}

describe('normalizeCard', () => {
    test('reads the structured name and never invents one', () => {
        const { contact } = normalize('VERSION:3.0', 'N:Martin;Alice;Claire,Anne;Dr.,Prof.;Jr.', 'EMAIL:someone@example.com');
        expect(contact?.name).toEqual({ family: 'Martin', given: 'Alice', additional: 'Claire Anne', prefix: 'Dr., Prof.', suffix: 'Jr.' });

        const nameless = normalize('VERSION:3.0', 'EMAIL:alice.martin@example.com').contact;
        expect(nameless?.name).toEqual({});
    });

    test('keeps types in order, lower case, with pref as a preference', () => {
        const { contact } = normalize('VERSION:3.0', 'TEL;TYPE=CELL;TYPE=pref;TYPE=VOICE:1', 'TEL;PREF=2;TYPE=work:2', 'EMAIL;TYPE=INTERNET,HOME:a@b.c');
        expect(contact?.phones).toEqual([
            { value: '1', types: ['cell', 'voice'], preference: 1 },
            { value: '2', types: ['work'], preference: 2 },
        ]);
        expect(contact?.emails).toEqual([{ value: 'a@b.c', types: ['home'] }]);
    });

    test("ties Apple's labels to their values, unwrapping built-in ones", () => {
        const { contact } = normalize(
            'VERSION:3.0',
            'item1.EMAIL:a@b.c',
            'item1.X-ABLabel:Studio',
            'item2.TEL:1',
            'ITEM2.X-ABLABEL:_$!<Mobile>!$_',
            'item3.X-ABDATE:2015-06-20',
            'item3.X-ABLabel:_$!<Anniversary>!$_',
        );
        expect(contact?.emails[0]?.label).toBe('Studio');
        expect(contact?.phones[0]?.label).toBe('Mobile');
        expect(contact?.anniversary).toEqual({ raw: '2015-06-20', year: 2015, month: 6, day: 20 });
    });

    test('keeps every repeated value, in order, duplicates included', () => {
        const { contact } = normalize('VERSION:3.0', 'FN:A', 'EMAIL:x@y.z', 'EMAIL:x@y.z', 'NOTE:one', 'NOTE:two', 'CATEGORIES:a,b\\,c', 'CATEGORIES:d');
        expect(contact?.emails.map((email) => email.value)).toEqual(['x@y.z', 'x@y.z']);
        expect(contact?.notes).toEqual(['one', 'two']);
        expect(contact?.categories).toEqual(['a', 'b,c', 'd']);
    });

    test('reads the organisation and its units', () => {
        expect(normalize('VERSION:3.0', 'ORG:Northwind;Design;Research').contact?.organization).toEqual(['Northwind', 'Design', 'Research']);
        expect(normalize('VERSION:3.0', 'FN:A', 'ORG:;;').contact?.organization).toEqual([]);
    });

    test('reads the seven address components', () => {
        const { contact } = normalize('VERSION:3.0', 'ADR;TYPE=home:PO 1;Apt 2;3 Main St;Town;Region;12345;Country');
        expect(contact?.addresses[0]).toEqual({
            value: { poBox: 'PO 1', extended: 'Apt 2', street: '3 Main St', locality: 'Town', region: 'Region', postalCode: '12345', country: 'Country' },
            types: ['home'],
        });
    });

    test('normalises line breaks inside values', () => {
        expect(normalize('VERSION:2.1', 'NOTE;ENCODING=QUOTED-PRINTABLE:a=0D=0Ab=0Dc').contact?.notes).toEqual(['a\nb\nc']);
    });

    test('warns about what it leaves out, once per property, never with its value', () => {
        const { diagnostics } = normalize('FN:A', 'X-SECRET:my password', 'X-SECRET:another', 'PHOTO;ENCODING=b:AAAA', 'BDAY:not a date');
        expect(diagnostics).toEqual([
            { severity: 'warning', code: 'version-missing', fileIndex: 0, recordIndex: 1 },
            { severity: 'warning', code: 'property-unmapped', fileIndex: 0, recordIndex: 1, property: 'X-SECRET' },
            { severity: 'warning', code: 'date-unreadable', fileIndex: 0, recordIndex: 1, property: 'BDAY' },
            { severity: 'warning', code: 'photo-skipped', fileIndex: 0, recordIndex: 1, property: 'PHOTO' },
        ]);
        expect(JSON.stringify(diagnostics)).not.toContain('password');
    });

    test('says nothing about properties that describe the file', () => {
        expect(normalize('VERSION:3.0', 'PRODID:x', 'REV:1', 'FN:A').diagnostics).toEqual([]);
    });

    test('skips a card with nothing in it', () => {
        expect(normalize('VERSION:3.0', 'FN:', 'PRODID:x')).toEqual({
            contact: null,
            diagnostics: [{ severity: 'error', code: 'card-empty', fileIndex: 0, recordIndex: 1 }],
        });
    });

    test('keeps a card whose only content was left out, so the warning has a row to point at', () => {
        expect(normalize('VERSION:3.0', 'X-ONLY:x').contact).not.toBeNull();
    });
});
