@php
    $faqRows = old('faqs', isset($record) && $record?->exists ? $record->faqs->map(fn ($f) => ['question' => $f->question, 'answer' => $f->answer])->all() : []);
@endphp
<div class="flex items-center justify-between gap-3">
    <div>
        <h2 class="text-lg font-semibold text-ink">FAQs</h2>
        <p class="text-sm text-muted">These questions appear on the public page and in FAQ schema.</p>
    </div>
    <button type="button" class="admin-btn-ghost" data-faq-add>Add FAQ</button>
</div>
<div class="mt-5 space-y-4" data-faq-list>
    @forelse ($faqRows as $i => $faq)
        <div class="admin-card space-y-3" data-faq-row>
            <label class="admin-label">Question</label>
            <input class="admin-input" name="faqs[{{ $i }}][question]" value="{{ $faq['question'] ?? '' }}">
            <label class="admin-label">Answer</label>
            <textarea class="admin-input min-h-24" name="faqs[{{ $i }}][answer]">{{ $faq['answer'] ?? '' }}</textarea>
            <button type="button" class="text-sm text-red-700" data-faq-remove>Remove</button>
        </div>
    @empty
        <p class="text-sm text-muted">No FAQs yet. Add at least three, or five on money pages.</p>
    @endforelse
</div>
