@props([
    'href' => route('home'),
    'inverse' => false,
])

@php
    $textColor = $inverse ? 'text-white' : 'text-[var(--ink-primary)]';
    $barPrimary = $inverse ? 'bg-white' : 'bg-[var(--accent)]';
    $barSecondary = $inverse ? 'bg-white/60' : 'bg-[var(--ink-primary)]';
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 no-underline min-h-[44px] ' . $textColor]) }}
>
    {{-- Geometric double court-line mark: minimalist typographic brand accent, not an assumed illustration --}}
    <span class="inline-flex items-center gap-1" aria-hidden="true">
        <span class="block w-1.5 h-6 -skew-x-12 rounded-[1px] {{ $barPrimary }}"></span>
        <span class="block w-1 h-4 -skew-x-12 rounded-[1px] {{ $barSecondary }}"></span>
    </span>
    <span class="sp-display text-2xl font-extrabold uppercase tracking-tight leading-none">
        {{ __('sportiva.app_name') }}
    </span>
</a>
