import type { Diagnostic } from '../contact-engine/types';
import type { ListRow, OverviewRow, OverviewSection, RecordDetail, SortKey, Totals, ViewerProperty, ViewerSource } from '../contact-engine/viewer/types';
import { saveFile } from '../shared/download';
import type { Reply, Request } from './protocol';

/**
 * The viewer's page side, as `Alpine.data('vcardViewer')`. It holds what the
 * reader chose and what the worker last said. The contacts live in the
 * worker; the page keeps only the `File` objects the reader handed it, so it
 * can cut one record's exact bytes out of its own file for a download
 * (research.md R6), and the object URLs of the photos it shows.
 *
 * Every request carries an id, and a reply to a request since replaced is
 * dropped. Nothing here calls the network except the two sample files, and
 * those only on the reader's request. Every value read from a file reaches
 * the page through `x-text`, never as HTML.
 */

type Plural = Partial<Record<Intl.LDMLPluralRule, string>> & { other: string };
type Copy = { [key: string]: string | Plural | Copy };
type Phase = 'empty' | 'reading' | 'ready';
type Tab = 'overview' | 'properties' | 'raw';
type Toast = { title: string; body: string; tone: 'success' | 'danger' };
type Notice = { title: string; body: string };

const SAMPLES = ['/assets/tools/viewer-icloud.vcf', '/assets/tools/viewer-old-phone.vcf'];
const SAMPLE_NAMES = ['sample.icloud', 'sample.old'];
const STEP = 100;
const DEBOUNCE = 150;
const VCARD_TYPE = 'text/vcard;charset=utf-8';
const PHOTO_TYPES = { jpeg: 'image/jpeg', png: 'image/png', gif: 'image/gif', webp: 'image/webp' } as const;
const TABS: Tab[] = ['overview', 'properties', 'raw'];
/** Long values in Properties fold past this many characters. */
const FOLD = 280;

export const FILTER_GROUPS = [
    { key: 'details', items: ['email', 'phone', 'bday', 'photo'] },
    { key: 'missing', items: ['noemail', 'nophone'] },
    { key: 'issues', items: ['issues'] },
] as const;

