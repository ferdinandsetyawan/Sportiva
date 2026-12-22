<button
    type="button"
    data-theme-toggle
    data-label-light="{{ __('sportiva.theme.light') }}"
    data-label-dark="{{ __('sportiva.theme.dark') }}"
    aria-label="{{ __('sportiva.theme.toggle') }}"
    aria-pressed="false"
    class="sp-btn sp-btn-secondary text-xs px-3"
>
    <svg class="w-4 h-4 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79Z" />
    </svg>
    <svg class="w-4 h-4 hidden dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="4" />
        <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41" />
    </svg>
    <span data-theme-label>{{ __('sportiva.theme.dark') }}</span>
</button>
