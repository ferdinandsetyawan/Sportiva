<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('sportiva.app_name') }}</title>
    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased sp-surface-page min-h-screen flex flex-col">
    <a href="#main-content" class="skip-link">{{ __('sportiva.skip_to_content') }}</a>

    <header class="border-b sp-divider bg-[var(--surface-card)]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
            <x-sportiva-brand :href="route('home')" />

            <nav class="flex flex-wrap items-center gap-2" aria-label="Primary navigation">
                <x-locale-switcher />
                <x-theme-toggle />

                @auth
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="sp-btn sp-btn-primary">
                        {{ __('sportiva.welcome.open_dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="sp-btn sp-btn-secondary">
                        {{ __('sportiva.auth.sign_in_cta') }}
                    </a>
                    <a href="{{ route('register') }}" class="sp-btn sp-btn-primary">
                        {{ __('sportiva.auth.create_account_cta') }}
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="main-content" tabindex="-1" class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-10 space-y-10">
        <x-toast-bridge />

        <section class="sp-card p-6 sm:p-8 space-y-5">
            <div class="max-w-2xl space-y-3">
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight leading-tight">
                    {{ __('sportiva.welcome.title') }}
                </h1>
                <p class="text-base sp-muted leading-relaxed">
                    {{ __('sportiva.welcome.subtitle') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="sp-btn sp-btn-primary">
                        {{ __('sportiva.welcome.open_dashboard') }}
                    </a>
                    <span class="text-sm sp-muted">
                        {{ __('sportiva.welcome.signed_in_as', [
                            'name' => auth()->user()->name,
                            'role' => __('sportiva.roles.' . auth()->user()->role),
                        ]) }}
                    </span>
                @else
                    <a href="{{ route('register') }}" class="sp-btn sp-btn-primary">
                        {{ __('sportiva.auth.create_account_cta') }}
                    </a>
                    <a href="{{ route('login') }}" class="sp-btn sp-btn-secondary">
                        {{ __('sportiva.auth.sign_in_cta') }}
                    </a>
                @endauth
            </div>
        </section>

        <section class="space-y-4" aria-labelledby="modules-heading">
            <h2 id="modules-heading" class="text-lg font-bold">
                {{ __('sportiva.welcome.modules_heading') }}
            </h2>

            <div class="sp-card divide-y sp-divider">
                <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <h3 class="text-base font-semibold">{{ __('sportiva.welcome.module_core_title') }}</h3>
                        <p class="text-sm sp-muted">{{ __('sportiva.welcome.module_core_desc') }}</p>
                    </div>
                    <span class="sp-badge sp-badge-success self-start">{{ __('sportiva.welcome.status_ready') }}</span>
                </div>

                <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <h3 class="text-base font-semibold">{{ __('sportiva.welcome.module_facilities_title') }}</h3>
                        <p class="text-sm sp-muted">{{ __('sportiva.welcome.module_facilities_desc') }}</p>
                    </div>
                    <span class="sp-badge sp-badge-success self-start">{{ __('sportiva.welcome.status_ready') }}</span>
                </div>

                <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <h3 class="text-base font-semibold">{{ __('sportiva.welcome.module_booking_title') }}</h3>
                        <p class="text-sm sp-muted">{{ __('sportiva.welcome.module_booking_desc') }}</p>
                    </div>
                    <span class="sp-badge self-start">{{ __('sportiva.welcome.status_upcoming') }}</span>
                </div>

                <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <h3 class="text-base font-semibold">{{ __('sportiva.welcome.module_feedback_title') }}</h3>
                        <p class="text-sm sp-muted">{{ __('sportiva.welcome.module_feedback_desc') }}</p>
                    </div>
                    <span class="sp-badge self-start">{{ __('sportiva.welcome.status_upcoming') }}</span>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t sp-divider bg-[var(--surface-card)] px-4 sm:px-6 py-4 text-xs sp-muted">
        <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <span>{{ __('sportiva.app_name') }}</span>
            <span>{{ __('sportiva.draft_notice') }}</span>
        </div>
    </footer>
</body>
</html>