export function vcardViewer(copy: Copy, tints: string[] = []) {
    const locale = document.documentElement.lang || 'en';
    const plurals = new Intl.PluralRules(locale);
    const numbers = new Intl.NumberFormat(locale);

    // Out of Alpine's reactive state on purpose: none of it renders.
    let worker: Worker | null = null;
    let nextId = 1;
    let addId = 0;
    let queryId = 0;
    let detailId = 0;
    let reading: File[] = [];
    let searchTimer: ReturnType<typeof setTimeout> | undefined;
    let toastTimer: ReturnType<typeof setTimeout> | undefined;
    let input: HTMLInputElement | null = null;
    let copyWhenRaw = false;
    let narrowQuery: MediaQueryList | null = null;
    const files = new Map<number, File>();
    const photos = new Map<string, string>();
    const asked = new Set<string>();

    const lookup = (path: string): string | Plural | Copy | undefined =>
        path.split('.').reduce<string | Plural | Copy | undefined>((node, key) => (typeof node === 'object' ? (node as Copy)[key] : undefined), copy);

    const fill = (text: string, values: Record<string, string | number>): string =>
        text.replace(/:([a-zA-Z]+)/g, (match, key: string) => {
            const value = values[key];

            return value === undefined ? match : typeof value === 'number' ? numbers.format(value) : value;
        });

    const forgetPhotos = (keep: (recordId: string) => boolean = () => false) => {
        for (const [recordId, url] of photos) {
            if (!keep(recordId)) {
                URL.revokeObjectURL(url);
                photos.delete(recordId);
                asked.delete(recordId);
            }
        }
    };

    return {
        phase: 'empty' as Phase,
        dragging: false,
        sources: [] as ViewerSource[],
        totals: { records: 0, readable: 0, unreadable: 0, withIssues: 0 } as Totals,
        progress: 0,
        progressText: '',
        notice: null as Notice | null,
        error: '',
        live: '',
        filesOpen: false,

        search: '',
        sort: 'original' as SortKey,
        direction: 'asc' as 'asc' | 'desc',
        filters: [] as string[],
        filtersOpen: false,
        limit: STEP,
        rows: [] as ListRow[],
        count: 0,
        filterCounts: {} as Record<string, number>,

        selected: null as string | null,
        detail: null as RecordDetail | null,
        tab: 'overview' as Tab,
        rawFull: null as string | null,
        wrap: true,
        open: [] as number[],
        photoUrls: {} as Record<string, string>,

        narrow: false,
        showDetail: false,
        toast: null as Toast | null,

        init(this: { $el: HTMLElement; $refs: Record<string, HTMLElement>; narrow: boolean }) {
            input = (this.$refs['input'] as HTMLInputElement | undefined) ?? null;
            narrowQuery = window.matchMedia('(max-width: 767px)');
            this.narrow = narrowQuery.matches;
            narrowQuery.addEventListener('change', (event) => {
                this.narrow = event.matches;
            });

            // Says the viewer is listening: its code arrives after the page,
            // so the browser tests wait for this before using it.
            this.$el.dataset['ready'] = '';
        },

        destroy() {
            worker?.terminate();
            worker = null;
            clearTimeout(searchTimer);
            clearTimeout(toastTimer);
            forgetPhotos();
            files.clear();
        },

        // ----- Copy ------------------------------------------------------------

        t(path: string, values: Record<string, string | number> = {}): string {
            const text = lookup(path);

            return typeof text === 'string' ? fill(text, values) : path;
        },

        n(path: string, count: number, values: Record<string, string | number> = {}): string {
            const forms = lookup(path) as Plural | undefined;
            const text = forms?.[plurals.select(count)] ?? forms?.other;

            return text === undefined ? path : fill(text, { count, ...values });
        },

        number(value: number): string {
            return numbers.format(value);
        },

        size(bytes: number): string {
            const megabytes = bytes >= 1024 * 1024;

            return new Intl.NumberFormat(locale, {
                style: 'unit',
                unit: megabytes ? 'megabyte' : 'kilobyte',
                maximumFractionDigits: megabytes ? 1 : 0,
            }).format(Math.max(bytes / (megabytes ? 1024 * 1024 : 1024), bytes > 0 ? 1 : 0));
        },

        // ----- Files -------------------------------------------------------------

        browse() {
            input?.click();
        },

        picked(event: Event) {
            const field = event.target as HTMLInputElement;
            const chosen = [...(field.files ?? [])];

            // Cleared so that choosing the same file again still fires.
            field.value = '';
            this.add(chosen);
        },

        dragEnter(event: DragEvent) {
            if (event.dataTransfer?.types.includes('Files')) {
                this.dragging = true;
            }
        },

        dragLeave(event: DragEvent) {
            const area = event.currentTarget as HTMLElement;

            if (!(event.relatedTarget instanceof Node) || !area.contains(event.relatedTarget)) {
                this.dragging = false;
            }
        },

        dropped(event: DragEvent) {
            this.dragging = false;
            this.add([...(event.dataTransfer?.files ?? [])]);
        },

        /** The two sample files, fetched from this site on request only (FR-017). */
        async sample() {
            try {
                const chosen = await Promise.all(
                    SAMPLES.map(async (url, index) => {
                        const response = await fetch(url, { credentials: 'omit' });

                        if (!response.ok) {
                            throw new Error(String(response.status));
                        }

                        return new File([await response.blob()], this.t(SAMPLE_NAMES[index] ?? ''), { type: 'text/vcard' });
                    }),
                );
                this.add(chosen);
            } catch {
                this.error = this.t('sample.failed');
                this.live = this.error;
            }
        },

        add(chosen: File[]) {
            if (chosen.length === 0) {
                return;
            }

            reading = chosen;
            addId = nextId++;
            this.error = '';
            this.notice = null;
            this.phase = 'reading';
            this.progress = 0;
            this.progressText = this.t('reading.opening', { name: chosen[0]?.name ?? '' });
            this.live = this.t('live.reading');
            this.send({ type: 'add', id: addId, files: chosen });
        },

        cancel() {
            this.send({ type: 'cancel', id: nextId++, of: addId });
        },

        remove(source: ViewerSource) {
            files.delete(source.id);
            forgetPhotos((recordId) => !recordId.startsWith(`${source.id}:`));
            this.filters = this.filters.filter((filter) => filter !== `src:${source.id}`);
            this.live = this.t('live.removed', { name: source.name });
            this.send({ type: 'remove', id: nextId++, sourceId: source.id });
        },

        /** Back to the empty viewer: the worker, and every contact it held, go. */
        clear() {
            this.destroy();
            this.phase = 'empty';
            this.sources = [];
            this.totals = { records: 0, readable: 0, unreadable: 0, withIssues: 0 };
            this.rows = [];
            this.count = 0;
            this.search = '';
            this.sort = 'original';
            this.direction = 'asc';
            this.filters = [];
            this.filtersOpen = false;
            this.filesOpen = false;
            this.limit = STEP;
            this.selected = null;
            this.detail = null;
            this.photoUrls = {};
            this.showDetail = false;
            this.notice = null;
            this.error = '';
            this.live = this.t('live.cleared');
        },

        fileMeta(source: ViewerSource): string {
            if (source.failed && source.records === 0) {
                return this.size(source.size);
            }

            const parts = [this.n('summary.records', source.records), this.size(source.size)];

            if (source.versions.length > 0) {
                parts.push(this.t('summary.versions', { versions: source.versions.join(', ') }));
            }

            return parts.join(' · ');
        },

        summaryTitle(): string {
            return this.n('summary.contacts', this.totals.readable);
        },

        summaryMeta(): string {
            const versions = [...new Set(this.sources.flatMap((source) => source.versions))].sort();
            const parts = [this.t('summary.inFiles', { records: this.n('summary.records', this.totals.records), files: this.n('summary.files', this.sources.length) })];

            if (versions.length > 0) {
                parts.push(this.t('summary.versions', { versions: versions.join(', ') }));
            }

            if (this.totals.unreadable > 0) {
                parts.push(this.n('summary.unreadable', this.totals.unreadable));
            }

            if (this.totals.withIssues > 0) {
                parts.push(this.n('summary.withIssues', this.totals.withIssues));
            }

            return parts.join(' · ');
        },

        sourceNotes(source: ViewerSource): string[] {
            return source.diagnostics.map((diagnostic) => this.message(diagnostic));
        },

        // ----- The list -----------------------------------------------------------

        searched() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                this.limit = STEP;
                this.query();
            }, DEBOUNCE);
        },

        sorted() {
            this.limit = STEP;
            this.query();
        },

        flip() {
            if (this.sort !== 'original') {
                this.direction = this.direction === 'asc' ? 'desc' : 'asc';
                this.query();
            }
        },

        directionLabel(): string {
            return this.t(this.direction === 'asc' ? 'list.ascending' : 'list.descending');
        },

        toggleFilter(filter: string) {
            this.filters = this.filters.includes(filter) ? this.filters.filter((item) => item !== filter) : [...this.filters, filter];
            this.limit = STEP;
            this.query();
        },

        filterOn(filter: string): boolean {
            return this.filters.includes(filter);
        },

        filtersLabel(): string {
            return this.filters.length === 0 ? this.t('list.filters') : this.t('list.filtersOn', { count: this.filters.length });
        },

        canClear(): boolean {
            return this.search.trim() !== '' || this.filters.length > 0;
        },

        clearQuery() {
            this.search = '';
            this.filters = [];
            this.limit = STEP;
            this.query();
        },

        more() {
            this.limit += STEP;
            this.query();
        },

        moreLabel(): string {
            return this.t('list.more', { count: Math.min(STEP, this.count - this.rows.length) });
        },

        countLabel(): string {
            return this.count === this.totals.records ? this.n('list.count', this.count) : this.n('list.countOf', this.totals.records, { shown: this.count });
        },

        noResultsBody(): string {
            const search = this.search.trim();

            if (search !== '' && this.filters.length > 0) {
                return this.t('list.noResultsBoth', { query: search });
            }

            return search !== '' ? this.t('list.noResultsSearch', { query: search }) : this.t('list.noResultsFilters');
        },

        rowName(row: ListRow): string {
            if (!row.readable) {
                return this.t('list.unreadable', { number: row.ordinal });
            }

            return row.name === '' ? this.t('list.unnamed') : row.name;
        },

        rowSecondary(row: ListRow): string {
            return row.readable ? row.secondary : this.t('list.couldNotRead');
        },

        query() {
            queryId = nextId++;
            this.send({
                type: 'query',
                id: queryId,
                query: { search: this.search, sort: this.sort, direction: this.direction, filters: [...this.filters], limit: this.limit },
                selected: this.selected,
                locale,
            });
        },

        // ----- The selected record ---------------------------------------------------

        select(id: string, reveal = true) {
            if (id !== this.selected || this.detail === null) {
                this.selected = id;
                this.rawFull = null;
                this.open = [];
                detailId = nextId++;
                this.send({ type: 'detail', id: detailId, recordId: id });
            }

            if (reveal && this.narrow) {
                this.showDetail = true;
                this.focusLater('detail-name');
            }
        },

        back() {
            this.showDetail = false;
            const id = this.selected;
            this.focusLater(null, id);
        },

        /**
         * Focus moves once its target is on screen: a pane that `x-show` has
         * just revealed can take a frame or two to be visible, and focusing it
         * before then leaves focus on the page.
         */
        focusLater(elementId: string | null, recordId: string | null = null, frames = 10) {
            requestAnimationFrame(() => {
                const target = elementId !== null ? document.getElementById(elementId) : document.querySelector<HTMLElement>(`[data-record="${CSS.escape(recordId ?? '')}"]`);

                if (target !== null && target.getClientRects().length > 0) {
                    target.focus();
                } else if (frames > 0) {
                    this.focusLater(elementId, recordId, frames - 1);
                }
            });
        },

        detailName(): string {
            const detail = this.detail;

            if (detail === null) {
                return '';
            }

            if (!detail.readable) {
                return this.t('detail.unreadable');
            }

            return detail.name === '' ? this.t('list.unnamed') : detail.name;
        },

        detailMeta(): string {
            const detail = this.detail;

            return detail === null ? '' : this.t('detail.meta', { file: detail.source, number: detail.ordinal });
        },

        /** An identity colour picked from the name's letters, as `_partials/avatar-initials` picks it. */
        tint(name: string): string {
            let sum = 0;

            for (const letter of name) {
                sum = (sum + (letter.codePointAt(0) ?? 0)) % 997;
            }

            return tints[sum % Math.max(tints.length, 1)] ?? '';
        },

        photo(id: string | null | undefined): string {
            return id === null || id === undefined ? '' : (this.photoUrls[id] ?? '');
        },

        selectTab(tab: Tab) {
            this.tab = tab;
        },

        /** Arrow keys, Home and End move between the tabs, as a tab list should. */
        tabKey(event: KeyboardEvent) {
            const index = TABS.indexOf(this.tab);
            const next =
                event.key === 'ArrowRight' ? (index + 1) % TABS.length
                : event.key === 'ArrowLeft' ? (index + TABS.length - 1) % TABS.length
                : event.key === 'Home' ? 0
                : event.key === 'End' ? TABS.length - 1
                : -1;

            if (next >= 0) {
                event.preventDefault();
                this.tab = TABS[next] ?? 'overview';
                this.focusLater(`viewer-tab-${this.tab}`);
            }
        },

        sectionTitle(section: OverviewSection): string {
            return this.t(`sections.${section.key}`);
        },

        rowLabel(row: OverviewRow): string {
            const name = this.t(`fields.${row.labelKey}`);

            return row.label === '' ? name : `${name} (${row.label})`;
        },

        rowValue(row: OverviewRow): string {
            if (row.date !== undefined) {
                const { year, month, day } = row.date;

                if (month !== undefined && day !== undefined) {
                    const date = new Date(Date.UTC(year ?? 2000, month - 1, day));
                    const options: Intl.DateTimeFormatOptions = year === undefined ? { month: 'long', day: 'numeric', timeZone: 'UTC' } : { dateStyle: 'long', timeZone: 'UTC' };

                    return new Intl.DateTimeFormat(locale, options).format(date);
                }
            }

            if (row.labelKey === 'photo') {
                const photo = this.detail?.photo;

                return this.t(`values.${row.noteKey ?? ''}`, { format: (photo?.format ?? '').toUpperCase(), size: this.size(photo?.bytes ?? 0) });
            }

            return row.value;
        },

        rowNote(row: OverviewRow): string {
            return row.noteKey === undefined || row.labelKey === 'photo' ? '' : this.t(`values.${row.noteKey}`);
        },

        propertyName(property: ViewerProperty): string {
            return property.group === undefined ? property.name : `${property.group}.${property.name}`;
        },

        propertyParams(property: ViewerProperty): string[] {
            return property.params.map(([key, values]) => (values.length === 0 ? key : `${key}=${values.join(',')}`));
        },

        propertyValue(property: ViewerProperty, index: number): string {
            const value = property.value ?? '';

            return value.length > FOLD && !this.open.includes(index) ? `${value.slice(0, FOLD)}…` : value;
        },

        propertyLong(property: ViewerProperty): boolean {
            return (property.value ?? '').length > FOLD;
        },

        toggleProperty(index: number) {
            this.open = this.open.includes(index) ? this.open.filter((item) => item !== index) : [...this.open, index];
        },

        propertyIssue(property: ViewerProperty): Diagnostic | undefined {
            return this.detail?.diagnostics.find((diagnostic) => diagnostic.line === property.line && diagnostic.severity !== 'info');
        },

        rawText(): string {
            return this.rawFull ?? this.detail?.raw ?? '';
        },

        rawTruncated(): boolean {
            const detail = this.detail;

            return detail !== null && this.rawFull === null && detail.raw.length < detail.rawLength;
        },

        expandRaw() {
            if (this.selected !== null) {
                this.send({ type: 'raw', id: nextId++, recordId: this.selected });
            }
        },

        // ----- Diagnostics -------------------------------------------------------------

        message(diagnostic: Diagnostic): string {
            const text = lookup(`diagnostics.${diagnostic.code}`);

            return typeof text === 'string' ? text : this.t('diagnostics.unknown');
        },

        issues(): Diagnostic[] {
            return this.detail?.diagnostics ?? [];
        },

        issuesTone(): 'danger' | 'warning' | 'quiet' {
            const severities = this.issues().map((diagnostic) => diagnostic.severity);

            return severities.includes('error') ? 'danger' : severities.includes('warning') ? 'warning' : 'quiet';
        },

        issuesTitle(): string {
            const all = this.issues();
            const problems = all.filter((diagnostic) => diagnostic.severity !== 'info').length;

            if (this.detail !== null && !this.detail.readable) {
                return this.t('detail.unreadableTitle');
            }

            return problems > 0 ? this.n('detail.issuesTitle', problems) : this.n('detail.notesTitle', all.length);
        },

        where(diagnostic: Diagnostic): string {
            return diagnostic.line === undefined ? '' : this.t('detail.line', { line: diagnostic.line });
        },

        // ----- Copy and download -------------------------------------------------------

        async copy(text: string, body: string) {
            try {
                await navigator.clipboard.writeText(text);
                this.say({ title: this.t('toast.copied'), body, tone: 'success' });
            } catch {
                this.say({ title: this.t('toast.copyFailed'), body: this.t('toast.copyFailedBody'), tone: 'danger' });
            }
        },

        copyValue(text: string) {
            this.copy(text, this.t('toast.valueCopied'));
        },

        /** The Overview as plain text, in the page's language: what a reader would paste in a note. */
        copyDetails() {
            const detail = this.detail;

            if (detail === null) {
                return;
            }

            const lines = [this.detailName()];

            for (const section of detail.sections) {
                lines.push('', this.sectionTitle(section));

                for (const row of section.rows) {
                    lines.push(`${this.rowLabel(row)}: ${this.rowValue(row)}`);
                }
            }

            this.copy(lines.join('\n'), this.t('toast.detailsCopied', { name: this.detailName() }));
        },

        copyRaw() {
            const detail = this.detail;

            if (detail === null) {
                return;
            }

            // A long record is shown cut, but copied whole: the rest is asked
            // for, and copied when it arrives.
            if (this.rawFull === null && detail.raw.length < detail.rawLength) {
                copyWhenRaw = true;
                this.expandRaw();

                return;
            }

            this.copy(this.rawFull ?? detail.raw, this.t('toast.rawCopied'));
        },

        /** The record's own bytes, cut from the reader's file: nothing is rewritten. */
        download() {
            const detail = this.detail;
            const file = detail === null ? undefined : files.get(detail.sourceId);

            if (detail === null || !detail.downloadable || detail.byteRange === null || file === undefined) {
                return;
            }

            const filename = `${detail.filename === '' ? `record-${detail.ordinal}` : detail.filename}.vcf`;
            saveFile(file.slice(detail.byteRange.start, detail.byteRange.end), filename, VCARD_TYPE);
            this.live = this.t('live.downloaded', { file: filename });
        },

        say(toast: Toast) {
            clearTimeout(toastTimer);
            this.toast = toast;
            this.live = `${toast.title}. ${toast.body}`;
            toastTimer = setTimeout(() => {
                this.toast = null;
            }, 4000);
        },

        // ----- The worker --------------------------------------------------------------

        send(request: Request) {
            if (worker === null) {
                worker = new Worker(new URL('./worker.ts', import.meta.url), { type: 'module', name: 'vcard-viewer' });
                const own = worker;

                own.onmessage = (event: MessageEvent<Reply>) => {
                    if (own === worker) {
                        this.receive(event.data);
                    }
                };
                own.onerror = (event) => {
                    event.preventDefault();

                    if (own === worker) {
                        this.fail(this.t('errors.failed'));
                    }
                };
            }

            worker.postMessage(request);
        },

        receive(reply: Reply) {
            switch (reply.type) {
                case 'progress': {
                    if (reply.id !== addId) {
                        return;
                    }

                    const name = reading[reply.file]?.name ?? '';
                    this.progress = Math.min(100, Math.round(((reply.file + reply.share) / Math.max(reply.files, 1)) * 100));
                    this.progressText = this.n('reading.progress', reply.records, { name });
                    break;
                }

                case 'summary': {
                    if (reply.id === addId) {
                        if (reply.refused !== undefined) {
                            this.notice = { title: this.t(reply.refused === 'too-many-files' ? 'notices.tooManyFiles' : 'notices.tooLarge'), body: this.t('notices.nothingAdded') };
                        } else if (reply.cancelled === true) {
                            this.notice = { title: this.t('notices.cancelled'), body: this.t(reply.sources.length > 0 ? 'notices.cancelledBody' : 'notices.cancelledEmpty') };
                            this.live = this.t('live.cancelled');
                        } else {
                            // Each file read becomes one source, in the order chosen.
                            const known = new Set(this.sources.map((source) => source.id));
                            reply.sources.filter((source) => !known.has(source.id)).forEach((source, index) => {
                                const file = reading[index];

                                if (file !== undefined) {
                                    files.set(source.id, file);
                                }
                            });
                            this.live = this.n('live.ready', reply.totals.readable);
                        }

                        reading = [];
                    }

                    this.sources = reply.sources;
                    this.totals = reply.totals;
                    this.phase = reply.sources.length === 0 ? 'empty' : 'ready';

                    if (this.selected !== null && !reply.sources.some((source) => this.selected?.startsWith(`${source.id}:`))) {
                        this.selected = null;
                        this.detail = null;
                        this.showDetail = false;
                    }

                    if (reply.sources.length > 0) {
                        this.query();
                    }
                    break;
                }

                case 'list': {
                    if (reply.id !== queryId) {
                        return;
                    }

                    this.rows = reply.rows;
                    this.count = reply.count;
                    this.filterCounts = reply.filterCounts;

                    if (reply.selected !== this.selected || (this.detail === null && reply.selected !== null)) {
                        if (reply.selected === null) {
                            this.selected = null;
                            this.detail = null;
                        } else {
                            this.select(reply.selected, false);
                        }
                    }

                    this.askPhotos(reply.rows);
                    break;
                }

                case 'detail':
                    if (reply.id === detailId) {
                        this.detail = reply.detail;
                        // A record that could not be read has nothing but its text.
                        if (reply.detail?.readable === false) {
                            this.tab = 'raw';
                        }

                        if (reply.detail !== null) {
                            this.askPhotos([{ id: reply.detail.id, hasPhoto: reply.detail.photo?.kind === 'embedded' }]);
                        }
                    }
                    break;

                case 'raw':
                    if (reply.recordId === this.selected) {
                        this.rawFull = reply.text;

                        if (copyWhenRaw) {
                            copyWhenRaw = false;
                            this.copy(reply.text, this.t('toast.rawCopied'));
                        }
                    }
                    break;

                case 'photo': {
                    if (!files.has(Number(reply.recordId.split(':')[0]))) {
                        return;
                    }

                    const url = URL.createObjectURL(new Blob([reply.bytes], { type: PHOTO_TYPES[reply.format] }));
                    photos.set(reply.recordId, url);
                    this.photoUrls = { ...this.photoUrls, [reply.recordId]: url };
                    break;
                }

                case 'error':
                    if (reply.id === addId || reply.id === queryId || reply.id === detailId) {
                        this.fail(this.t(reply.code === 'out-of-memory' ? 'errors.memory' : 'errors.failed'));
                    }
                    break;
            }
        },

        askPhotos(rows: { id: string; hasPhoto: boolean }[]) {
            const wanted = rows.filter((row) => row.hasPhoto && !asked.has(row.id)).map((row) => row.id);

            if (wanted.length > 0) {
                wanted.forEach((id) => asked.add(id));
                this.send({ type: 'photos', id: nextId++, recordIds: wanted });
            }

            // Photos of removed files are already gone; keep the map in step.
            this.photoUrls = Object.fromEntries(photos);
        },

        fail(message: string) {
            this.error = message;
            this.live = message;

            if (this.phase === 'reading') {
                this.phase = this.sources.length === 0 ? 'empty' : 'ready';
            }
        },
    };
}
