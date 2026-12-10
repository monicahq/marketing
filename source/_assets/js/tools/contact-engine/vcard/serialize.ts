import type { GroupKind } from '../mapping/registry';
import type { Contact, ContactDate, PostalAddress, TypedValue, VCardVersion } from '../types';
import { fold, quotedPrintableLine } from './fold';
import { allowedTypes, partialDates, supports } from './profiles';

/**
 * The vCard writer (specs/009-csv-to-vcard/contracts/vcard-output.md): one
 * profile per version, never 4.0 with its VERSION line changed.
 *
 * Property names and parameters come from this file only. Every value goes
 * through its version's escaping, so a cell holding a line break, a colon or
 * `END:VCARD` stays text inside its own property: a CSV cannot add a
 * property, a parameter or a card.
 */
export function serializeCard(contact: Contact, version: VCardVersion): string {
    const out: string[] = ['BEGIN:VCARD\r\n', `VERSION:${version}\r\n`];
    const text = (name: string, value: string, params = '') => out.push(line(version, name, params, escapeText(version, value)));
    const structured = (name: string, components: readonly string[], params = '') =>
        out.push(line(version, name, params, components.map((component) => escapeComponent(version, component)).join(';')));

    const { family, given, additional, prefix, suffix, formatted } = contact.name;
    structured('N', [family ?? '', given ?? '', additional ?? '', prefix ?? '', suffix ?? '']);
    text('FN', formatted ?? '');

    if (contact.nicknames.length > 0 && supports(version, 'NICKNAME')) {
        out.push(line(version, 'NICKNAME', '', contact.nicknames.map((nickname) => escapeText(version, nickname)).join(',')));
    }

    if (contact.organization.some((unit) => unit !== '')) {
        structured('ORG', contact.organization);
    }

    for (const title of contact.titles) text('TITLE', title);
    for (const role of contact.roles) text('ROLE', role);
    for (const email of contact.emails) text('EMAIL', email.value, params(version, 'email', email));
    for (const phone of contact.phones) text('TEL', phone.value, params(version, 'phone', phone));

    for (const address of contact.addresses) {
        structured('ADR', addressComponents(address.value), params(version, 'address', address));
    }

    for (const url of contact.urls) {
        out.push(line(version, 'URL', params(version, 'url', url), uri(url.value)));
    }

    for (const [name, date] of [['BDAY', contact.birthday], ['ANNIVERSARY', supports(version, 'ANNIVERSARY') ? contact.anniversary : undefined]] as const) {
        if (date === undefined) {
            continue;
        }

        const value = dateValue(version, date);

        if (value !== null) {
            out.push(line(version, name, '', value));
        } else if (version === '4.0' && date.year === undefined && date.month === undefined && date.day === undefined) {
            // Only 4.0 has text dates ("circa 1800"), and only for a value that is no date at all.
            out.push(line(version, name, ';VALUE=text', escapeText(version, date.raw)));
        }
    }

    for (const note of contact.notes) text('NOTE', note);

    if (contact.categories.length > 0 && supports(version, 'CATEGORIES')) {
        out.push(line(version, 'CATEGORIES', '', contact.categories.map((category) => escapeText(version, category)).join(',')));
    }

    if (contact.uid !== undefined) {
        // In 4.0 a UID is a URI unless it says otherwise.
        const isUri = /^[a-z][a-z0-9+.-]*:\S+$/i.test(contact.uid);
        out.push(line(version, 'UID', version === '4.0' && !isUri ? ';VALUE=text' : '', escapeText(version, contact.uid)));
    }

    out.push('END:VCARD\r\n');

    return out.join('');
}

/** The whole file: every card in order, UTF-8 without a byte order mark. */
export function serializeBatch(contacts: Iterable<Contact>, version: VCardVersion): Uint8Array {
    const cards: string[] = [];

    for (const contact of contacts) {
        cards.push(serializeCard(contact, version));
    }

    return new TextEncoder().encode(cards.join(''));
}

/**
 * One content line. In 2.1, a value with anything but printable ASCII in it
 * (an accent, a line break), or too long for one line, is written in
 * quoted-printable UTF-8, as 2.1 exporters do; 3.0 and 4.0 write UTF-8 and
 * fold.
 */
