import { isoDate, typeCell } from '../format';
import type { Column, Contact, FieldKey, PostalAddress, Schema } from '../types';

/**
 * Standard CSV (contracts/csv-output.md): the selected fields in their fixed
 * order, every repeated value in its own numbered group, and each group as
 * many times as the contact with the most of them needs. The counts are taken
 * over every exportable contact before a single row is written, so the
 * header is the same whatever page of the preview is showing.
 */
export function standardSchema(contacts: readonly Contact[], fields: readonly FieldKey[], delimiter: ',' | ';', bom: boolean): Schema {
    const selected = new Set(fields);
    const most = (pick: (contact: Contact) => number) => contacts.reduce((max, contact) => Math.max(max, pick(contact)), 0);
    const columns: Column[] = [];
    const single = (key: FieldKey, header: string, read: (contact: Contact) => string) => {
        if (selected.has(key)) {
            columns.push({ header, read });
        }
    };

    single('firstName', 'First Name', (c) => c.name.given ?? '');
    single('lastName', 'Last Name', (c) => c.name.family ?? '');
    single('additionalNames', 'Middle Name', (c) => c.name.additional ?? '');
    single('prefix', 'Name Prefix', (c) => c.name.prefix ?? '');
    single('suffix', 'Name Suffix', (c) => c.name.suffix ?? '');
    single('fullName', 'Full Name', (c) => c.name.formatted ?? '');
    single('nickname', 'Nickname', (c) => c.nicknames.join(', '));

    if (selected.has('emails')) {
        for (let i = 0; i < most((c) => c.emails.length); i++) {
            columns.push({ header: `Email ${i + 1}`, read: (c) => c.emails[i]?.value ?? '' });
            columns.push({ header: `Email ${i + 1} Type`, read: (c) => typeCell(c.emails[i]) });
        }
    }

    if (selected.has('phones')) {
        for (let i = 0; i < most((c) => c.phones.length); i++) {
            columns.push({ header: `Phone ${i + 1}`, read: (c) => c.phones[i]?.value ?? '' });
            columns.push({ header: `Phone ${i + 1} Type`, read: (c) => typeCell(c.phones[i]) });
        }
    }

    if (selected.has('urls')) {
        for (let i = 0; i < most((c) => c.urls.length); i++) {
            columns.push({ header: `Website ${i + 1}`, read: (c) => c.urls[i]?.value ?? '' });
            columns.push({ header: `Website ${i + 1} Type`, read: (c) => typeCell(c.urls[i]) });
        }
    }

    single('company', 'Company', (c) => c.organization[0] ?? '');
    single('department', 'Department', (c) => c.organization.slice(1).join(', '));
    single('title', 'Job Title', (c) => c.titles.join(', '));
    single('role', 'Role', (c) => c.roles.join(', '));
    single('birthday', 'Birthday', (c) => isoDate(c.birthday));
    single('anniversary', 'Anniversary', (c) => isoDate(c.anniversary));

    if (selected.has('addresses')) {
        const parts: [string, keyof PostalAddress][] = [
            ['PO Box', 'poBox'],
            ['Extended', 'extended'],
            ['Street', 'street'],
            ['City', 'locality'],
            ['Region', 'region'],
            ['Postal Code', 'postalCode'],
            ['Country', 'country'],
        ];

        for (let i = 0; i < most((c) => c.addresses.length); i++) {
            columns.push({ header: `Address ${i + 1} Type`, read: (c) => typeCell(c.addresses[i]) });

            for (const [label, key] of parts) {
                columns.push({ header: `Address ${i + 1} ${label}`, read: (c) => c.addresses[i]?.value[key] ?? '' });
            }
        }
    }

    single('notes', 'Notes', (c) => c.notes.join('\n\n'));
    single('categories', 'Categories', (c) => c.categories.join(', '));
    single('uid', 'UID', (c) => c.uid ?? '');

    return { columns, delimiter, bom, filename: 'contacts.csv', drops: () => false };
}
