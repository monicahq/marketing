import { kinds, outlookDate } from '../format';
import type { Column, Contact, PostalAddress, Schema, TypedValue } from '../types';
import { presetFirstName } from './names';

/**
 * Microsoft's own sample file for importing contacts into Outlook, English
 * (United States), in its order (research.md R4). A test compares it with
 * tests/fixtures/presets/outlook-sample.csv.
 */
export const OUTLOOK_HEADERS = [
    'Title', 'First Name', 'Middle Name', 'Last Name', 'Suffix', 'Company', 'Department', 'Job Title',
    'Business Street', 'Business Street 2', 'Business Street 3', 'Business City', 'Business State', 'Business Postal Code', 'Business Country/Region',
    'Home Street', 'Home Street 2', 'Home Street 3', 'Home City', 'Home State', 'Home Postal Code', 'Home Country/Region',
    'Other Street', 'Other Street 2', 'Other Street 3', 'Other City', 'Other State', 'Other Postal Code', 'Other Country/Region',
    "Assistant's Phone", 'Business Fax', 'Business Phone', 'Business Phone 2', 'Callback', 'Car Phone', 'Company Main Phone',
    'Home Fax', 'Home Phone', 'Home Phone 2', 'ISDN', 'Mobile Phone', 'Other Fax', 'Other Phone', 'Pager', 'Primary Phone',
    'Radio Phone', 'TTY/TDD Phone', 'Telex', 'Account', 'Anniversary', "Assistant's Name", 'Billing Information', 'Birthday',
    'Business Address PO Box', 'Categories', 'Children', 'Directory Server',
    'E-mail Address', 'E-mail Type', 'E-mail Display Name', 'E-mail 2 Address', 'E-mail 2 Type', 'E-mail 2 Display Name',
    'E-mail 3 Address', 'E-mail 3 Type', 'E-mail 3 Display Name',
    'Gender', 'Government ID Number', 'Hobby', 'Home Address PO Box', 'Initials', 'Internet Free Busy', 'Keywords', 'Language',
    'Location', "Manager's Name", 'Mileage', 'Notes', 'Office Location', 'Organizational ID Number', 'Other Address PO Box',
    'Priority', 'Private', 'Profession', 'Referred By', 'Sensitivity', 'Spouse', 'User 1', 'User 2', 'User 3', 'User 4', 'Web Page',
] as const;

type Header = (typeof OUTLOOK_HEADERS)[number];

const PHONE_HEADERS = new Set<string>([
    "Assistant's Phone", 'Business Fax', 'Business Phone', 'Business Phone 2', 'Callback', 'Car Phone', 'Company Main Phone',
    'Home Fax', 'Home Phone', 'Home Phone 2', 'ISDN', 'Mobile Phone', 'Other Fax', 'Other Phone', 'Pager', 'Primary Phone',
    'Radio Phone', 'TTY/TDD Phone', 'Telex',
]);

interface Mapped {
    cells: Partial<Record<Header, string>>;
    dropped: boolean;
}

/**
 * Outlook keeps a fixed number of each kind of value: three email addresses,
 * one phone per named slot (two for home and business), one address each for
 * Business, Home and Other, one web page, and dates only in full. What does
 * not fit is left out and reported through `drops`, so the page can offer
 * Standard CSV instead.
 */
export function outlookSchema(): Schema {
    const cache = new WeakMap<Contact, Mapped>();
    const mapped = (contact: Contact): Mapped => {
        let result = cache.get(contact);

        if (result === undefined) {
            result = map(contact);
            cache.set(contact, result);
        }

        return result;
    };

    const columns: Column[] = OUTLOOK_HEADERS.map((header) => ({
        header,
        read: (contact: Contact) => mapped(contact).cells[header] ?? '',
        ...(PHONE_HEADERS.has(header) ? { plain: 'phone' as const } : header === 'Birthday' || header === 'Anniversary' ? { plain: 'date' as const } : {}),
    }));

    return { columns, delimiter: ',', bom: true, filename: 'contacts-outlook.csv', drops: (contact) => mapped(contact).dropped };
}

