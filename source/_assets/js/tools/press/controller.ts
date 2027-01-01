import { filters, matches, type Query, read, type Row, searchable, write } from './query';

/**
 * The search and filters of the press page (_partials/press/): hides the rows
 * and the categories that do not match, and keeps the query in the address.
 *
 * Runs on every `turbo:load`, since Back restores a copy of the page that has
 * lost its listeners. The address is what it starts from, never the controls.
 */
export function pressPage(section: HTMLElement): void {
    const form = section.querySelector<HTMLFormElement>('[data-filters]')!;
    const search = form.elements.namedItem('q') as HTMLInputElement;
    const select = (name: string) => form.elements.namedItem(name) as HTMLSelectElement;
    const results = section.querySelector<HTMLElement>('[data-results]')!;
    const empty = section.querySelector<HTMLElement>('[data-empty]')!;
    const clears = section.querySelectorAll<HTMLButtonElement>('[data-clear]');

    const groups = [...section.querySelectorAll<HTMLElement>('[data-category-group]')].map((element) => ({
        element,
        count: element.querySelector<HTMLElement>('[data-group-count]')!,
        rows: [...element.querySelectorAll<HTMLElement>('[data-row]')].map((row) => ({ element: row, row: describe(row) })),
    }));
    const total = groups.reduce((sum, group) => sum + group.rows.length, 0);

    const draw = (query: Query) => {
        let found = 0;

        for (const group of groups) {
            let shown = 0;
            for (const { element, row } of group.rows) {
                const match = matches(row, query);
                element.hidden = !match;
                if (match) shown++;
            }
            group.element.hidden = shown === 0;
            group.count.textContent = String(shown);
            found += shown;
        }

        const active = Object.values(query).some((value) => value.trim() !== '');
        const text = active ? form.dataset['countFiltered']! : form.dataset['count']!;
        results.textContent = text.replace(':count', String(found)).replace(':total', String(total));
        form.querySelector<HTMLElement>('[data-clear]')!.hidden = !active;
        empty.hidden = found > 0;
    };

    const update = () => {
        const query = { q: search.value, ...Object.fromEntries(filters.map((name) => [name, select(name).value])) } as Query;
        draw(query);
        // Turbo keeps what it needs to go back in the state, so it stays.
        history.replaceState(history.state, '', location.pathname + write(location.search, query) + location.hash);
    };

    const offered = Object.fromEntries(filters.map((name) => [name, [...select(name).options].map((option) => option.value)]));
    const start = read(location.search, offered as Record<(typeof filters)[number], string[]>);
    search.value = start.q;
    for (const name of filters) select(name).value = start[name];
    draw(start);

    form.addEventListener('input', update);
    form.addEventListener('submit', (event) => event.preventDefault());
    for (const button of clears) {
        button.addEventListener('click', () => {
            search.value = '';
            for (const name of filters) select(name).value = '';
            update();
            search.focus();
        });
    }
}

function describe(element: HTMLElement): Row {
    const { category, language, country, year, version, tags } = element.dataset;
    const texts = [...element.querySelectorAll('[data-search]')].map((part) => part.textContent ?? '');

    return {
        category: category ?? '',
        language: language ?? '',
        country: country ?? '',
        year: year ?? '',
        version: version ?? '',
        text: searchable([...texts, tags ?? '']),
    };
}
