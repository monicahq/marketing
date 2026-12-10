import type { ColumnMapping, MappingTarget } from '../types';
import { sameSlot, TARGETS } from './registry';

export interface MappingProblem {
    code: 'mapping-collision' | 'type-without-value';
    column: number;
    /** For a collision, the other columns writing the same value. */
    with?: number[];
}

/**
 * What blocks the download until the reader changes it (specs/009-csv-to-
 * vcard/research.md R6):
 *
 * - `mapping-collision`: two columns writing one single value (two columns
 *   as Company, or as the city of address 1). Every column involved is
 *   named, because nothing decides which one should win.
 * - `type-without-value`: a type column whose group has no value: "Email 2
 *   Type" with no "Email 2".
 */
export function validateMapping(columns: readonly ColumnMapping[]): MappingProblem[] {
    const assigned = columns.flatMap((mapping) =>
        mapping.target !== null && mapping.target !== 'ignore' ? [{ column: mapping.column, target: mapping.target }] : [],
    );
    const problems: MappingProblem[] = [];

    for (const { column, target } of assigned) {
        const others = assigned.filter((other) => other.column !== column && sameSlot(other.target, target)).map((other) => other.column);

        if (others.length > 0) {
            problems.push({ code: 'mapping-collision', column, with: others });
        }

        if (TARGETS[target.key].isType && !assigned.some((other) => isValueOf(other.target, target))) {
            problems.push({ code: 'type-without-value', column });
        }
    }

    return problems;
}

/** Whether `value` is a value (not a type) in the same group as the type column `type`. */
function isValueOf(value: MappingTarget, type: MappingTarget): boolean {
    const info = TARGETS[value.key];

    return info.group === TARGETS[type.key].group && !info.isType && (value.group ?? 1) === (type.group ?? 1);
}
