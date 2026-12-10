import type { BatchSummary, Preview } from '../contact-engine/batch';
import { DEFAULT_FIELDS, FIELD_KEYS, type Diagnostic, type ExportOptions, type FieldKey, type FileSummary, type Profile } from '../contact-engine/types';
import { saveFile } from '../shared/download';
import type { Reply, Request } from './protocol';

/**
 * The converter's page side, as `Alpine.data('vcardConverter')`. It holds
 * what the reader chose and what the worker last said, and nothing else: the
 * contacts themselves live in the worker, which is terminated on cancel, on
 * start over and when the page goes away, and that is how they are cleared.
 *
 * Every request carries an id. A reply to a request that has since been
 * replaced (a preview for a setting changed again, anything from a worker
 * that was cancelled) is dropped, so the page never shows stale results.
 *
 * The copy comes from lang/ through the template, as `copy`. An entry with
 * `one` and `other` is a plural, chosen with Intl.PluralRules for the page's
 * language; `:name` placeholders are filled in here.
 */

type Plural = Partial<Record<Intl.LDMLPluralRule, string>> & { other: string };
type Copy = { [key: string]: string | Plural | Copy };
type Phase = 'empty' | 'parsing' | 'ready' | 'done';
type Tone = 'danger' | 'warning' | 'neutral';

const SAMPLE = '/assets/tools/vcard-sample.vcf';
const CSV_TYPE = 'text/csv;charset=utf-8';

