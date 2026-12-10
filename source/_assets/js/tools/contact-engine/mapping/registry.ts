import type { FixedType, MappingTarget, TargetKey } from '../types';

/** The values a contact can hold several of, each column of one group describing one value. */
export type GroupKind = 'email' | 'phone' | 'address' | 'url';

export type Section = 'name' | 'email' | 'phone' | 'address' | 'work' | 'dates' | 'other';

export interface TargetInfo {
    section: Section;
    /** Set on the targets of a group: every column of email 2 describes one email. */
    group?: GroupKind;
    /** The type column of a group: what kind of value it is, not a value itself. */
    isType?: boolean;
    /** Several columns may feed it, every value kept in column order. */
    repeatable?: boolean;
}

/**
 * The closed list of destinations (specs/009-csv-to-vcard/research.md R5,
 * R6), in the order the select lists them. Nothing outside it is ever
 * written to a card: a column's heading never becomes a property name.
 */
export const TARGETS: Readonly<Record<TargetKey, TargetInfo>> = {
    givenName: { section: 'name' },
    familyName: { section: 'name' },
    additionalName: { section: 'name' },
    namePrefix: { section: 'name' },
    nameSuffix: { section: 'name' },
    fullName: { section: 'name' },
    nickname: { section: 'name', repeatable: true },
    email: { section: 'email', group: 'email' },
    emailType: { section: 'email', group: 'email', isType: true },
    phone: { section: 'phone', group: 'phone' },
    phoneType: { section: 'phone', group: 'phone', isType: true },
    addressStreet: { section: 'address', group: 'address' },
    addressExtended: { section: 'address', group: 'address' },
    addressPoBox: { section: 'address', group: 'address' },
    addressLocality: { section: 'address', group: 'address' },
    addressRegion: { section: 'address', group: 'address' },
    addressPostalCode: { section: 'address', group: 'address' },
    addressCountry: { section: 'address', group: 'address' },
    addressType: { section: 'address', group: 'address', isType: true },
    url: { section: 'other', group: 'url' },
    urlType: { section: 'other', group: 'url', isType: true },
    company: { section: 'work' },
    department: { section: 'work' },
    title: { section: 'work', repeatable: true },
    role: { section: 'work', repeatable: true },
    birthday: { section: 'dates' },
    anniversary: { section: 'dates' },
    note: { section: 'other', repeatable: true },
    category: { section: 'other', repeatable: true },
    uid: { section: 'other' },
};

export const SECTIONS: readonly Section[] = ['name', 'email', 'phone', 'address', 'work', 'dates', 'other'];

/** The types a reader can fix for a group without a type column. */
export const FIXED_TYPES: Readonly<Record<GroupKind, readonly FixedType[]>> = {
    email: ['home', 'work'],
    phone: ['cell', 'home', 'work', 'fax'],
    address: ['home', 'work'],
    url: ['home', 'work'],
};

/**
 * Whether two columns would write the same single value: the same target,
 * in the same group for the targets of a group. A repeatable target never
 * collides: every column adds a value.
 */
export function sameSlot(a: MappingTarget, b: MappingTarget): boolean {
    return a.key === b.key && !TARGETS[a.key].repeatable && (a.group ?? 1) === (b.group ?? 1);
}

/** Whether a fixed type is offered for this target. */
export function acceptsFixedType(target: MappingTarget): boolean {
    const info = TARGETS[target.key];

    return info.group !== undefined && !info.isType;
}
