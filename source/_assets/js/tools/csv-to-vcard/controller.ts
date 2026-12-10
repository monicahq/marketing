import type { CsvBatchSummary, CsvPreview, PreviewContact, SchemaProblem } from '../contact-engine/csv-batch';
import { acceptsFixedType, FIXED_TYPES, TARGETS } from '../contact-engine/mapping/registry';
import {
    DEFAULT_VCARD_OPTIONS,
    type ColumnMapping,
    type CsvDelimiter,
    type CsvEncoding,
    type CsvFileSummary,
    type DateFormat,
    type Diagnostic,
    type FixedType,
    type Mapping,
    type MappingTarget,
    type TargetKey,
    type VCardOptions,
    type VCardVersion,
} from '../contact-engine/types';
import { saveFile } from '../shared/download';
import type { Reply, Request, View } from './protocol';

/**
 * The CSV to vCard converter's page side, as `Alpine.data('csvConverter')`.
 * Like the first converter's, it holds what the reader chose and what the
 * worker last said, and nothing else: the rows live in the worker, which is
 * terminated on cancel, on start over and when the page goes away.
 *
 * Every request but an export is answered with the whole state (the
 * summary and the preview page together). Only the reply to the latest
 * request is shown, so a reply overtaken by another choice is dropped.
 *
 * The copy comes from lang/ through the template, as `copy`; an entry with
 * `one` and `other` is a plural, chosen with Intl.PluralRules.
 */

type Plural = Partial<Record<Intl.LDMLPluralRule, string>> & { other: string };
type Copy = { [key: string]: string | Plural | Copy };
type Phase = 'empty' | 'parsing' | 'ready' | 'done';
type Tone = 'danger' | 'warning' | 'neutral';
type Status = 'collision' | 'typeless' | 'unassigned' | 'ignored' | 'mapped';
type StateRequest = Exclude<Request, { type: 'add' | 'export' }>;
type Unsent<T> = T extends unknown ? Omit<T, 'id' | 'view'> : never;

const SAMPLE = '/assets/tools/csv-sample.csv';
const VCARD_TYPE = 'text/vcard;charset=utf-8';

/** What the mapping select offers, in its order: the registry's, grouped by section. */
const TARGET_LIST = Object.keys(TARGETS) as TargetKey[];

