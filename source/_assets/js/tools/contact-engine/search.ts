import type { Contact } from './types';

/**
 * Whether a contact matches the preview's search: its names, its email
 * addresses, or its phone numbers. Case and accents are ignored ("zoe" finds
 * Zoé), and a query of three digits or more is also compared with the phone
 * numbers' digits alone, so "5550101" finds "+1 (514) 555-0101".
 */
export function matches(contact: Contact, query: string): boolean {
    const needle = fold(query.trim());

    if (needle === '') {
        return true;
    }

    const { formatted, given, additional, family } = contact.name;
    const texts = [formatted, [given, additional, family].filter(Boolean).join(' '), ...contact.nicknames, ...contact.emails.map((email) => email.value)];

    if (texts.some((text) => text !== undefined && fold(text).includes(needle))) {
        return true;
    }

    if (contact.phones.some((phone) => fold(phone.value).includes(needle))) {
        return true;
    }

    const digits = query.replace(/\D/g, '');

    return digits.length >= 3 && contact.phones.some((phone) => phone.value.replace(/\D/g, '').includes(digits));
}

/** Lower case without accents: "Zoé" and "ZOE" both give "zoe". */
export function fold(text: string): string {
    return text.normalize('NFD').replace(/\p{M}/gu, '').toLocaleLowerCase();
}
