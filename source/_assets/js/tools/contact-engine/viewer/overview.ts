import type { ContactDate, PostalAddress, TypedValue } from '../types';
import { unescapeText } from '../values';
import type { OverviewRow, OverviewSection, ViewerProperty, ViewerRecord } from './types';

/**
 * The Overview tab's sections (product spec §3.4, research.md R5), in their
 * order, each only when it holds something. Values are as the file states
 * them: a phone number is not reformatted, a birthday without a year gets
 * none, and a label is the file's own word, never one the viewer chose.
 *
 * The page translates `labelKey` (what the row is: email, phone) and writes
 * `label` beside it (the file's label: home, work, Studio).
 */
export function overview(record: ViewerRecord): OverviewSection[] {
    const contact = record.contact;

    if (contact === null) {
        return [];
    }

    const props = record.properties;
    const appleLabels = new Map<string, string>();

    for (const property of props) {
        if (property.name === 'X-ABLABEL' && property.group !== undefined && property.value !== null) {
            appleLabels.set(property.group.toUpperCase(), appleLabel(unescapeText(property.value).trim()));
        }
    }

    const labelOf = (property: ViewerProperty): string => {
        const apple = property.group === undefined ? undefined : appleLabels.get(property.group.toUpperCase());

        if (apple !== undefined && apple !== '') {
            return apple;
        }

        const types = property.params.find(([key]) => key === 'TYPE')?.[1] ?? [];

        return types.filter((type) => type.toLowerCase() !== 'pref').join(', ');
    };
    const typed = <T>(value: TypedValue<T>): string => value.label ?? value.types.join(', ');
    const text = (property: ViewerProperty): string => unescapeText(property.value ?? '').trim();
    const named = (name: string) => props.filter((property) => property.name === name && property.value !== null && text(property) !== '');
    const row = (labelKey: string, value: string, label = ''): OverviewRow => ({ labelKey, value, label });

    const sections: OverviewSection[] = [];
    const add = (key: string, rows: OverviewRow[]) => {
        if (rows.length > 0) {
            sections.push({ key, rows });
        }
    };

    const name = contact.name;
    add('identity', [
        ...(name.formatted === undefined ? [] : [row('fullName', name.formatted)]),
        ...(name.prefix === undefined ? [] : [row('prefix', name.prefix)]),
        ...(name.given === undefined ? [] : [row('given', name.given)]),
        ...(name.additional === undefined ? [] : [row('additional', name.additional)]),
        ...(name.family === undefined ? [] : [row('family', name.family)]),
        ...(name.suffix === undefined ? [] : [row('suffix', name.suffix)]),
        ...contact.nicknames.map((nickname) => row('nickname', nickname)),
    ]);

    add('contact', [
        ...contact.emails.map((email) => row('email', email.value, typed(email))),
        ...contact.phones.map((phone) => row('phone', phone.value, typed(phone))),
        ...named('IMPP').map((property) => row('impp', text(property), labelOf(property))),
    ]);

    const [company, ...units] = contact.organization;
    add('work', [
        ...(company === undefined || company === '' ? [] : [row('company', company)]),
        ...units.map((unit) => row('department', unit)),
        ...contact.titles.map((title) => row('title', title)),
        ...contact.roles.map((role) => row('role', role)),
    ]);

    add('addresses', [
        ...contact.addresses.map((address) => row('address', addressText(address.value), typed(address))),
        ...named('LABEL').map((property) => row('addressLabel', text(property), labelOf(property))),
    ]);

    const dates: OverviewRow[] = [];
    const date = (labelKey: string, value: ContactDate | undefined) => {
        if (value === undefined) {
            return;
        }

        const parts: OverviewRow['date'] = {};

        if (value.year !== undefined) parts.year = value.year;
        if (value.month !== undefined) parts.month = value.month;
        if (value.day !== undefined) parts.day = value.day;

        const entry = row(labelKey, value.raw);

        if (Object.keys(parts).length === 0) {
            entry.noteKey = 'invalidDate';
        } else {
            entry.date = parts;
        }

        dates.push(entry);
    };
    date('birthday', contact.birthday);
    date('anniversary', contact.anniversary);
    add('dates', dates);

    add('websites', contact.urls.map((url) => row('website', url.value, typed(url))));

    add('relationships', [
        ...named('RELATED').map((property) => row('related', text(property), labelOf(property))),
        ...named('X-ABRELATEDNAMES').map((property) => row('related', text(property), labelOf(property))),
    ]);

    add('notes', [
        ...contact.notes.map((note) => row('note', note)),
        ...(contact.categories.length === 0 ? [] : [row('categories', contact.categories.join(', '))]),
    ]);

    if (record.photo !== null) {
        add('media', [{ labelKey: 'photo', label: '', value: '', noteKey: `photo.${record.photo.kind}` }]);
    }

    const metadata: OverviewRow[] = [];

    if (record.version !== null) metadata.push(row('version', record.version));
    if (contact.uid !== undefined) metadata.push({ ...row('uid', contact.uid), mono: true });

    for (const property of named('REV')) {
        metadata.push({ ...row('rev', text(property)), mono: true });
    }

    add('metadata', metadata);

    return sections;
}

/** An address as lines: street, then town, region and postal code, then country. */
function addressText(address: PostalAddress): string {
    const town = [address.locality, address.region, address.postalCode].filter((part) => part !== undefined && part !== '').join(' ');

    return [address.poBox, address.extended, address.street, town, address.country].filter((part) => part !== undefined && part !== '').join('\n');
}

/** Apple writes its own labels as `_$!<Mobile>!$_`, and a custom one as typed. */
function appleLabel(label: string): string {
    return /^_\$!<(.*)>!\$_$/.exec(label)?.[1] ?? label;
}

