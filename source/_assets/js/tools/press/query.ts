import { fold } from '../contact-engine/search';

/** The five filters of the press page, named as in its address. */
export const filters = ['category', 'language', 'country', 'year', 'version'] as const;

type Filter = (typeof filters)[number];

/** What the reader asked for. An empty string asks for nothing. */
export type Query = Record<'q' | Filter, string>;

/** One mention: its own filter values, and its searchable text, folded. */
export type Row = Record<'text' | Filter, string>;

/** A row's text as `matches` compares it: no capitals, no accents. */
export const searchable = (parts: string[]): string => fold(parts.join(' '));

/** Whether a mention passes every filter and holds every word of the search. */
export function matches(row: Row, query: Query): boolean {
    return filters.every((name) => query[name] === '' || row[name] === query[name])
        && fold(query.q).split(/\s+/).every((word) => row.text.includes(word));
}

/**
 * The query an address carries. A value its filter does not offer, such as a
 * country that left the catalogue, is ignored and the rest still applies.
 */
export function read(search: string, offered: Record<Filter, string[]>): Query {
    const params = new URLSearchParams(search);
    const value = (name: Filter) => offered[name].find((option) => option === params.get(name)) ?? '';

    return {
        q: params.get('q')?.trim() ?? '',
        category: value('category'),
        language: value('language'),
        country: value('country'),
        year: value('year'),
        version: value('version'),
    };
}

/** The same address with this query in it, other parameters kept. */
export function write(search: string, query: Query): string {
    const params = new URLSearchParams(search);

    for (const name of ['q', ...filters] as const) {
        const value = query[name].trim();
        value === '' ? params.delete(name) : params.set(name, value);
    }

    const text = params.toString();

    return text === '' ? '' : `?${text}`;
}
