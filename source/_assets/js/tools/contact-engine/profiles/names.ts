import type { Contact } from '../types';

/**
 * The First Name cell of a preset. Neither Google's format nor Outlook's has
 * a column for the full name: each composes it from the parts. A card with a
 * full name and no parts (a company, often) would arrive with no name at all,
 * so its full name goes in First Name. Nothing is invented: it is the card's
 * own text, in the one column that will show it.
 */
export function presetFirstName(contact: Contact): string {
    const { given, family, additional, formatted } = contact.name;

    if (given === undefined && family === undefined && additional === undefined) {
        return formatted ?? '';
    }

    return given ?? '';
}
