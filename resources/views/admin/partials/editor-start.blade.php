<div data-editor>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold text-ink">{{ $heading }}</h1>
            @isset($subheading)<p class="mt-1 text-sm text-muted">{{ $subheading }}</p>@endisset
        </div>
        <div class="flex flex-wrap gap-2">
            @if (!empty($previewUrl))
                <a href="{{ $previewUrl }}" target="_blank" class="admin-btn-ghost">View page</a>
            @endif
            <button type="submit" form="{{ $formId }}" class="admin-btn">Save</button>
        </div>
    </div>
    <div class="mb-6 flex flex-wrap gap-2">
        <button type="button" class="admin-tab is-active" data-tab="content">Content</button>
        <button type="button" class="admin-tab" data-tab="faqs">FAQs</button>
        <button type="button" class="admin-tab" data-tab="seo">SEO</button>
        <button type="button" class="admin-tab" data-tab="audit">SEO Audit</button>
    </div>
