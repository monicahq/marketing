{{--
    What went wrong, in three kinds (unreadable files, skipped contacts,
    notes about fields), then card by card. A row names the file, the card
    and the field, never a value from it: the list is safe to screenshot.
--}}
<div x-show="issueTone() !== null" class="px-5 pt-1 pb-5">
    <div
        class="mn-notice flex-col gap-1"
        x-bind:class="{ 'mn-notice-danger': issueTone() === 'danger', 'mn-notice-warning': issueTone() === 'warning', 'mn-notice-quiet': issueTone() === 'neutral' }"
    >
        <p class="text-body font-semibold text-text" x-text="issueTitle()"></p>
        <p class="text-body text-text-secondary text-pretty" x-text="issueBody()"></p>
    </div>
    <button
        type="button"
        class="mt-2 inline-flex cursor-pointer items-center gap-1.5 rounded-md px-0.5 py-1.5 text-[13px] font-medium text-text pointer-coarse:min-h-11"
        aria-controls="vcard-issues"
        x-bind:aria-expanded="issuesOpen"
        x-on:click="issuesOpen = ! issuesOpen"
    >
        <span x-bind:class="issuesOpen ? 'rotate-90' : ''" class="inline-flex transition-transform duration-150 motion-reduce:transition-none">@include('_partials.icon', ['name' => 'chevron-right', 'size' => 15])</span>
        <span x-text="issuesOpen ? t('issues.hide') : t('issues.show')"></span>
    </button>
    <div id="vcard-issues" x-show="issuesOpen" class="mt-2 max-h-70 overflow-auto rounded-lg border border-border" tabindex="0" role="region" aria-label="{{ $converter['issues']['caption'] }}">
        <table class="w-full min-w-[560px] border-collapse text-[13px]">
            <caption class="mn-sr">{{ $converter['issues']['caption'] }}</caption>
            <thead>
                <tr class="bg-surface text-left">
                    @foreach (['result', 'file', 'record', 'property', 'what'] as $column)
                        <th scope="col" class="sticky top-0 border-b border-border bg-surface px-3.5 py-2 text-xs font-medium text-text-muted">{{ $converter['issues'][$column] }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <template x-for="(issue, i) in summary ? summary.diagnostics : []" x-bind:key="i">
                    <tr>
                        <td class="border-b border-border-subtle px-3.5 py-2 whitespace-nowrap">
                            <span class="mn-badge" x-bind:class="issue.severity === 'error' ? 'mn-badge-warning' : 'mn-badge-neutral'" x-text="issue.severity === 'error' ? t('issues.error') : t('issues.warning')"></span>
                        </td>
                        <td class="border-b border-border-subtle px-3.5 py-2 text-text-soft [overflow-wrap:anywhere]" x-text="fileName(issue)"></td>
                        <td class="border-b border-border-subtle px-3.5 py-2 text-text-soft tabular-nums" x-text="issue.recordIndex ? number(issue.recordIndex) : '—'"></td>
                        <td class="border-b border-border-subtle px-3.5 py-2 font-mono text-xs text-text-soft" x-text="issue.property || '—'"></td>
                        <td class="border-b border-border-subtle px-3.5 py-2 text-text-secondary" x-text="t('issues.messages.' + issue.code)"></td>
                    </tr>
                </template>
            </tbody>
        </table>
        <p x-show="moreIssues() !== ''" class="px-3.5 py-2 text-[12.5px] text-text-muted" x-text="moreIssues()"></p>
    </div>
</div>
