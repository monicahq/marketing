import { googleDate, kinds } from '../format';
import type { Column, Contact, PostalAddress, Schema, TypedValue } from '../types';
import { presetFirstName } from './names';

/**
 * Google Contacts (research.md R3): the column names of Google's own import
 * template, in its order, numbered groups sized to the batch, UTF-8 without a
 * byte order mark, as the template itself is.
 *
 * Google has a slot for nearly everything a vCard holds. A role goes in a
 * custom field labelled Role. Lost: a second job title, a date with no month
 * or day, and a date that is not a date. `drops` reports them.
 */
export function googleSchema(contacts: readonly Contact[]): Schema {
    const most = (pick: (contact: Contact) => number) => contacts.reduce((max, contact) => Math.max(max, pick(contact)), 0);
    const columns: Column[] = [
        { header: 'Name Prefix', read: (c) => c.name.prefix ?? '' },
        { header: 'First Name', read: presetFirstName },
        { header: 'Middle Name', read: (c) => c.name.additional ?? '' },
        { header: 'Last Name', read: (c) => c.name.family ?? '' },
        { header: 'Name Suffix', read: (c) => c.name.suffix ?? '' },
        { header: 'Nickname', read: (c) => c.nicknames.join(', ') },
    ];

    for (let i = 0; i < most((c) => c.emails.length); i++) {
        columns.push({ header: `E-mail ${i + 1} - Label`, read: (c) => label(c.emails[i], 'email') });
        columns.push({ header: `E-mail ${i + 1} - Value`, read: (c) => c.emails[i]?.value ?? '' });
    }

    for (let i = 0; i < most((c) => c.phones.length); i++) {
        columns.push({ header: `Phone ${i + 1} - Label`, read: (c) => label(c.phones[i], 'phone') });
        columns.push({ header: `Phone ${i + 1} - Value`, read: (c) => c.phones[i]?.value ?? '', plain: 'phone' });
    }

    for (let i = 0; i < most((c) => c.addresses.length); i++) {
        const part = (key: keyof PostalAddress) => (c: Contact) => c.addresses[i]?.value[key] ?? '';

        columns.push({ header: `Address ${i + 1} - Label`, read: (c) => label(c.addresses[i], 'address') });
        columns.push({ header: `Address ${i + 1} - Country`, read: part('country') });
        columns.push({ header: `Address ${i + 1} - Street`, read: part('street') });
        columns.push({ header: `Address ${i + 1} - Extended Address`, read: part('extended') });
        columns.push({ header: `Address ${i + 1} - City`, read: part('locality') });
        columns.push({ header: `Address ${i + 1} - Region`, read: part('region') });
        columns.push({ header: `Address ${i + 1} - Postal Code`, read: part('postalCode') });
        columns.push({ header: `Address ${i + 1} - PO Box`, read: part('poBox') });
    }

    columns.push(
        { header: 'Organization Name', read: (c) => c.organization[0] ?? '' },
        { header: 'Organization Title', read: (c) => c.titles[0] ?? '' },
        { header: 'Organization Department', read: (c) => c.organization.slice(1).join(', ') },
        { header: 'Birthday', read: (c) => (c.birthday ? (googleDate(c.birthday) ?? '') : ''), plain: 'date' },
    );

    if (contacts.some((c) => c.anniversary !== undefined)) {
        columns.push(
            { header: 'Event 1 - Label', read: (c) => (c.anniversary ? 'Anniversary' : '') },
            { header: 'Event 1 - Value', read: (c) => (c.anniversary ? (googleDate(c.anniversary) ?? '') : ''), plain: 'date' },
        );
    }

    for (let i = 0; i < most((c) => c.urls.length); i++) {
        columns.push({ header: `Website ${i + 1} - Label`, read: (c) => label(c.urls[i], 'website') });
        columns.push({ header: `Website ${i + 1} - Value`, read: (c) => c.urls[i]?.value ?? '' });
    }

    if (contacts.some((c) => c.roles.length > 0)) {
        columns.push(
            { header: 'Custom Field 1 - Label', read: (c) => (c.roles.length > 0 ? 'Role' : '') },
            { header: 'Custom Field 1 - Value', read: (c) => c.roles.join(', ') },
        );
    }

    columns.push(
        { header: 'Notes', read: (c) => c.notes.join('\n\n') },
        // Google separates several labels in one cell with ` ::: `.
        { header: 'Labels', read: (c) => c.categories.join(' ::: ') },
    );

    return {
        columns,
        delimiter: ',',
        bom: false,
        filename: 'contacts-google.csv',
        drops: (c) =>
            c.titles.length > 1 ||
            (c.birthday !== undefined && googleDate(c.birthday) === null) ||
            (c.anniversary !== undefined && googleDate(c.anniversary) === null),
    };
}

/**
 * Google's own label for a value: its built-in names where the vCard's types
 * say one (Mobile, Home, Work, Main, Home Fax, Work Fax, Pager, Homepage), the
 * vCard's custom label as written otherwise, and Other when it says nothing.
 */
function label(value: TypedValue<unknown> | undefined, kind: 'email' | 'phone' | 'address' | 'website'): string {
    if (value === undefined) {
        return '';
    }

    const words = kinds(value);

    if (kind === 'phone') {
        if (words.has('fax')) return words.has('home') ? 'Home Fax' : words.has('work') ? 'Work Fax' : 'Fax';
        if (words.has('pager')) return 'Pager';
        if (words.has('cell') || words.has('mobile') || words.has('iphone')) return 'Mobile';
        if (words.has('main')) return 'Main';
    }

    if (kind === 'website' && (words.has('homepage') || (words.has('home') && words.has('page')))) return 'Homepage';
    if (words.has('home')) return 'Home';
    if (words.has('work')) return 'Work';
    if (value.label !== undefined) return value.label;

    return 'Other';
}
