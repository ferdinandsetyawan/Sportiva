@props(['href' => route('home')])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 font-bold tracking-tight text-lg text-[var(--ink-primary)] no-underline min-h-[44px]']) }}>
    <span class="inline-block w-2.5 h-6 rounded-sm bg-[var(--accent)]" aria-hidden="true"></span>
    <span>{{ __('sportiva.app_name') }}</span>
</a>
