import { describe, expect, test } from 'vitest';
import { fold, OUTLOOK, PLAIN } from '../../source/_assets/js/tools/contact-engine/mapping/aliases';
import { suggestMapping } from '../../source/_assets/js/tools/contact-engine/mapping/suggest';
import { validateMapping } from '../../source/_assets/js/tools/contact-engine/mapping/validate';
import { OUTLOOK_HEADERS } from '../../source/_assets/js/tools/contact-engine/profiles/outlook';
import type { ColumnMapping, CsvColumn, MappingTarget } from '../../source/_assets/js/tools/contact-engine/types';

const columns = (...headings: string[]): CsvColumn[] => headings.map((heading, index) => ({ index, heading }));
const targets = (...headings: string[]) => suggestMapping(columns(...headings), true).map((mapping) => mapping.target);

describe('aliases', () => {
    test('fold removes case, accents and punctuation', () => {
        expect(fold('  E-mail 1 - Value ')).toBe('e mail 1 value');
        expect(fold('Prénom')).toBe('prenom');
        expect(fold('Country/Region')).toBe('country region');
        expect(fold('Фамилия')).toBe('фамилия');
    });

    test.each([
        ['plain', PLAIN],
        ['Outlook', OUTLOOK],
    ])('no folded %s heading points at two targets', (_, entries) => {
        const seen = new Map<string, string>();
        const clashes: string[] = [];

        for (const [key, headings, fixedType] of entries) {
            for (const heading of headings) {
                const target = `${key}:${fixedType ?? ''}`;
                const before = seen.get(fold(heading));

                if (before !== undefined && before !== target) {
                    clashes.push(heading);
                }

                seen.set(fold(heading), target);
            }
        }

        expect(clashes).toEqual([]);
    });
});

