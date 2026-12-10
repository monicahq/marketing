import { fold } from '../search';
import type { Contact } from '../types';
import { issueCount } from './record';
import type { ListRow, SortKey, ViewerQuery, ViewerRecord } from './types';

/**
 * Search, sort and filters (specs/010-vcard-viewer/research.md R6). Each
 * record is indexed once, when its file is read: the strings searched, the
 * keys sorted on and the facts filtered by. A query then only walks that
 * index, so typing in the search box never re-reads a card.
 */

export interface IndexEntry {
    record: ViewerRecord;
    sourceName: string;
    /** Folded names, nicknames, emails and organisation, one space apart. */
    text: string;
    /** Every phone number's digits, one space apart. */
    digits: string;
    keys: Record<Exclude<SortKey, 'original'>, string>;
    /** Filter ids this record matches, the source file's included. */
    facts: Set<string>;
    issues: number;
    name: string;
    secondary: string;
    initials: string;
}

/** The name the list shows: FN, else the structured name; empty when the card has neither. */
export function displayName(contact: Contact | null): string {
    if (contact === null) {
        return '';
    }

    const { formatted, prefix, given, additional, family, suffix } = contact.name;

    return formatted ?? [prefix, given, additional, family, suffix].filter((part) => part !== undefined && part !== '').join(' ');
}

/** One or two letters for the avatar, from the name only: a contact with no name gets none. */
export function initials(name: string): string {
    const words = name.split(/\s+/).filter((word) => /\p{L}/u.test(word));
    const first = (word: string | undefined) => (word === undefined ? '' : ([...word].find((char) => /\p{L}/u.test(char)) ?? ''));

    return (first(words[0]) + (words.length > 1 ? first(words.at(-1)) : '')).toLocaleUpperCase();
}

/** What the list writes under the name: the company, else an email, else a phone. */
function secondaryOf(contact: Contact | null, named: boolean): string {
    if (contact === null) {
        return '';
    }

    const company = contact.organization[0] ?? '';
    const email = contact.emails[0]?.value ?? '';
    const phone = contact.phones[0]?.value ?? '';

    // A contact with no name is told apart by what reaches them.
    return named ? company || email || phone : email || phone || company;
}

export function indexRecord(record: ViewerRecord, sourceName: string): IndexEntry {
    const contact = record.contact;
    const name = displayName(contact);
    const facts = new Set<string>([`src:${record.sourceId}`]);
    const issues = issueCount(record);

    if (contact !== null) {
        facts.add(contact.emails.length > 0 ? 'email' : 'noemail');
        facts.add(contact.phones.length > 0 ? 'phone' : 'nophone');

        // A birthday counts when it is a real date, with or without its year.
        if (contact.birthday?.month !== undefined || contact.birthday?.day !== undefined) {
            facts.add('bday');
        }
    }

    // A photo held in the file, shown or not; an address to one elsewhere is not a photo here.
    if (record.photo !== null && record.photo.kind !== 'uri') {
        facts.add('photo');
    }

    if (issues > 0) {
        facts.add('issues');
    }

    const texts = contact === null ? [] : [name, contact.name.given, contact.name.additional, contact.name.family, ...contact.nicknames, ...contact.emails.map((email) => email.value), ...contact.organization];

    return {
        record,
        sourceName,
        text: fold(texts.filter((text) => text !== undefined && text !== '').join(' ')),
        digits: contact === null ? '' : contact.phones.map((phone) => phone.value.replace(/\D/g, '')).join(' '),
        keys: {
            displayName: name,
            firstName: contact?.name.given ?? '',
            lastName: contact?.name.family ?? '',
            company: contact?.organization[0] ?? '',
        },
        facts,
        issues,
        name,
        secondary: secondaryOf(contact, name !== ''),
        initials: initials(name),
    };
}

/**
 * Whether every term of the search is found somewhere in the record: in its
 * folded text, or, for a term with digits in it, in its phones' digits, so
 * "élise 0612" finds Elise at "06 12 34 56 78".
 */
export function matchesSearch(entry: IndexEntry, search: string): boolean {
    const terms = search.trim().split(/\s+/).filter((term) => term !== '');

    return terms.every((term) => {
        if (entry.text.includes(fold(term))) {
            return true;
        }

        const digits = term.replace(/\D/g, '');

        return digits.length >= 2 && /^[\d\s()+.\-/]+$/.test(term) && entry.digits.includes(digits);
    });
}

/** The filter groups (product spec §3.3): within one, any may match; across them, all must. */
const GROUPS: readonly (readonly string[])[] = [['email', 'phone', 'bday', 'photo'], ['noemail', 'nophone'], ['issues']];

export function matchesFilters(entry: IndexEntry, filters: readonly string[]): boolean {
    const chosen = new Set(filters);
    const groups = [...GROUPS.map((group) => group.filter((id) => chosen.has(id))), filters.filter((id) => id.startsWith('src:'))];

    return groups.every((group) => group.length === 0 || group.some((id) => entry.facts.has(id)));
}

export interface QueryResult {
    rows: ListRow[];
    count: number;
    total: number;
    /** For each filter, how many records it would match on its own, whatever else is chosen. */
    filterCounts: Record<string, number>;
    selected: string | null;
}

/**
 * The list for a query. Sorting never touches the entries' own order, so
 * "Original order" is the order of the files and of the cards in them; ties
 * keep that order, and a record missing the sort key goes last either way.
 */
export function runQuery(entries: readonly IndexEntry[], query: ViewerQuery, selected: string | null, locale: string): QueryResult {
    const matching = entries.filter((entry) => matchesFilters(entry, query.filters) && matchesSearch(entry, query.search));

    if (query.sort !== 'original') {
        const collator = new Intl.Collator(locale, { sensitivity: 'base', numeric: true });
        const key = query.sort;
        const sign = query.direction === 'desc' ? -1 : 1;
        const position = new Map(entries.map((entry, i) => [entry, i]));

        matching.sort((a, b) => {
            const left = a.keys[key];
            const right = b.keys[key];

            if (left === '' || right === '') {
                return left === right ? (position.get(a) ?? 0) - (position.get(b) ?? 0) : left === '' ? 1 : -1;
            }

            return sign * collator.compare(left, right) || (position.get(a) ?? 0) - (position.get(b) ?? 0);
        });
    }

    const filterCounts: Record<string, number> = {};

    for (const entry of entries) {
        for (const fact of entry.facts) {
            filterCounts[fact] = (filterCounts[fact] ?? 0) + 1;
        }
    }

    // The selection stays while it is still in the list; otherwise the first
    // readable record of the list, and nothing when there is none.
    const kept = selected !== null && matching.some((entry) => entry.record.id === selected);
    const next = kept ? selected : (matching.find((entry) => entry.record.contact !== null)?.record.id ?? null);

    return {
        rows: matching.slice(0, Math.max(0, query.limit)).map(row),
        count: matching.length,
        total: entries.length,
        filterCounts,
        selected: next,
    };
}

export function row(entry: IndexEntry): ListRow {
    return {
        id: entry.record.id,
        name: entry.name,
        secondary: entry.secondary,
        issues: entry.issues,
        readable: entry.record.contact !== null,
        ordinal: entry.record.ordinal,
        hasPhoto: entry.record.photo?.kind === 'embedded',
        initials: entry.initials,
        source: entry.sourceName,
    };
}
