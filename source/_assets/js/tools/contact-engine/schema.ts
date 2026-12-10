import { googleSchema } from './profiles/google';
import { outlookSchema } from './profiles/outlook';
import { standardSchema } from './profiles/standard';
import { LIMITS, type Contact, type ExportOptions, type Schema } from './types';

export class TooManyColumns extends Error {
    constructor(readonly count: number) {
        super(`${count} columns is more than the ${LIMITS.columns} a file may have.`);
    }
}

/**
 * The columns of a file for these options, worked out over every exportable
 * contact. The preview and the download both call this, which is what makes
 * the preview a true picture of the file. Above the column limit it throws
 * rather than cutting anything off.
 */
export function buildSchema(options: ExportOptions, contacts: readonly Contact[]): Schema {
    const schema =
        options.profile === 'google'
            ? googleSchema(contacts)
            : options.profile === 'outlook'
              ? outlookSchema()
              : standardSchema(contacts, options.fields, options.delimiter, options.bom);

    if (schema.columns.length > LIMITS.columns) {
        throw new TooManyColumns(schema.columns.length);
    }

    return schema;
}