describe('suggestMapping', () => {
    test('recognises common headings in every site language', () => {
        expect(targets('First Name', 'Prénom', 'Nachname', 'Apellidos', 'Sobrenome', 'Achternaam', '姓', 'Фамилия').map((target) => target !== null && target !== 'ignore' && target.key)).toEqual([
            'givenName',
            false, // a second given name: unassigned, not a collision
            'familyName',
            false,
            false,
            false,
            false,
            false,
        ]);
    });

    test('numbers repeated values in column order, after the numbered ones', () => {
        expect(targets('Email 1', 'E-mail', 'Mobile', 'Work Phone', 'Email 1 Type')).toEqual([
            { key: 'email', group: 1 },
            { key: 'email', group: 2 },
            { key: 'phone', group: 1, fixedType: 'cell' },
            { key: 'phone', group: 2, fixedType: 'work' },
            { key: 'emailType', group: 1 },
        ]);
    });

    test('keeps the parts of one plain address, and a value with its label, together', () => {
        expect(targets('Street', 'City', 'Postal Code', 'Country', 'City', 'Phone', 'Phone Type')).toEqual([
            { key: 'addressStreet', group: 1 },
            { key: 'addressLocality', group: 1 },
            { key: 'addressPostalCode', group: 1 },
            { key: 'addressCountry', group: 1 },
            { key: 'addressLocality', group: 2 },
            { key: 'phone', group: 1 },
            { key: 'phoneType', group: 1 },
        ]);
    });

    test('reads the vCard to CSV converter’s Standard headings', () => {
        expect(targets('Address 2 Type', 'Address 2 Postal Code', 'Website 1', 'Website 1 Type', 'Full Name', 'Middle Name', 'Name Prefix', 'Job Title', 'UID')).toEqual([
            { key: 'addressType', group: 2 },
            { key: 'addressPostalCode', group: 2 },
            { key: 'url', group: 1 },
            { key: 'urlType', group: 1 },
            { key: 'fullName' },
            { key: 'additionalName' },
            { key: 'namePrefix' },
            { key: 'title' },
            { key: 'uid' },
        ]);
    });

    test('reads Google Contacts’ headings, and ignores its formatted address', () => {
        expect(targets('E-mail 2 - Label', 'E-mail 2 - Value', 'Address 1 - Formatted', 'Address 1 - City', 'Organization Title', 'Labels')).toEqual([
            { key: 'emailType', group: 2 },
            { key: 'email', group: 2 },
            'ignore',
            { key: 'addressLocality', group: 1 },
            { key: 'title' },
            { key: 'category' },
        ]);
    });

    test('reads Outlook’s export as a whole: Title is the honorific, addresses group by kind', () => {
        const mapping = suggestMapping(columns(...OUTLOOK_HEADERS), true);
        const at = (heading: string) => mapping[OUTLOOK_HEADERS.indexOf(heading as (typeof OUTLOOK_HEADERS)[number])]?.target;

        expect(at('Title')).toEqual({ key: 'namePrefix' });
        expect(at('Business Street')).toEqual({ key: 'addressStreet', group: 1, fixedType: 'work' });
        expect(at('Business City')).toEqual({ key: 'addressLocality', group: 1, fixedType: 'work' });
        expect(at('Home City')).toEqual({ key: 'addressLocality', group: 2, fixedType: 'home' });
        expect(at('E-mail 2 Address')).toEqual({ key: 'email', group: 2 });
        expect(at('Sensitivity')).toBe('ignore');
        expect(at('Business Street 3')).toBeNull();
        expect(validateMapping(mapping)).toEqual([]);
    });

    test('Title outside an Outlook file is ambiguous and stays unassigned', () => {
        expect(targets('Title', 'Name')).toEqual([null, { key: 'fullName' }]);
    });

    test('unknown, numeric-looking and prototype headings stay unassigned', () => {
        expect(targets('Customer ID', '12345', '__proto__', 'constructor', '')).toEqual([null, null, null, null, null]);
    });

    test('a file without headings gets nothing', () => {
        expect(suggestMapping(columns('First Name', 'Email'), false).map((mapping) => mapping.target)).toEqual([null, null]);
    });

    test('keeps the reader’s choices and suggests around them', () => {
        const previous: ColumnMapping[] = [
            { column: 0, target: { key: 'note' }, origin: 'manual' },
            { column: 1, target: { key: 'email', group: 1 }, origin: 'manual' },
        ];
        const mapping = suggestMapping(columns('First Name', 'Portable', 'E-mail', 'Mobile'), true, previous);

        expect(mapping.map((column) => column.target)).toEqual([{ key: 'note' }, { key: 'email', group: 1 }, { key: 'email', group: 2 }, { key: 'phone', group: 1, fixedType: 'cell' }]);
        expect(mapping.map((column) => column.origin)).toEqual(['manual', 'manual', 'automatic', 'automatic']);
    });

    test('is deterministic', () => {
        const headings = ['Name', 'Email', 'Email', 'Phone', 'Company', 'Notes'];

        expect(suggestMapping(columns(...headings), true)).toEqual(suggestMapping(columns(...headings), true));
    });
});

describe('validateMapping', () => {
    const mapping = (...targets: (MappingTarget | 'ignore' | null)[]): ColumnMapping[] =>
        targets.map((target, column) => ({ column, target, origin: 'manual' }));

    test('names every column of a collision', () => {
        expect(validateMapping(mapping({ key: 'company' }, { key: 'company' }, { key: 'note' }, { key: 'note' }))).toEqual([
            { code: 'mapping-collision', column: 0, with: [1] },
            { code: 'mapping-collision', column: 1, with: [0] },
        ]);
    });

    test('the same part of two different addresses is no collision', () => {
        expect(validateMapping(mapping({ key: 'addressLocality', group: 1 }, { key: 'addressLocality', group: 2 }))).toEqual([]);
    });

    test('a type column needs a value in its group', () => {
        expect(validateMapping(mapping({ key: 'emailType', group: 2 }, { key: 'email', group: 1 }))).toEqual([{ code: 'type-without-value', column: 0 }]);
        expect(validateMapping(mapping({ key: 'addressType', group: 1 }, { key: 'addressLocality', group: 1 }))).toEqual([]);
    });
});