export function csvConverter(copy: Copy) {
    const locale = document.documentElement.lang || 'en';
    const plurals = new Intl.PluralRules(locale);
    const numbers = new Intl.NumberFormat(locale);

    let worker: Worker | null = null;
    let nextId = 1;
    let addId = 0;
    let stateId = 0;
    let exportId = 0;
    let reading: File[] = [];
    let lastFile: { bytes: ArrayBuffer; filename: string } | null = null;
    let lossKey = '';
    let input: HTMLInputElement | null = null;

    const lookup = (path: string): string | Plural | Copy | undefined =>
        path.split('.').reduce<string | Plural | Copy | undefined>((node, key) => (typeof node === 'object' ? (node as Copy)[key] : undefined), copy);

    const fill = (text: string, values: Record<string, string | number>): string =>
        text.replace(/:([a-zA-Z]+)/g, (match, key: string) => {
            const value = values[key];

            return value === undefined ? match : typeof value === 'number' ? numbers.format(value) : value;
        });

    return {
        phase: 'empty' as Phase,
        dragging: false,
        summary: null as CsvBatchSummary | null,
        preview: null as CsvPreview | null,
        progress: 0,
        progressText: '',
        version: DEFAULT_VCARD_OPTIONS.version as VCardVersion,
        dateFormat: DEFAULT_VCARD_OPTIONS.dateFormat as DateFormat,
        nameFallback: DEFAULT_VCARD_OPTIONS.nameFallback,
        acknowledged: false,
        issuesOpen: false,
        expanded: -1,
        query: '',
        page: 0,
        error: '',
        downloaded: null as { filename: string; contacts: number } | null,
        live: '',
        targets: TARGET_LIST,

        init(this: { $el: HTMLElement; $refs: Record<string, HTMLElement> }) {
            input = (this.$refs['input'] as HTMLInputElement | undefined) ?? null;

            // Says the converter is listening, for the browser tests.
            this.$el.dataset['ready'] = '';
        },

        destroy() {
            worker?.terminate();
            worker = null;
        },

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

        // ----- Files -----------------------------------------------------

        browse() {
            input?.click();
        },

        picked(event: Event) {
            const field = event.target as HTMLInputElement;
            const files = [...(field.files ?? [])];

            field.value = '';
            this.add(files);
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

        async sample() {
            try {
                const response = await fetch(SAMPLE, { credentials: 'omit' });

                if (!response.ok) {
                    throw new Error(String(response.status));
                }

                this.add([new File([await response.blob()], this.t('sample.name'), { type: 'text/csv' })]);
            } catch {
                this.error = this.t('sample.failed');
                this.live = this.error;
            }
        },

        add(files: File[]) {
            if (files.length === 0) {
                return;
            }

            reading = files;
            addId = nextId++;
            stateId = addId;
            this.error = '';
            this.phase = 'parsing';
            this.progress = 0;
            this.progressText = this.t('reading.opening', { name: files[0]?.name ?? '' });
            this.live = this.t('live.reading');
            this.send({ type: 'add', id: addId, view: this.view(), files });
        },

        remove(file: CsvFileSummary) {
            this.live = this.t('live.removed', { name: file.name });
            this.request({ type: 'remove', fileIndex: file.index });
        },

        reset() {
            this.destroy();
            this.phase = 'empty';
            this.summary = null;
            this.preview = null;
            this.query = '';
            this.page = 0;
            this.error = '';
            this.issuesOpen = false;
            this.expanded = -1;
            this.acknowledged = false;
            this.downloaded = null;
            lastFile = null;
            lossKey = '';
        },

        cancel() {
            this.reset();
            this.live = this.t('live.cancelled');
        },

        startOver() {
            this.reset();
            this.live = this.t('live.cleared');
        },

        fileMeta(file: CsvFileSummary): string {
            if (file.failed) {
                return this.size(file.size);
            }

            return [
                this.size(file.size),
                this.n('files.rows', file.rows),
                this.t('settings.delimiters.' + delimiterName(file.options.delimiter)),
                this.t('settings.encodings.' + file.options.encoding),
            ].join(' · ');
        },

        filesSummary(): string {
            const summary = this.summary;

            return summary === null
                ? ''
                : this.t('files.summary', { files: this.n('files.fileCount', summary.files.length), rows: this.n('files.rows', summary.rows) });
        },

        // ----- CSV settings -----------------------------------------------

        uncertain(file: CsvFileSummary): boolean {
            return (this.summary?.diagnostics ?? []).some((d) => d.code === 'delimiter-uncertain' && d.fileIndex === file.index);
        },

        configure(file: CsvFileSummary, change: { delimiter?: string; encoding?: string; hasHeader?: boolean }) {
            const options = {
                ...file.options,
                ...(change.delimiter === undefined ? {} : { delimiter: fromDelimiterName(change.delimiter) }),
                ...(change.encoding === undefined ? {} : { encoding: change.encoding as CsvEncoding }),
                ...(change.hasHeader === undefined ? {} : { hasHeader: change.hasHeader }),
            };

            this.request({ type: 'configure', fileIndex: file.index, csv: options });
        },

        delimiterName(file: CsvFileSummary): string {
            return delimiterName(file.options.delimiter);
        },

        // ----- Mapping ------------------------------------------------------

        /** The files that share a mapping, the first one standing for them all. */
        schemaFiles(mapping: Mapping): CsvFileSummary[] {
            return (this.summary?.files ?? []).filter((file) => !file.failed && file.schemaKey === mapping.schemaKey);
        },

        schemaTitle(mapping: Mapping): string {
            const files = this.schemaFiles(mapping);

            return files.length === 1 ? (files[0]?.name ?? '') : this.t('mapping.shared', { name: files[0]?.name ?? '', others: this.n('mapping.others', files.length - 1) });
        },

        heading(mapping: Mapping, column: number): string {
            const heading = this.schemaFiles(mapping)[0]?.columns[column]?.heading ?? '';

            return heading === '' ? this.t('mapping.column', { number: column + 1 }) : heading;
        },

        example(mapping: Mapping, column: number): string {
            return this.schemaFiles(mapping)[0]?.examples[column] ?? '';
        },

        targetValue(entry: ColumnMapping): string {
            return entry.target === null ? '' : entry.target === 'ignore' ? 'ignore' : entry.target.key;
        },

        isGroup(entry: ColumnMapping): boolean {
            return typeof entry.target === 'object' && entry.target !== null && TARGETS[entry.target.key].group !== undefined;
        },

        acceptsType(entry: ColumnMapping): boolean {
            return typeof entry.target === 'object' && entry.target !== null && acceptsFixedType(entry.target);
        },

        groupOf(entry: ColumnMapping): number {
            return typeof entry.target === 'object' && entry.target !== null ? (entry.target.group ?? 1) : 1;
        },

        fixedTypeOf(entry: ColumnMapping): string {
            return typeof entry.target === 'object' && entry.target !== null ? (entry.target.fixedType ?? '') : '';
        },

        /** The numbers offered for a group: those in use, and one more. */
        groupOptions(mapping: Mapping, entry: ColumnMapping): number[] {
            const kind = typeof entry.target === 'object' && entry.target !== null ? TARGETS[entry.target.key].group : undefined;
            const used = mapping.columns
                .map((c) => (typeof c.target === 'object' && c.target !== null && TARGETS[c.target.key].group === kind ? (c.target.group ?? 1) : 0))
                .filter((group) => group > 0);
            const top = Math.max(3, ...used) + 1;

            return Array.from({ length: Math.min(top, 99) }, (_, i) => i + 1);
        },

        fixedTypes(entry: ColumnMapping): readonly FixedType[] {
            const kind = typeof entry.target === 'object' && entry.target !== null ? TARGETS[entry.target.key].group : undefined;

            return kind === undefined ? [] : FIXED_TYPES[kind];
        },

        setTarget(mapping: Mapping, entry: ColumnMapping, value: string) {
            let target: ColumnMapping['target'];

            if (value === '') {
                target = null;
            } else if (value === 'ignore') {
                target = 'ignore';
            } else {
                const key = value as TargetKey;
                const kind = TARGETS[key].group;

                target = { key };

                // The lowest group of its kind that does not hold this target yet.
                if (kind !== undefined) {
                    let group = 1;

                    while (mapping.columns.some((c) => c !== entry && typeof c.target === 'object' && c.target !== null && c.target.key === key && (c.target.group ?? 1) === group)) {
                        group++;
                    }

                    target.group = group;
                }
            }

            this.update(mapping, entry, target);
        },

        setGroup(mapping: Mapping, entry: ColumnMapping, value: string) {
            if (typeof entry.target === 'object' && entry.target !== null) {
                this.update(mapping, entry, { ...entry.target, group: Number(value) });
            }
        },

        setFixedType(mapping: Mapping, entry: ColumnMapping, value: string) {
            if (typeof entry.target === 'object' && entry.target !== null) {
                const target: MappingTarget = { key: entry.target.key, ...(entry.target.group === undefined ? {} : { group: entry.target.group }) };

                if (value !== '') {
                    target.fixedType = value as FixedType;
                }

                this.update(mapping, entry, target);
            }
        },

        update(mapping: Mapping, entry: ColumnMapping, target: ColumnMapping['target']) {
            const columns = mapping.columns.map((c) => (c.column === entry.column ? { column: c.column, target, origin: 'manual' as const } : c));

            this.live = this.t('live.mapped', { column: this.heading(mapping, entry.column) });
            this.request({ type: 'map', mapping: { schemaKey: mapping.schemaKey, columns } });
        },

        suggestAgain(mapping: Mapping) {
            this.request({ type: 'suggest', schemaKey: mapping.schemaKey, keepManual: false });
        },

        problemFor(mapping: Mapping, column: number): SchemaProblem | undefined {
            return this.summary?.problems.find((p) => p.schemaKey === mapping.schemaKey && p.column === column);
        },

        status(mapping: Mapping, entry: ColumnMapping): Status {
            const problem = this.problemFor(mapping, entry.column);

            if (problem !== undefined) {
                return problem.code === 'mapping-collision' ? 'collision' : 'typeless';
            }

            return entry.target === null ? 'unassigned' : entry.target === 'ignore' ? 'ignored' : 'mapped';
        },

        statusText(mapping: Mapping, entry: ColumnMapping): string {
            const status = this.status(mapping, entry);
            const problem = this.problemFor(mapping, entry.column);

            if (status === 'collision') {
                const others = (problem?.with ?? []).map((column) => this.heading(mapping, column));

                return this.t('mapping.status.collision', { column: others.join(', ') });
            }

            if (status === 'unassigned') {
                const unmapped = this.summary?.unmapped.find((u) => u.schemaKey === mapping.schemaKey && u.column === entry.column);

                return unmapped === undefined || unmapped.rows === 0 ? this.t('mapping.status.emptyColumn') : this.n('mapping.status.unassigned', unmapped.rows);
            }

            return this.t('mapping.status.' + status);
        },

        // ----- Options and preview -------------------------------------------

        options(): VCardOptions {
            return { version: this.version, dateFormat: this.dateFormat, nameFallback: this.nameFallback };
        },

        view(): View {
            return { options: this.options(), page: this.page, query: this.query };
        },

        /** Any change: the file to download changes with it. */
        changed() {
            this.refresh();
        },

        search() {
            this.page = 0;
            this.refresh();
        },

        goTo(page: number) {
            this.page = page;
            this.refresh();
        },

        refresh() {
            if (this.summary !== null) {
                this.request({ type: 'view' });
            }
        },

        toggle(row: PreviewContact) {
            this.expanded = this.expanded === row.position ? -1 : row.position;
        },

        previewLabel(): string {
            const preview = this.preview;

            if (preview === null) {
                return '';
            }

            return this.query.trim() === ''
                ? this.n('preview.showing', preview.total, { shown: preview.rows.length })
                : this.n('preview.matching', preview.matches);
        },

        pageLabel(): string {
            const preview = this.preview;

            return preview === null ? '' : this.t('preview.page', { page: preview.page + 1, pages: preview.pages });
        },

        detailLabel(key: TargetKey): string {
            return this.t('targets.' + key);
        },

        // ----- Issues --------------------------------------------------------

        issueTone(): Tone | null {
            const summary = this.summary;

            if (summary === null || summary.files.length === 0) {
                return null;
            }

            if (summary.eligible === 0 || summary.problems.length > 0) {
                return 'danger';
            }

            return summary.skipped > 0 || summary.files.some((f) => f.failed) ? 'warning' : summary.warnings > 0 ? 'neutral' : null;
        },

        issueTitle(): string {
            const summary = this.summary;
            const tone = this.issueTone();

            if (summary === null || tone === null) {
                return '';
            }

            if (summary.problems.length > 0) {
                return this.n('issues.blocked', summary.problems.length);
            }

            if (tone === 'danger') {
                return this.t('issues.none');
            }

            return tone === 'warning' ? this.n('issues.skipped', summary.skipped) : this.n('issues.notes', summary.warnings);
        },

        issueBody(): string {
            const summary = this.summary;
            const tone = this.issueTone();

            if (summary?.problems.length) {
                return this.t('issues.blockedBody');
            }

            if (tone === 'danger') {
                return this.t((summary?.unmapped.length ?? 0) > 0 ? 'issues.noneMapBody' : 'issues.noneBody');
            }

            return this.t(tone === 'warning' ? 'issues.skippedBody' : 'issues.notesBody');
        },

        fileName(diagnostic: Diagnostic): string {
            return this.summary?.files.find((file) => file.index === diagnostic.fileIndex)?.name ?? '';
        },

        columnName(diagnostic: Diagnostic): string {
            if (diagnostic.column === undefined) {
                return '—';
            }

            const file = this.summary?.files.find((f) => f.index === diagnostic.fileIndex);
            const heading = file?.columns[diagnostic.column]?.heading ?? '';

            return heading === '' ? this.t('mapping.column', { number: diagnostic.column + 1 }) : heading;
        },

        moreIssues(): string {
            const summary = this.summary;

            return summary === null || summary.diagnosticsTotal <= summary.diagnostics.length
                ? ''
                : this.t('issues.more', { shown: summary.diagnostics.length, total: summary.diagnosticsTotal });
        },

        /** What the go-ahead box lists: every loss, counted, in words. */
        losses(): string[] {
            const summary = this.summary;

            if (summary === null) {
                return [];
            }

            const lines: string[] = [];
            const unmapped = summary.unmapped.filter((u) => u.rows > 0);

            if (unmapped.length > 0) {
                lines.push(this.n('acknowledge.unmapped', unmapped.length));
            }

            for (const code of ['row-no-identity', 'row-too-wide', 'too-many-rows', 'date-ambiguous', 'date-unreadable', 'date-partial-unsupported', 'property-unsupported', 'label-dropped'] as const) {
                const count = summary.counts[code] ?? 0;

                if (count > 0) {
                    lines.push(this.n('acknowledge.counts.' + code, count, { version: this.version }));
                }
            }

            return lines;
        },

        // ----- Download --------------------------------------------------------

        canDownload(): boolean {
            const summary = this.summary;

            return (
                this.phase !== 'parsing' &&
                this.error === '' &&
                summary !== null &&
                summary.eligible > 0 &&
                summary.problems.length === 0 &&
                (!summary.needsAcknowledgement || this.acknowledged)
            );
        },

        downloadLabel(): string {
            const summary = this.summary;

            if (summary === null || summary.eligible === 0) {
                return this.t('download.nothing');
            }

            if (summary.problems.length > 0) {
                return this.t('download.blocked');
            }

            return this.n('download.button', summary.eligible);
        },

        outputMeta(): string {
            const summary = this.summary;

            return [this.t('download.version', { version: this.version }), this.n('download.cards', summary?.eligible ?? 0)].join(' · ');
        },

        download() {
            if (lastFile !== null) {
                saveFile(lastFile.bytes, lastFile.filename, VCARD_TYPE);
                this.live = this.t('live.downloaded');

                return;
            }

            if (!this.canDownload()) {
                return;
            }

            exportId = nextId++;
            this.send({ type: 'export', id: exportId, options: this.options(), acknowledged: this.acknowledged });
        },

        doneMeta(): string {
            const done = this.downloaded;

            return done === null ? '' : this.t('done.meta', { filename: done.filename, contacts: this.n('files.contacts', done.contacts), version: this.version });
        },

        // ----- The worker ----------------------------------------------------

        /** A request answered with the whole state; only the latest one is shown. */
        request(request: Unsent<StateRequest>) {
            stateId = nextId++;
            this.send({ ...request, id: stateId, view: this.view() } as StateRequest);
        },

        send(request: Request) {
            if (worker === null) {
                worker = new Worker(new URL('./worker.ts', import.meta.url), { type: 'module', name: 'csv-to-vcard' });
                const own = worker;

                own.onmessage = (event: MessageEvent<Reply>) => {
                    if (own === worker) {
                        this.receive(event.data);
                    }
                };
                own.onerror = (event) => {
                    event.preventDefault();

                    if (own === worker) {
                        this.fail(this.t('download.failed'));
                    }
                };
            }

            // A request built from what Alpine holds carries its proxies, which
            // cannot be posted. Everything but the files is plain data, so a
            // JSON copy is exact; the files are posted as they are.
            const plain = request.type === 'add' ? { ...JSON.parse(JSON.stringify({ ...request, files: [] })), files: request.files } : JSON.parse(JSON.stringify(request));

            worker.postMessage(plain);
        },

        receive(reply: Reply) {
            switch (reply.type) {
                case 'progress': {
                    if (reply.id !== addId) {
                        return;
                    }

                    const name = reading[reply.file]?.name ?? '';
                    this.progress = Math.min(100, Math.round(((reply.file + reply.share) / Math.max(reply.files, 1)) * 100));
                    this.progressText = this.n('reading.progress', reply.rows, { name });
                    break;
                }

                case 'state': {
                    if (reply.id !== stateId) {
                        return;
                    }

                    if (reply.summary.files.length === 0) {
                        this.reset();
                        this.live = this.t('live.cleared');

                        return;
                    }

                    this.summary = reply.summary;
                    this.preview = reply.preview;
                    this.page = reply.preview.page;
                    this.error = '';

                    if (reply.id === addId) {
                        this.live = this.n('live.ready', reply.summary.eligible);
                    }

                    this.phase = 'ready';
                    this.downloaded = null;
                    lastFile = null;

                    // A go-ahead is for the losses it was given for: new ones ask again.
                    const key = JSON.stringify([reply.summary.unmapped, reply.summary.counts]);

                    if (key !== lossKey) {
                        lossKey = key;
                        this.acknowledged = false;
                    }

                    break;
                }

                case 'export':
                    if (reply.id === exportId) {
                        lastFile = { bytes: reply.bytes, filename: reply.filename };
                        saveFile(reply.bytes, reply.filename, VCARD_TYPE);
                        this.downloaded = { filename: reply.filename, contacts: reply.contacts };
                        this.phase = 'done';
                        this.live = this.t('live.downloaded');
                    }
                    break;

                case 'error':
                    if (reply.id === stateId || reply.id === exportId || reply.id === addId) {
                        this.fail(this.t('errors.' + reply.code));
                    }
                    break;
            }
        },

        fail(message: string) {
            this.error = message;
            this.live = message;

            if (this.phase === 'parsing' || this.phase === 'done') {
                this.phase = this.summary === null ? 'empty' : 'ready';
            }
        },
    };
}

function delimiterName(delimiter: CsvDelimiter): string {
    return delimiter === ',' ? 'comma' : delimiter === ';' ? 'semicolon' : 'tab';
}

function fromDelimiterName(name: string): CsvDelimiter {
    return name === 'semicolon' ? ';' : name === 'tab' ? '\t' : ',';
}
