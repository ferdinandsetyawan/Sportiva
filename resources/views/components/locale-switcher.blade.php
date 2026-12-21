@php
    $currentLocale = app()->getLocale();
@endphp

<div class="inline-flex items-center rounded-md border border-[var(--border-control)] bg-[var(--surface-card)] p-0.5" role="group" aria-label="{{ __('sportiva.locale.label') }}">
    <form method="POST" action="{{ route('locale.update') }}" class="inline">
        @csrf
        <input type="hidden" name="locale" value="id">
        <button
            type="submit"
            aria-label="{{ __('sportiva.locale.switch_to_id') }}"
            aria-pressed="{{ $currentLocale === 'id' ? 'true' : 'false' }}"
            class="min-h-[40px] min-w-[40px] px-2.5 text-xs font-semibold rounded transition-colors {{ $currentLocale === 'id' ? 'bg-[var(--accent)] text-[var(--accent-ink)]' : 'text-[var(--ink-primary)] hover:bg-[var(--surface-subtle)]' }}"
        >
            {{ __('sportiva.locale.id') }}
        </button>
    </form>
    <form method="POST" action="{{ route('locale.update') }}" class="inline">
        @csrf
        <input type="hidden" name="locale" value="en">
        <button
            type="submit"
            aria-label="{{ __('sportiva.locale.switch_to_en') }}"
            aria-pressed="{{ $currentLocale === 'en' ? 'true' : 'false' }}"
            class="min-h-[40px] min-w-[40px] px-2.5 text-xs font-semibold rounded transition-colors {{ $currentLocale === 'en' ? 'bg-[var(--accent)] text-[var(--accent-ink)]' : 'text-[var(--ink-primary)] hover:bg-[var(--surface-subtle)]' }}"
        >
            {{ __('sportiva.locale.en') }}
        </button>
    </form>
</div>
