import type { MergeLoss, MergeMode, MergeOutput, MergePlan, MergeSource, RecordIssue } from '../contact-engine/merger/types';
import type { TargetVersion } from '../contact-engine/vcard/transcode';
import { saveFile } from '../shared/download';
import type { PreviewRow, Reply, Request } from './protocol';

/**
 * The merger's page side, as `Alpine.data('vcardMerger')`. It holds what the
 * reader chose and what the worker last said. The contacts live in the
 * worker; the page keeps only the `File` objects the reader handed it, which
 * a preserved merge is cut from (specs/011-vcard-merger/research.md R4).
 *
 * Every change to the files, their order or the output raises `revision`,
 * and a plan, a build or an acknowledgment given for an older revision
 * counts for nothing (R9). The file name is outside the revision: renaming
 * never invalidates a file already built.
 *
 * Nothing here calls the network except the three example files, and those
 * only on the reader's request. Every value read from a file reaches the
 * page through `x-text`, never as HTML.
 */

type Plural = Partial<Record<Intl.LDMLPluralRule, string>> & { other: string };
type Copy = { [key: string]: string | Plural | Copy };
type Phase = 'empty' | 'reading' | 'ready' | 'building' | 'done' | 'failed';
type Notice = { title: string; body: string };
type Done = { count: number; size: number; mode: string; caveats: string[] };
type FileMeta = { name: string; size: number; lastModified: number };

const SAMPLES = [
    ['/assets/tools/merger-iphone-2019.vcf', 'sample.iphone'],
    ['/assets/tools/merger-google-contacts.vcf', 'sample.google'],
    ['/assets/tools/merger-work-outlook.vcf', 'sample.outlook'],
] as const;
const FIRST_ROWS = 20;
const MORE_ROWS = 50;
const LOSSES_SHOWN = 50;
const DEBOUNCE = 150;
const RESERVED = /^(con|prn|aux|nul|com[1-9]|lpt[1-9])$/i;

