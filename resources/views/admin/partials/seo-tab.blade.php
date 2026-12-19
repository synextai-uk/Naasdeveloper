@php $seo = old() ? null : ($record->seo ?? null); @endphp
<div class="grid gap-5 lg:grid-cols-2">
    <div>
        <label class="admin-label" for="focus_keyword">Focus keyword</label>
        <input class="admin-input" id="focus_keyword" name="focus_keyword" value="{{ old('focus_keyword', $seo->focus_keyword ?? '') }}">
    </div>
    <div>
        <label class="admin-label" for="secondary_keywords">Secondary keywords</label>
        <input class="admin-input" id="secondary_keywords" name="secondary_keywords" value="{{ old('secondary_keywords', $seo->secondary_keywords ?? '') }}">
    </div>
    <div class="lg:col-span-2">
        <label class="admin-label" for="seo_title">SEO title</label>
        <input class="admin-input" id="seo_title" name="seo_title" data-char-count value="{{ old('seo_title', $seo->seo_title ?? ($record->seo_title ?? '')) }}">
        <p class="mt-1 text-xs text-muted" data-char-for="seo_title"></p>
    </div>
    <div class="lg:col-span-2">
        <label class="admin-label" for="seo_description">Meta description</label>
        <textarea class="admin-input min-h-24" id="seo_description" name="seo_description" data-char-count>{{ old('seo_description', $seo->seo_description ?? ($record->seo_description ?? '')) }}</textarea>
        <p class="mt-1 text-xs text-muted" data-char-for="seo_description"></p>
    </div>
    <div>
        <label class="admin-label" for="h1">H1</label>
        <input class="admin-input" id="h1" name="h1" value="{{ old('h1', $seo->h1 ?? ($record->title ?? '')) }}">
    </div>
    <div>
        <label class="admin-label" for="canonical">Canonical URL</label>
        <input class="admin-input" id="canonical" name="canonical" value="{{ old('canonical', $seo->canonical ?? '') }}">
    </div>
    <div>
        <label class="admin-label" for="robots">Robots</label>
        <select class="admin-input" id="robots" name="robots">
            @foreach (['index,follow' => 'Index, follow', 'noindex,follow' => 'No index', 'noindex,nofollow' => 'No index, no follow'] as $value => $label)
                <option value="{{ $value }}" @selected(old('robots', $seo->robots ?? 'index,follow') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="admin-label" for="schema_type">Schema type</label>
        <select class="admin-input" id="schema_type" name="schema_type">
            @foreach (['WebPage', 'Service', 'Article', 'FAQPage', 'AboutPage', 'ContactPage'] as $type)
                <option value="{{ $type }}" @selected(old('schema_type', $seo->schema_type ?? 'WebPage') === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="admin-label" for="og_title">OG title</label>
        <input class="admin-input" id="og_title" name="og_title" value="{{ old('og_title', $seo->og_title ?? '') }}">
    </div>
    <div>
        <label class="admin-label" for="og_description">OG description</label>
        <input class="admin-input" id="og_description" name="og_description" value="{{ old('og_description', $seo->og_description ?? '') }}">
    </div>
    <div>
        <label class="admin-label" for="og_image_file">OG image</label>
        <input class="admin-input" type="file" id="og_image_file" name="og_image_file" accept="image/*">
        <input type="hidden" name="og_image" value="{{ old('og_image', $seo->og_image ?? '') }}">
    </div>
    <div>
        <label class="admin-label" for="breadcrumb_label">Breadcrumb label</label>
        <input class="admin-input" id="breadcrumb_label" name="breadcrumb_label" value="{{ old('breadcrumb_label', $seo->breadcrumb_label ?? '') }}">
    </div>
</div>
<div class="mt-6 border border-ink/10 bg-paper p-4">
    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Google preview</p>
    <p class="mt-2 text-lg text-[#1a0dab]">{{ old('seo_title', $seo->seo_title ?? ($record->title ?? 'Page title')) }}</p>
    <p class="text-sm text-emerald-800">{{ old('canonical', $seo->canonical ?? url('/')) }}</p>
    <p class="mt-1 text-sm text-ink/70">{{ old('seo_description', $seo->seo_description ?? 'Meta description preview') }}</p>
</div>
