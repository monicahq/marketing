import type { ColumnMapping, CsvColumn, MappingTarget } from '../types';
import { type Alias, fold, numbered, OUTLOOK_ALIASES, outlookContext, PLAIN_ALIASES } from './aliases';
import { acceptsFixedType, type GroupKind, sameSlot, TARGETS } from './registry';

/**
 * The automatic mapping of a file's columns (specs/009-csv-to-vcard/
 * research.md R5). Deterministic: the same headings always give the same
 * mapping.
 *
 * - The reader's own choices (`origin: 'manual'`) in `previous` are kept as
 *   they are, and nothing suggested may take a slot one of them holds.
 * - A heading is looked up once folded: the numbered forms first, then
 *   Outlook's own words when the file is an Outlook export, then the plain
 *   aliases. A heading found nowhere stays unassigned.
 * - Numbered headings keep their number as their group. Columns sharing a
 *   slot (one Outlook address) share one group. Every other column joins
 *   the group of its kind the previous such column opened, unless that
 *   group already holds its target, in which case it opens the lowest group
 *   left free: Street, City and Country make one address, "Phone" and
 *   "Phone Type" one phone, and "Email" then "Work Email" two emails.
 * - A second column for a single value (two "Company" columns) stays
 *   unassigned rather than colliding.
 * - A file without headings gets no suggestion at all.
 */
export function suggestMapping(columns: readonly CsvColumn[], hasHeader: boolean, previous: readonly ColumnMapping[] = []): ColumnMapping[] {
    const manual = new Map(previous.filter((mapping) => mapping.origin === 'manual').map((mapping) => [mapping.column, mapping]));
    const folded = columns.map((column) => fold(column.heading));
    const outlook = hasHeader && outlookContext(folded);
    const aliases = columns.map((column, i): Alias | null => {
        if (!hasHeader || manual.has(column.index)) {
            return null;
        }

        const heading = folded[i] ?? '';

        return numbered(heading, outlook) ?? (outlook ? OUTLOOK_ALIASES.get(heading) : undefined) ?? PLAIN_ALIASES.get(heading) ?? null;
    });

    // Groups already spoken for: by a reader's choice, or by a numbered heading.
    const used: Record<GroupKind, Set<number>> = { email: new Set(), phone: new Set(), address: new Set(), url: new Set() };
    const claim = (target: MappingTarget) => {
        const kind = TARGETS[target.key].group;

        if (kind !== undefined && target.group !== undefined) {
            used[kind].add(target.group);
        }
    };

    for (const mapping of manual.values()) {
        if (mapping.target !== null && mapping.target !== 'ignore') {
            claim(mapping.target);
        }
    }

    for (const alias of aliases) {
        if (alias !== null && alias.key !== 'ignore' && alias.group !== undefined) {
            claim({ key: alias.key, group: alias.group });
        }
    }

    const slots = new Map<string, number>();
    const plain = new Map<GroupKind, number>();
    const next = (kind: GroupKind) => {
        let group = 1;

        while (used[kind].has(group)) {
            group++;
        }

        used[kind].add(group);

        return group;
    };

    const taken: MappingTarget[] = [...manual.values()].flatMap((mapping) => (mapping.target !== null && mapping.target !== 'ignore' ? [mapping.target] : []));

    return columns.map((column, i): ColumnMapping => {
        const kept = manual.get(column.index);

        if (kept !== undefined) {
            return kept;
        }

        const alias = aliases[i] ?? null;

        if (alias === null) {
            return { column: column.index, target: null, origin: 'automatic' };
        }

        if (alias.key === 'ignore') {
            return { column: column.index, target: 'ignore', origin: 'automatic' };
        }

        const target: MappingTarget = { key: alias.key };
        const kind = TARGETS[alias.key].group;

        if (kind !== undefined) {
            if (alias.group !== undefined) {
                target.group = alias.group;
            } else if (alias.slot !== undefined) {
                const group = slots.get(alias.slot) ?? next(kind);
                slots.set(alias.slot, group);
                target.group = group;
            } else {
                const open = plain.get(kind);
                const group = open !== undefined && !taken.some((other) => other.key === alias.key && other.group === open) ? open : next(kind);
                plain.set(kind, group);
                target.group = group;
            }
        }

        if (alias.fixedType !== undefined && acceptsFixedType(target)) {
            target.fixedType = alias.fixedType;
        }

        if (taken.some((other) => sameSlot(other, target))) {
            return { column: column.index, target: null, origin: 'automatic' };
        }

        taken.push(target);

        return { column: column.index, target, origin: 'automatic' };
    });
}
