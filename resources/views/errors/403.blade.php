<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('sportiva.errors.forbidden_title') }} - {{ __('sportiva.app_name') }}</title>
    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased sp-surface-page min-h-screen flex flex-col">
    <a href="#main-content" class="skip-link">{{ __('sportiva.skip_to_content') }}</a>

    <header class="border-t-[3px] border-t-[var(--accent)] border-b sp-divider bg-[var(--surface-card)]">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
            <x-sportiva-brand :href="route('home')" />
            <div class="flex items-center gap-2">
                <x-locale-switcher />
                <x-theme-toggle />
            </div>
        </div>
    </header>

    <main id="main-content" tabindex="-1" class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="sp-card-accent max-w-lg w-full p-6 sm:p-8 space-y-4">
            <span class="sp-badge sp-badge-solid-red">HTTP 403</span>
            <h1 class="sp-display text-2xl sm:text-3xl font-extrabold uppercase">
                {{ __('sportiva.errors.forbidden_heading') }}
            </h1>
            <p class="text-sm sp-muted leading-relaxed">
                {{ $exception->getMessage() ?: __('sportiva.errors.forbidden_message') }}
            </p>
            <div class="pt-2 flex flex-wrap gap-3">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="sp-btn sp-btn-primary">
                        {{ __('sportiva.errors.return_dashboard') }}
                    </a>
                @endauth
                <a href="{{ route('home') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.errors.return_home') }}
                </a>
            </div>
        </div>
    </main>

    <footer class="border-t sp-divider bg-[var(--surface-card)] px-4 sm:px-6 py-3 text-xs sp-muted text-center">
        {{ __('sportiva.app_name') }}
    </footer>
</body>
</html>