function line(version: VCardVersion, name: string, params: string, value: string): string {
    if (version !== '2.1') {
        return fold(`${name}${params}:${value}`);
    }

    const plain = `${name}${params}:${value}`;

    if (/^[\x20-\x7e]*$/.test(plain) && plain.length <= 75) {
        return `${plain}\r\n`;
    }

    return quotedPrintableLine(`${name}${params};CHARSET=UTF-8;ENCODING=QUOTED-PRINTABLE:`, value);
}

/**
 * Text escaping, 3.0 and 4.0: backslash, comma and line break (RFC 6350
 * §3.4, which RFC 2426 readers follow too). A semicolon only separates the
 * components of N, ADR and ORG, so it is escaped there and nowhere else, as
 * an independent parser expects. 2.1 has no escaping for a single value; a
 * line break is carried by quoted-printable instead.
 */
function escapeText(version: VCardVersion, value: string): string {
    const normalized = value.replace(/\r\n?/g, '\n');

    if (version === '2.1') {
        return normalized;
    }

    return normalized.replace(/\\/g, '\\\\').replace(/,/g, '\\,').replace(/\n/g, '\\n');
}

/** A component of N, ORG or ADR: its semicolons escaped too, in every version, since they separate components. */
function escapeComponent(version: VCardVersion, value: string): string {
    return escapeText(version, value).replace(/;/g, '\\;');
}

/** A URL is a URI, not text: only control characters are removed, so it cannot break the line. */
function uri(value: string): string {
    return value.replace(/[\x00-\x1f\x7f]/g, '');
}

function addressComponents(address: PostalAddress): string[] {
    return [address.poBox, address.extended, address.street, address.locality, address.region, address.postalCode, address.country].map((part) => part ?? '');
}

/** TYPE and preference, per version; only types the version defines (the row mapper warned about the rest). */
function params(version: VCardVersion, kind: GroupKind, value: TypedValue<unknown>): string {
    const allowed = allowedTypes(version, kind);
    let types = value.types.filter((type) => allowed.has(type));

    // 2.1 and 3.0 say what an email address is; 4.0 has only one kind.
    if (kind === 'email' && version !== '4.0' && !types.includes('internet')) {
        types = ['internet', ...types];
    }

    const preferred = value.preference === 1;

    if (version === '2.1') {
        return [...types.map((type) => type.toUpperCase()), ...(preferred ? ['PREF'] : [])].map((token) => `;${token}`).join('');
    }

    if (version === '3.0') {
        const tokens = [...types.map((type) => type.toUpperCase()), ...(preferred ? ['PREF'] : [])];

        return tokens.length > 0 ? `;TYPE=${tokens.join(',')}` : '';
    }

    return `${types.length > 0 ? `;TYPE=${types.join(',')}` : ''}${preferred ? ';PREF=1' : ''}`;
}

/**
 * BDAY and ANNIVERSARY. 2.1 and 4.0 write the basic form (`19900314`), 3.0
 * the extended one (`1990-03-14`), as each specification's examples do.
 * Only 4.0 has partial dates (`--0314`, `1990-03`, `1990`); null when the
 * version cannot write this one (the row mapper has already left it out).
 */
function dateValue(version: VCardVersion, date: ContactDate): string | null {
    const { year, month, day } = date;
    const two = (value: number) => String(value).padStart(2, '0');
    const four = (value: number) => String(value).padStart(4, '0');

    if (year !== undefined && month !== undefined && day !== undefined) {
        return version === '3.0' ? `${four(year)}-${two(month)}-${two(day)}` : `${four(year)}${two(month)}${two(day)}`;
    }

    if (!partialDates(version)) {
        return null;
    }

    if (month !== undefined && day !== undefined) return `--${two(month)}${two(day)}`;
    if (year !== undefined && month !== undefined) return `${four(year)}-${two(month)}`;
    if (year !== undefined) return four(year);
    if (month !== undefined) return `--${two(month)}`;
    if (day !== undefined) return `---${two(day)}`;

    return null;
}
