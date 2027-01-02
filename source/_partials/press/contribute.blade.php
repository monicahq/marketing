<section class="px-4 pt-section-sm md:px-8">
    <div class="mx-auto flex w-full max-w-page flex-col gap-5 rounded-lg border border-border bg-surface-subtle p-6 md:flex-row md:items-center md:justify-between md:p-8">
        <div>
            <h2 class="text-heading-sm font-semibold text-text">{{ $page->t('press.contribute.title') }}</h2>
            <p class="mt-1.5 text-copy text-text-secondary">{{ $page->t('press.contribute.body') }}</p>
        </div>
        <a href="{{ $page->links['suggestMention'] }}" class="mn-btn mn-btn-primary w-fit flex-none no-underline hover:no-underline">{{ $page->t('press.contribute.button') }}</a>
    </div>
</section>