export function vcardConverter(copy: Copy) {
    const locale = document.documentElement.lang || 'en';
    const plurals = new Intl.PluralRules(locale);
    const numbers = new Intl.NumberFormat(locale);

    // Kept out of Alpine's reactive state on purpose: a worker and a buffer
    // have nothing to render, and a proxy around them only gets in the way.
    let worker: Worker | null = null;
    let nextId = 1;
    let addId = 0;
    let previewId = 0;
    let exportId = 0;
    let reading: File[] = [];
    let lastFile: { bytes: ArrayBuffer; filename: string } | null = null;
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
        summary: null as BatchSummary | null,
        preview: null as Preview | null,
        progress: 0,
        progressText: '',
        profile: 'standard' as Profile,
        delimiter: ',' as ',' | ';',
        bom: true,
        fields: [...DEFAULT_FIELDS] as FieldKey[],
        columnsOpen: false,
        issuesOpen: false,
        query: '',
        page: 0,
        error: '',
        downloaded: null as { filename: string; rows: number; columns: number } | null,
        live: '',
        fieldTotal: FIELD_KEYS.length,

        init(this: { $el: HTMLElement; $refs: Record<string, HTMLElement> }) {
            input = (this.$refs['input'] as HTMLInputElement | undefined) ?? null;

            // Says the converter is listening: its code arrives after the
            // page, so the browser tests wait for this before using it.
            this.$el.dataset['ready'] = '';
        },

        destroy() {
            worker?.terminate();
            worker = null;
        },

        /** The copy at `path`, its placeholders filled in. */
        t(path: string, values: Record<string, string | number> = {}): string {
            const text = lookup(path);

            return typeof text === 'string' ? fill(text, values) : path;
        },

        /** The plural at `path` for `count`, which also fills `:count`. */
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

            // Cleared so that choosing the same file again still fires.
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

                this.add([new File([await response.blob()], this.t('sample.name'), { type: 'text/vcard' })]);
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
            this.error = '';
            this.phase = 'parsing';
            this.progress = 0;
            this.progressText = this.t('reading.opening', { name: files[0]?.name ?? '' });
            this.live = this.t('live.reading');
            this.send({ type: 'add', id: addId, files });
        },

        remove(file: FileSummary) {
            this.live = this.t('live.removed', { name: file.name });
            this.send({ type: 'remove', id: nextId++, fileIndex: file.index });
        },

        /** Back to the empty converter: the worker and every contact it held go. */
        reset() {
            this.destroy();
            this.phase = 'empty';
            this.summary = null;
            this.preview = null;
            this.query = '';
            this.page = 0;
            this.error = '';
            this.issuesOpen = false;
            this.downloaded = null;
            lastFile = null;
        },

        cancel() {
            this.reset();
            this.live = this.t('live.cancelled');
        },

        startOver() {
            this.reset();
            this.live = this.t('live.cleared');
        },

        // ----- Settings and preview ---------------------------------------

        options(): ExportOptions {
            return { profile: this.profile, fields: [...this.fields], delimiter: this.delimiter, bom: this.bom };
        },

        isStandard(): boolean {
            return this.profile === 'standard';
        },

        /** Any change of setting: the file to download changes with it. */
        changed() {
            if (this.phase === 'done') {
                this.phase = 'ready';
            }

            this.downloaded = null;
            lastFile = null;
            this.refresh();
        },

        setDelimiter(delimiter: ',' | ';') {
            this.delimiter = delimiter;
            this.changed();
        },

        selectFields(fields: readonly FieldKey[]) {
            this.fields = [...fields];
            this.changed();
        },

        useStandard() {
            this.profile = 'standard';
            this.changed();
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
            if (this.summary === null || this.summary.contacts === 0) {
                this.preview = null;

                return;
            }

            previewId = nextId++;
            this.send({ type: 'preview', id: previewId, options: this.options(), page: this.page, query: this.query });
        },

        // ----- Download --------------------------------------------------

        canDownload(): boolean {
            return (
                this.phase !== 'parsing' &&
                this.error === '' &&
                (this.summary?.contacts ?? 0) > 0 &&
                (!this.isStandard() || this.fields.length > 0) &&
                (this.preview?.columnCount ?? 0) > 0
            );
        },

        downloadLabel(): string {
            const contacts = this.summary?.contacts ?? 0;

            if (contacts === 0) {
                return this.t('download.nothing');
            }

            if (this.isStandard() && this.fields.length === 0) {
                return this.t('download.noFields');
            }

            return this.n('download.button', contacts);
        },

        filename(): string {
            return this.profile === 'standard' ? 'contacts.csv' : `contacts-${this.profile}.csv`;
        },

        outputMeta(): string {
            const columns = this.n('download.columns', this.preview?.columnCount ?? 0);

            if (!this.isStandard()) {
                return `${columns} · ${this.t('download.preset', { format: this.t(`format.${this.profile}.label`) })}`;
            }

            const delimiter = this.t(this.delimiter === ',' ? 'download.comma' : 'download.semicolon');

            return `${columns} · ${delimiter} · ${this.t(this.bom ? 'download.utf8Bom' : 'download.utf8')}`;
        },

        download() {
            if (lastFile !== null) {
                saveFile(lastFile.bytes, lastFile.filename, CSV_TYPE);
                this.live = this.t('live.downloaded');

                return;
            }

            if (!this.canDownload()) {
                return;
            }

            exportId = nextId++;
            this.send({ type: 'export', id: exportId, options: this.options() });
        },

        doneMeta(): string {
            const done = this.downloaded;

            return done === null
                ? ''
                : this.t('done.meta', {
                      filename: done.filename,
                      contacts: this.n('files.contacts', done.rows),
                      columns: this.n('download.columns', done.columns),
                  });
        },

        // ----- What the summary says ---------------------------------------

        hasFiles(): boolean {
            return (this.summary?.files.length ?? 0) > 0;
        },

        filesSummary(): string {
            const summary = this.summary;

            return summary === null
                ? ''
                : this.t('files.summary', {
                      files: this.n('files.fileCount', summary.files.length),
                      contacts: this.n('files.contacts', summary.contacts),
                  });
        },

        fileMeta(file: FileSummary): string {
            const parts = [this.size(file.size)];

            if (file.versions.length > 0) {
                parts.push(this.t('files.versions', { versions: file.versions.join(', ') }));
            }

            return parts.join(' · ');
        },

        /** Skipped contacts, unreadable files included. */
        skipped(): number {
            const summary = this.summary;

            return summary === null ? 0 : summary.skipped + summary.files.filter((file) => file.failed).length;
        },

        issueTone(): Tone | null {
            const summary = this.summary;

            if (summary === null || summary.files.length === 0) {
                return null;
            }

            if (summary.contacts === 0) {
                return 'danger';
            }

            return this.skipped() > 0 ? 'warning' : summary.warnings > 0 ? 'neutral' : null;
        },

        issueTitle(): string {
            const tone = this.issueTone();

            return tone === 'danger'
                ? this.t('issues.none')
                : tone === 'warning'
                  ? this.n('issues.skipped', this.skipped())
                  : this.n('issues.notes', this.summary?.warnings ?? 0);
        },

        issueBody(): string {
            const tone = this.issueTone();

            return this.t(tone === 'danger' ? 'issues.noneBody' : tone === 'warning' ? 'issues.skippedBody' : 'issues.notesBody');
        },

        fileName(diagnostic: Diagnostic): string {
            return this.summary?.files.find((file) => file.index === diagnostic.fileIndex)?.name ?? '';
        },

        moreIssues(): string {
            const summary = this.summary;

            return summary === null || summary.diagnosticsTotal <= summary.diagnostics.length
                ? ''
                : this.t('issues.more', { shown: summary.diagnostics.length, total: summary.diagnosticsTotal });
        },

        // ----- What the preview says ---------------------------------------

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

        // ----- The worker ----------------------------------------------------

        send(request: Request) {
            if (worker === null) {
                worker = new Worker(new URL('./worker.ts', import.meta.url), { type: 'module', name: 'vcard-to-csv' });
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
                    this.progressText = this.n('reading.progress', reply.contacts, { name });
                    break;
                }

                case 'summary': {
                    this.summary = reply.summary;

                    if (reply.summary.files.length === 0) {
                        this.reset();
                        this.live = this.t('live.cleared');

                        return;
                    }

                    if (reply.id === addId) {
                        this.phase = 'ready';
                        this.live = this.n('live.ready', reply.summary.contacts);
                    } else if (this.phase === 'done') {
                        this.phase = 'ready';
                    }

                    this.downloaded = null;
                    lastFile = null;
                    this.refresh();
                    break;
                }

                case 'preview':
                    if (reply.id === previewId) {
                        this.preview = reply.preview;
                        this.page = reply.preview.page;
                        this.error = '';
                    }
                    break;

                case 'export':
                    if (reply.id === exportId) {
                        lastFile = { bytes: reply.bytes, filename: reply.filename };
                        saveFile(reply.bytes, reply.filename, CSV_TYPE);
                        this.downloaded = { filename: reply.filename, rows: reply.rows, columns: reply.columns };
                        this.phase = 'done';
                        this.live = this.t('live.downloaded');
                    }
                    break;

                case 'error':
                    if (reply.id === previewId || reply.id === exportId || reply.id === addId) {
                        this.fail(
                            reply.code === 'too-many-columns'
                                ? this.t('download.tooManyColumns', { count: reply.columns ?? 0 })
                                : this.t(reply.code === 'out-of-memory' ? 'download.memory' : 'download.failed'),
                        );
                    }
                    break;
            }
        },

        fail(message: string) {
            this.error = message;
            this.live = message;
            this.preview = null;

            if (this.phase === 'parsing' || this.phase === 'done') {
                this.phase = this.summary === null ? 'empty' : 'ready';
            }
        },
    };
}
