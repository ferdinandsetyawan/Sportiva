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

    <header class="border-b sp-divider bg-[var(--surface-card)]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
            <x-sportiva-brand :href="route('home')" />
            <div class="flex items-center gap-2">
                <x-locale-switcher />
                <x-theme-toggle />
            </div>
        </div>
    </header>

    <main id="main-content" tabindex="-1" class="flex-1 flex flex-col items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">
            <x-toast-bridge />
            <div class="sp-card p-6 sm:p-8">
                {{ $slot }}
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('home') }}" class="text-sm sp-link">{{ __('sportiva.auth.back_home') }}</a>
            </div>
        </div>
    </main>

    <footer class="border-t sp-divider bg-[var(--surface-card)] px-4 sm:px-6 py-3 text-xs sp-muted">
        <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <span>{{ __('sportiva.app_name') }}</span>
            <span>{{ __('sportiva.draft_notice') }}</span>
        </div>
    </footer>
</body>
</html>