function map(contact: Contact): Mapped {
    const cells: Partial<Record<Header, string>> = {};
    let dropped = contact.nicknames.length > 0 || contact.titles.length > 1 || contact.roles.length > 1 || contact.urls.length > 1;
    const put = (header: Header, value: string | undefined) => {
        if (value !== undefined && value !== '') {
            cells[header] = value;
        }
    };

    put('Title', contact.name.prefix);
    put('First Name', presetFirstName(contact));
    put('Middle Name', contact.name.additional);
    put('Last Name', contact.name.family);
    put('Suffix', contact.name.suffix);
    put('Company', contact.organization[0]);
    put('Department', contact.organization.slice(1).join(', '));
    put('Job Title', contact.titles[0]);
    put('Profession', contact.roles[0]);
    put('Notes', contact.notes.join('\n\n'));
    put('Categories', contact.categories.join(';'));
    put('Web Page', contact.urls[0]?.value);

    for (const [key, header] of [['birthday', 'Birthday'], ['anniversary', 'Anniversary']] as const) {
        const date = contact[key];

        if (date !== undefined) {
            const written = outlookDate(date);

            if (written === null) {
                dropped = true;
            } else {
                put(header, written);
            }
        }
    }

    const emails: Header[] = ['E-mail Address', 'E-mail 2 Address', 'E-mail 3 Address'];
    contact.emails.forEach((email, i) => {
        const header = emails[i];

        if (header === undefined) {
            dropped = true;
        } else {
            put(header, email.value);
        }
    });

    for (const phone of contact.phones) {
        const header = phoneSlots(phone).find((slot) => cells[slot] === undefined);

        if (header === undefined) {
            dropped = true;
        } else {
            put(header, phone.value);
        }
    }

    for (const address of contact.addresses) {
        const words = kinds(address);
        const preferred = words.has('work') ? 'Business' : words.has('home') ? 'Home' : 'Other';
        const block = [preferred, 'Other'].find((name) => !blockUsed(cells, name)) as 'Business' | 'Home' | 'Other' | undefined;

        if (block === undefined) {
            dropped = true;
        } else {
            writeAddress(cells, block, address.value);
        }
    }

    return { cells, dropped };
}

/** The slots a phone may take, in order of preference, Other Phone last. */
function phoneSlots(phone: TypedValue<string>): Header[] {
    const words = kinds(phone);

    if (words.has('fax')) {
        return [words.has('home') ? 'Home Fax' : words.has('work') ? 'Business Fax' : 'Other Fax', 'Other Fax'];
    }

    if (words.has('pager')) return ['Pager', 'Other Phone'];
    if (words.has('car')) return ['Car Phone', 'Other Phone'];
    if (words.has('isdn')) return ['ISDN', 'Other Phone'];
    if (words.has('cell') || words.has('mobile') || words.has('iphone')) return ['Mobile Phone', 'Other Phone'];
    if (words.has('work')) return ['Business Phone', 'Business Phone 2', 'Other Phone'];
    if (words.has('home')) return ['Home Phone', 'Home Phone 2', 'Other Phone'];
    if (words.has('main')) return ['Primary Phone', 'Other Phone'];

    return ['Other Phone'];
}

const ADDRESS_PARTS: [string, keyof PostalAddress][] = [
    ['Street', 'street'],
    ['Street 2', 'extended'],
    ['City', 'locality'],
    ['State', 'region'],
    ['Postal Code', 'postalCode'],
    ['Country/Region', 'country'],
];

function blockUsed(cells: Partial<Record<Header, string>>, block: string): boolean {
    return [...ADDRESS_PARTS.map(([part]) => `${block} ${part}`), `${block} Address PO Box`].some(
        (header) => cells[header as Header] !== undefined,
    );
}

function writeAddress(cells: Partial<Record<Header, string>>, block: 'Business' | 'Home' | 'Other', address: PostalAddress): void {
    for (const [part, key] of ADDRESS_PARTS) {
        const value = address[key];

        if (value !== undefined) {
            cells[`${block} ${part}` as Header] = value;
        }
    }

    if (address.poBox !== undefined) {
        cells[`${block} Address PO Box` as Header] = address.poBox;
    }
}