export function vcardMerger(copy: Copy) {
    const locale = document.documentElement.lang || 'en';
    const plurals = new Intl.PluralRules(locale);
    const numbers = new Intl.NumberFormat(locale);

    // Out of Alpine's reactive state on purpose: none of it renders, and a
    // built file can be large.
    let worker: Worker | null = null;
    let nextId = 1;
    let addId = 0;
    let planId = 0;
    let previewId = 0;
    let buildId = 0;
    let reading: File[] = [];
    // Files chosen while others are still being read, added once they are.
    let queued: File[] = [];
    let built: { blob: Blob; revision: number } | null = null;
    let searchTimer: ReturnType<typeof setTimeout> | undefined;
    let input: HTMLInputElement | null = null;
    let root: HTMLElement | null = null;
    const files = new Map<number, File>();
    const meta = new Map<number, FileMeta>();

    const lookup = (path: string): string | Plural | Copy | undefined =>
        path.split('.').reduce<string | Plural | Copy | undefined>((node, key) => (typeof node === 'object' ? (node as Copy)[key] : undefined), copy);

    const fill = (text: string, values: Record<string, string | number>): string =>
        text.replace(/:([a-zA-Z]+)/g, (match, key: string) => {
            const value = values[key];

            return value === undefined ? match : typeof value === 'number' ? numbers.format(value) : value;
        });

    // Two frames: Alpine shows a panel that was hidden on the frame after
    // the state changes, and a hidden element cannot take focus.
    const focus = (selector: string) => {
        requestAnimationFrame(() => requestAnimationFrame(() => root?.querySelector<HTMLElement>(selector)?.focus()));
    };

    return {
        phase: 'empty' as Phase,
        dragging: false,
        sources: [] as MergeSource[],
        plan: null as MergePlan | null,
        mode: 'preserve' as MergeMode,
        version: '3.0' as TargetVersion,
        revision: 1,
        fname: 'merged-contacts',
        ackSkip: null as number | null,
        ackLoss: null as number | null,
        open: [] as number[],
        confirmClear: false,
        query: '',
        shown: FIRST_ROWS,
        rows: [] as PreviewRow[],
        matched: 0,
        total: 0,
        progress: null as number | null,
        progressText: '',
        notice: null as Notice | null,
        error: '',
        failure: '',
        live: '',
        done: null as Done | null,
        dragId: null as number | null,
        overId: null as number | null,

        init(this: { $el: HTMLElement; $refs: Record<string, HTMLElement> }) {
            root = this.$el;
            input = (this.$refs['input'] as HTMLInputElement | undefined) ?? null;
            // Says the merger is listening: its code arrives after the page,
            // so the browser tests wait for this before using it.
            this.$el.dataset['ready'] = '';
        },

        destroy() {
            worker?.terminate();
            worker = null;
            built = null;
            clearTimeout(searchTimer);
            files.clear();
            meta.clear();
            queued = [];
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

        // ----- Adding and removing files ----------------------------------------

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

            // A row being moved is not a file being added.
            if (this.dragId === null) {
                this.add([...(event.dataTransfer?.files ?? [])]);
            }
        },

        /** The three example files, fetched from this site on request only. */
        async sample() {
            try {
                const chosen = await Promise.all(
                    SAMPLES.map(async ([url, name]) => {
                        const response = await fetch(url, { credentials: 'omit' });

                        if (!response.ok) {
                            throw new Error(String(response.status));
                        }

                        return new File([await response.blob()], this.t(name), { type: 'text/vcard' });
                    }),
                );
                this.add(chosen);
            } catch {
                this.error = this.t('sample.failed');
                this.live = this.error;
            }
        },

        add(chosen: File[]) {
            if (chosen.length === 0 || this.phase === 'building') {
                return;
            }

            if (this.phase === 'reading') {
                queued = [...queued, ...chosen];

                return;
            }

            reading = chosen;
            addId = nextId++;
            this.error = '';
            this.notice = null;
            this.confirmClear = false;
            this.phase = 'reading';
            this.progress = 0;
            this.progressText = this.t('reading.progress', { file: 1, files: chosen.length, name: chosen[0]?.name ?? '' });
            this.live = this.t('live.reading');
            this.send({ type: 'add', id: addId, files: chosen });
        },

        cancelReading() {
            this.send({ type: 'cancel', id: nextId++, of: addId });
        },

        remove(source: MergeSource) {
            const index = this.sources.findIndex((item) => item.id === source.id);
            const next = this.sources[index + 1] ?? this.sources[index - 1];

            files.delete(source.id);
            meta.delete(source.id);
            this.open = this.open.filter((id) => id !== source.id);
            this.sources = this.sources.filter((item) => item.id !== source.id);
            this.live = this.t('live.removed', { name: source.name });

            if (this.sources.length === 0) {
                this.clear();

                return;
            }

            this.changed();
            this.send({ type: 'remove', id: nextId++, sourceId: source.id });
            focus(next === undefined ? '[data-add-more]' : `[data-file="${next.id}"] [data-remove]`);
        },

        askClear() {
            this.confirmClear = true;
            focus('[data-clear-confirm]');
        },

        keepFiles() {
            this.confirmClear = false;
            focus('[data-clear]');
        },

        /** Back to the empty merger: the worker, and every contact it held, go. */
        clear() {
            this.destroy();
            this.phase = 'empty';
            this.sources = [];
            this.plan = null;
            this.mode = 'preserve';
            this.version = '3.0';
            this.revision++;
            this.ackSkip = null;
            this.ackLoss = null;
            this.open = [];
            this.confirmClear = false;
            this.query = '';
            this.shown = FIRST_ROWS;
            this.rows = [];
            this.matched = 0;
            this.total = 0;
            this.notice = null;
            this.error = '';
            this.failure = '';
            this.done = null;
            this.live = this.t('live.cleared');
            focus('[data-browse]');
        },

        // ----- Order --------------------------------------------------------------

        move(source: MergeSource, step: -1 | 1) {
            const index = this.sources.findIndex((item) => item.id === source.id);
            const target = index + step;

            if (index === -1 || target < 0 || target >= this.sources.length) {
                return;
            }

            this.place(source.id, target);
            // Keep the keyboard on the row it moved; at an end, on the arrow that still works.
            const edge = target === 0 || target === this.sources.length - 1;
            focus(`[data-file="${source.id}"] [data-move="${edge ? (step === -1 ? 'down' : 'up') : step === -1 ? 'up' : 'down'}"]`);
        },

        place(id: number, target: number) {
            const moving = this.sources.find((item) => item.id === id);

            if (moving === undefined) {
                return;
            }

            const rest = this.sources.filter((item) => item.id !== id);
            rest.splice(target, 0, moving);
            this.sources = rest;
            this.live = this.t('live.moved', { name: moving.name, position: target + 1 });
            this.changed();
            this.send({ type: 'order', id: nextId++, sourceIds: rest.map((item) => item.id) });
        },

        rowDragStart(event: DragEvent, source: MergeSource) {
            this.dragId = source.id;
            event.dataTransfer?.setData('text/plain', source.name);

            if (event.dataTransfer !== null) {
                event.dataTransfer.effectAllowed = 'move';
            }
        },

        rowDragOver(source: MergeSource) {
            if (this.dragId !== null) {
                this.overId = source.id;
            }
        },

        rowDrop(source: MergeSource) {
            if (this.dragId !== null && this.dragId !== source.id) {
                this.place(this.dragId, this.sources.findIndex((item) => item.id === source.id));
            }

            this.rowDragEnd();
        },

        rowDragEnd() {
            this.dragId = null;
            this.overId = null;
        },

        // ----- Output settings ------------------------------------------------------

        setMode(mode: MergeMode) {
            if (this.mode !== mode) {
                this.mode = mode;
                this.changed();
            }
        },

        setVersion(version: TargetVersion) {
            if (this.version !== version) {
                this.version = version;
                this.changed();
            }
        },

        /** Anything that changes what the file would hold: a new revision, a new plan, the old file gone. */
        changed() {
            this.revision++;
            built = null;
            this.done = null;
            this.failure = '';

            if (this.phase === 'done' || this.phase === 'failed') {
                this.phase = 'ready';
            }

            this.requestPlan();
        },

        skipAcknowledged(): boolean {
            return this.ackSkip === this.revision;
        },

        lossAcknowledged(): boolean {
            return this.ackLoss === this.revision;
        },

        toggleSkip(event: Event) {
            this.ackSkip = (event.target as HTMLInputElement).checked ? this.revision : null;
        },

        toggleLoss(event: Event) {
            this.ackLoss = (event.target as HTMLInputElement).checked ? this.revision : null;
        },

        // ----- File name (product spec §3.7) ----------------------------------------

        basename(): string {
            return this.fname.trim().replace(/\.vcf$/i, '').trim();
        },

        fnameError(): string {
            const base = this.basename();

            if (base === '') return this.t('filename.empty');
            if (/[/\\]/.test(base) || base.includes('..')) return this.t('filename.separators');
            if (/[\x00-\x1f\x7f<>:"|?*]/.test(base)) return this.t('filename.characters');
            if (RESERVED.test(base)) return this.t('filename.reserved', { name: base });
            if (base.length > 120) return this.t('filename.long');

            return '';
        },

        outName(): string {
            return this.fnameError() === '' ? `${this.basename()}.vcf` : 'merged-contacts.vcf';
        },

        // ----- What the plan says -----------------------------------------------------

        readableFiles(): MergeSource[] {
            return this.sources.filter((source) => source.included > 0);
        },

        needSkip(): boolean {
            return this.plan !== null && this.plan.leftOut.length > 0 && this.plan.readable > 0;
        },

        needLoss(): boolean {
            return this.mode === 'convert' && this.plan !== null && this.plan.losses.length > 0;
        },

        blockedPreserve(): boolean {
            return this.mode === 'preserve' && (this.plan?.blocked === 'encoding-mixed' || this.plan?.blocked === 'range-unreliable');
        },

        /** Why the merge button is disabled, or '' when it is not. */
        reason(): string {
            const plan = this.plan;

            if (plan === null || plan.revision !== this.revision) return ' ';
            if (plan.blocked === 'too-few-files') return this.t(plan.readableFiles === 1 ? 'build.reasons.tooFewOne' : 'build.reasons.tooFewNone');
            if (plan.blocked !== null) return this.t('build.reasons.encoding');
            if (this.fnameError() !== '') return this.t('build.reasons.filename');
            if (this.needSkip() && !this.skipAcknowledged()) return this.t('build.reasons.skip');
            if (this.needLoss() && !this.lossAcknowledged()) return this.t('build.reasons.loss');

            return '';
        },

        canMerge(): boolean {
            return this.phase === 'ready' && this.reason() === '';
        },

        mergeLabel(): string {
            const readable = this.plan?.readable ?? 0;

            return this.reason() !== '' || readable === 0 ? this.t('build.merge') : this.n('build.mergeCount', readable);
        },

        footerMeta(): string {
            const reason = this.reason().trim();

            if (reason !== '') {
                return reason;
            }

            const mode = this.mode === 'preserve' ? this.t('build.original') : this.t('build.converted', { version: this.version });

            return this.t('build.ready', { contacts: this.n('files.contacts', this.plan?.readable ?? 0), mode });
        },

        metrics(): { label: string; value: string; note: string; warn: boolean }[] {
            const plan = this.plan;
            const files = this.sources.length;
            const unreadable = files - (plan?.readableFiles ?? 0);
            const leftOut = plan?.leftOut.length ?? 0;
            const warned = plan?.withWarnings ?? 0;

            return [
                { label: this.t('summary.files'), value: this.number(files), note: unreadable > 0 ? this.n('summary.unreadable', unreadable) : '', warn: false },
                { label: this.t('summary.readable'), value: this.number(plan?.readable ?? 0), note: this.t('summary.allIncluded'), warn: false },
                { label: this.t('summary.leftOut'), value: this.number(leftOut), note: leftOut > 0 ? this.t('summary.incomplete') : '', warn: leftOut > 0 },
                { label: this.t('summary.warnings'), value: this.number(warned), note: warned > 0 ? this.t('summary.stillIncluded') : '', warn: false },
            ];
        },

        oneFileBody(): string {
            return this.t('oneFile.body', { name: this.readableFiles()[0]?.name ?? '' });
        },

        skipTitle(): string {
            return this.n('skip.title', this.plan?.leftOut.length ?? 0);
        },

        skipLabel(): string {
            return this.t('skip.ack', {
                readable: this.n('skip.readable', this.plan?.readable ?? 0),
                leftOut: this.n('skip.incomplete', this.plan?.leftOut.length ?? 0),
            });
        },

        preserveOut(): string {
            const versions = this.mode === 'preserve' ? (this.plan?.versions ?? []) : [];

            if (versions.length === 0) return '';

            return versions.length > 1 ? this.t('output.mixes', { versions: versions.join(', ') }) : this.t('output.single', { version: versions[0] ?? '' });
        },

        encodingBody(): string {
            return this.plan?.blocked === 'range-unreliable' ? this.t('blocked.range') : this.t('blocked.encoding', { encodings: (this.plan?.encodings ?? []).join(', ') });
        },

        lossTitle(): string {
            return this.n('loss.title', this.plan?.lossContacts ?? 0, { version: this.version });
        },

        lossRows(): (MergeLoss & { key: string; file: string; why: string })[] {
            const names = new Map(this.sources.map((source) => [source.id, source.name]));

            return (this.plan?.losses ?? []).slice(0, LOSSES_SHOWN).map((loss, index) => ({
                ...loss,
                key: `${loss.sourceId}:${loss.ordinal}:${index}`,
                file: names.get(loss.sourceId) ?? '',
                why: this.t(`loss.reasons.${loss.reason}`, { version: this.version, property: loss.property }),
            }));
        },

        lossMore(): string {
            const more = (this.plan?.losses.length ?? 0) - LOSSES_SHOWN;

            return more > 0 ? this.n('loss.more', more) : '';
        },

        // ----- A file's row -------------------------------------------------------------

        fileMeta(source: MergeSource): string {
            if (source.failed) {
                return this.size(source.size);
            }

            const parts = [this.size(source.size)];

            if (source.versions.length > 0) {
                parts.push(this.t('files.versions', { versions: source.versions.join(', ') }));
            }

            parts.push(this.n('files.contacts', source.included));

            return parts.join(' · ');
        },

        isRepeat(source: MergeSource): boolean {
            const mine = meta.get(source.id);
            const index = this.sources.findIndex((item) => item.id === source.id);

            return (
                mine !== undefined &&
                this.sources.slice(0, index).some((item) => {
                    const other = meta.get(item.id);

                    return other !== undefined && other.name === mine.name && other.size === mine.size && other.lastModified === mine.lastModified;
                })
            );
        },

        toggleDetails(source: MergeSource) {
            this.open = this.open.includes(source.id) ? this.open.filter((id) => id !== source.id) : [...this.open, source.id];
        },

        details(source: MergeSource): { label: string; value: string }[] {
            const index = this.sources.findIndex((item) => item.id === source.id);

            return [
                { label: this.t('files.position'), value: this.t('files.positionValue', { position: index + 1, count: this.sources.length }) },
                { label: this.t('files.encoding'), value: source.encoding === '' ? '—' : source.encoding.toUpperCase() },
                { label: this.t('files.versionsLabel'), value: source.versions.length > 0 ? source.versions.join(', ') : '—' },
                { label: this.t('files.records'), value: this.number(source.records) },
                { label: this.t('files.included'), value: this.number(source.included) },
            ];
        },

        issueKind(issue: RecordIssue): string {
            return this.t(issue.kind === 'left-out' ? 'files.leftOutKind' : 'files.warningKind');
        },

        issueWhere(issue: RecordIssue): string {
            return this.t('files.record', { number: issue.ordinal });
        },

        issueText(issue: RecordIssue): string {
            const path = issue.kind === 'left-out' ? `leftOutReasons.${issue.code}` : `warnings.${issue.code}`;
            const text = this.t(path);

            return text === path ? this.t('warnings.unknown') : text;
        },

        issueMore(source: MergeSource): string {
            const more = source.issueCount - source.issues.length;

            return more > 0 ? this.n('files.more', more) : '';
        },

        // ----- Preview --------------------------------------------------------------------

        searched() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                this.shown = FIRST_ROWS;
                this.requestPreview();
            }, DEBOUNCE);
        },

        clearSearch() {
            this.query = '';
            this.shown = FIRST_ROWS;
            this.requestPreview();
            focus('#merger-preview-search');
        },

        showMore() {
            this.shown += MORE_ROWS;
            this.requestPreview();
        },

        previewLabel(): string {
            return this.query.trim() !== ''
                ? this.n('preview.matching', this.matched, { total: this.number(this.total) })
                : this.n('preview.showing', this.total, { shown: this.number(this.rows.length) });
        },

        moreLabel(): string {
            return this.t('preview.more', { count: Math.min(MORE_ROWS, this.matched - this.rows.length) });
        },

        noMatchBody(): string {
            return this.t('preview.noMatchBody', { query: this.query.trim(), contacts: this.n('files.contacts', this.total) });
        },

        // ----- Building and saving -----------------------------------------------------------

        merge() {
            if (!this.canMerge()) {
                return;
            }

            buildId = nextId++;
            this.phase = 'building';
            this.progress = null;
            this.failure = '';
            this.live = this.t('live.merging');
            this.send({ type: 'build', id: buildId, settings: { mode: this.mode, version: this.version, revision: this.revision } });
        },

        cancelMerge() {
            this.send({ type: 'cancel', id: nextId++, of: buildId });
        },

        retry() {
            this.phase = 'ready';
            this.merge();
        },

        backToSettings() {
            this.phase = 'ready';
            this.failure = '';
        },

        downloadAgain() {
            if (built !== null && built.revision === this.revision) {
                saveFile(built.blob, this.outName(), built.blob.type);
                this.live = this.t('live.done');
            }
        },

        doneTitle(): string {
            return this.t((this.done?.caveats.length ?? 0) > 0 ? 'done.titleNotes' : 'done.title');
        },

        doneMeta(): string {
            const done = this.done;

            return done === null ? '' : this.t('done.meta', { name: this.outName(), contacts: this.n('files.contacts', done.count), size: this.size(done.size), mode: done.mode });
        },

        saved(output: MergeOutput) {
            const type = `text/vcard;charset=${output.encoding}`;
            const parts: BlobPart[] = [];

            if (output.bytes !== undefined) {
                parts.push(output.bytes);
            } else {
                for (const part of output.parts ?? []) {
                    if ('bytes' in part) {
                        parts.push(Uint8Array.from(part.bytes));
                    } else {
                        const file = files.get(part.sourceId);

                        if (file === undefined) {
                            throw new Error('file gone');
                        }

                        parts.push(file.slice(part.start, part.end));
                    }
                }
            }

            const blob = new Blob(parts, { type });
            built = { blob, revision: output.revision };
            saveFile(blob, this.outName(), type);

            const plan = this.plan;
            const caveats: string[] = [];

            if (plan !== null) {
                if (plan.leftOut.length > 0) caveats.push(this.n('done.leftOut', plan.leftOut.length));
                if (plan.withWarnings > 0) caveats.push(this.n('done.warnings', plan.withWarnings));
                if (this.mode === 'convert' && plan.losses.length > 0) caveats.push(this.n('done.losses', plan.losses.length));
            }

            this.done = {
                count: output.count,
                size: blob.size,
                mode: this.mode === 'preserve' ? this.t('done.original', { versions: output.versions.join(', ') }) : this.t('done.converted', { version: this.version }),
                caveats,
            };
            this.phase = 'done';
            this.live = this.t('live.done');
            focus('[data-download-again]');
        },

        // ----- The worker ------------------------------------------------------------------------

        requestPlan() {
            if (this.sources.length === 0) {
                return;
            }

            planId = nextId++;
            this.send({ type: 'plan', id: planId, settings: { mode: this.mode, version: this.version, revision: this.revision } });
            this.requestPreview();
        },

        requestPreview() {
            previewId = nextId++;
            this.send({ type: 'preview', id: previewId, search: this.query, limit: this.shown });
        },

        send(request: Request) {
            if (worker === null) {
                worker = new Worker(new URL('./worker.ts', import.meta.url), { type: 'module', name: 'vcard-merger' });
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
                case 'progress':
                    if (reply.id === addId && reply.stage === 'reading') {
                        this.progress = Math.min(100, Math.round(((reply.file + reply.share) / Math.max(reply.files, 1)) * 100));
                        this.progressText = this.t('reading.progress', { file: reply.file + 1, files: reply.files, name: reading[reply.file]?.name ?? '' });
                    } else if (reply.id === buildId) {
                        this.progress = Math.round(reply.share * 100);
                    }
                    break;

                case 'sources': {
                    if (reply.id === addId) {
                        if (reply.refused !== undefined) {
                            this.notice = { title: this.t(reply.refused === 'too-many-files' ? 'notices.tooManyFiles' : 'notices.tooLarge'), body: this.t('notices.nothingAdded') };
                        } else if (reply.cancelled === true) {
                            this.notice = { title: this.t('notices.cancelled'), body: this.t('notices.cancelledBody') };
                            this.live = this.t('live.cancelled');
                        }

                        // Each file read becomes one source, in the order chosen;
                        // a file cancelled midway is not among them.
                        const known = new Set(this.sources.map((source) => source.id));
                        reply.sources.filter((source) => !known.has(source.id)).forEach((source) => {
                            const file = reading.find((item) => item.name === source.name && !([...files.values()] as File[]).includes(item));

                            if (file !== undefined) {
                                files.set(source.id, file);
                                meta.set(source.id, { name: file.name, size: file.size, lastModified: file.lastModified });
                            }
                        });

                        reading = [];

                        if (reply.refused === undefined && reply.cancelled !== true) {
                            this.live = this.n('live.ready', reply.sources.reduce((sum, source) => sum + source.included, 0));
                        }

                        this.sources = reply.sources;
                        this.phase = reply.sources.length === 0 ? 'empty' : 'ready';

                        if (reply.refused === undefined) {
                            this.changed();
                        }

                        // A cancel drops what was waiting too; otherwise the
                        // files chosen meanwhile are read next, in order.
                        const next = reply.cancelled === true ? [] : queued;
                        queued = [];
                        this.add(next);
                    } else {
                        // A remove or a move: the worker's order is the page's already.
                        this.sources = reply.sources;
                    }
                    break;
                }

                case 'plan':
                    if (reply.id === planId && reply.plan.revision === this.revision) {
                        this.plan = reply.plan;
                    }
                    break;

                case 'rows':
                    if (reply.id === previewId) {
                        this.rows = reply.rows;
                        this.matched = reply.matched;
                        this.total = reply.total;
                    }
                    break;

                case 'output':
                    if (reply.id === buildId && reply.output.revision === this.revision && this.phase === 'building') {
                        try {
                            this.saved(reply.output);
                        } catch {
                            this.phase = 'failed';
                            this.failure = 'build-failed';
                            this.live = this.t('live.failed');
                        }
                    }
                    break;

                case 'cancelled':
                    if (reply.id === buildId) {
                        this.phase = 'ready';
                        this.live = this.t('live.mergeCancelled');
                    }
                    break;

                case 'error':
                    if (reply.id === buildId) {
                        this.phase = 'failed';
                        this.failure = reply.code;
                        this.live = this.t('live.failed');
                    } else if (reply.id === addId || reply.id === planId || reply.id === previewId) {
                        this.fail(this.t(reply.code === 'out-of-memory' ? 'errors.memory' : 'errors.failed'));
                    }
                    break;
            }
        },

        fail(message: string) {
            this.error = message;
            this.live = message;

            if (this.phase === 'reading') {
                this.phase = this.sources.length === 0 ? 'empty' : 'ready';
            } else if (this.phase === 'building') {
                this.phase = 'failed';
            }
        },
    };
}
