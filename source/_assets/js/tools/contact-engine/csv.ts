import { guardCell } from './guard';
import type { Column, Contact, Schema } from './types';

/** The cells of one contact, as written to the file before quoting. */
export function row(columns: Column[], contact: Contact): string[] {
    return columns.map((column) => guardCell(column.read(contact), column.plain));
}

/**
 * The file (RFC 4180): CRLF after every record, the last one included; a
 * field quoted when it holds the delimiter, a double quote, CR or LF, with
 * its double quotes doubled. Every row is built from the same columns as the
 * header, so every row has the header's length.
 */
export function writeCsv(schema: Schema, contacts: Iterable<Contact>): Uint8Array {
    const { columns, delimiter } = schema;
    const lines: string[] = [columns.map((column) => quote(column.header, delimiter)).join(delimiter)];

    for (const contact of contacts) {
        const cells = row(columns, contact);

        if (cells.length !== columns.length) {
            throw new Error('A row does not have the header’s length.');
        }

        lines.push(cells.map((cell) => quote(cell, delimiter)).join(delimiter));
    }

    return new TextEncoder().encode((schema.bom ? '\ufeff' : '') + lines.join('\r\n') + '\r\n');
}

export function quote(field: string, delimiter: string): string {
    return field.includes(delimiter) || /["\r\n]/.test(field) ? `"${field.replace(/"/g, '""')}"` : field;
}
