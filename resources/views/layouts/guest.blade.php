@php
    $pageTitle = $title ? $title . ' - ' . __('sportiva.app_name') : __('sportiva.app_name');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased sp-surface-page min-h-screen flex flex-col">
    <a href="#main-content" class="skip-link">{{ __('sportiva.skip_to_content') }}</a>

    <header class="border-t-[3px] border-t-[var(--accent)] border-b sp-divider bg-[var(--surface-card)]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
            <x-sportiva-brand :href="route('home')" />
            <div class="flex items-center gap-2">
                <x-locale-switcher />
                <x-theme-toggle />
            </div>
        </div>
    </header>

    <main id="main-content" tabindex="-1" class="flex-1 flex items-center justify-center px-4 py-8 sm:py-12">
        <div class="w-full max-w-4xl space-y-4">
            <x-toast-bridge />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                {{-- Crimson Red brand context panel (placed second on mobile so form is reached immediately) --}}
                <aside class="order-2 lg:order-1 lg:col-span-5 sp-red-panel p-6 sm:p-8 flex flex-col justify-between gap-6">
                    <div class="space-y-4">
                        <x-sportiva-brand :href="route('home')" :inverse="true" />
                        <p class="sp-display text-2xl sm:text-3xl font-extrabold uppercase leading-tight text-white">
                            {{ __('sportiva.auth.panel_heading') }}
                        </p>
                        <p class="text-sm text-white/90 leading-relaxed">
                            {{ __('sportiva.auth.panel_body') }}
                        </p>
                    </div>

                    <div class="sp-red-tile p-4 space-y-2 text-xs text-white/95">
                        <p class="font-bold text-white">{{ __('sportiva.auth.panel_roles_title') }}</p>
                        <ul class="space-y-1.5 leading-relaxed">
                            <li>{{ __('sportiva.auth.panel_role_customer') }}</li>
                            <li>{{ __('sportiva.auth.panel_role_staff') }}</li>
                            <li>{{ __('sportiva.auth.panel_role_admin') }}</li>
                        </ul>
                    </div>
                </aside>

                {{-- Pure White form panel --}}
                <div class="order-1 lg:order-2 lg:col-span-7 sp-card-accent p-6 sm:p-8 flex flex-col justify-center">
                    {{ $slot }}
                </div>
            </div>

            <div class="text-center">
                <a href="{{ route('home') }}" class="text-sm sp-link">{{ __('sportiva.auth.back_home') }}</a>
            </div>
        </div>
    </main>

    <footer class="border-t sp-divider bg-[var(--surface-card)] px-4 sm:px-6 py-3 text-xs sp-muted">
        <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <span class="font-bold text-[var(--ink-primary)]">{{ __('sportiva.app_name') }}</span>
            <span>{{ __('sportiva.draft_notice') }}</span>
        </div>
    </footer>
</body>
</html>
