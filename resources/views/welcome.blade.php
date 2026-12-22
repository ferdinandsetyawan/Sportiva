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

    <header class="sticky top-0 z-30 border-t-[3px] border-t-[var(--accent)] border-b sp-divider bg-[var(--surface-card)]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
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

    <main id="main-content" tabindex="-1" class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-14">
        <x-toast-bridge />

        {{-- Section 1: Asymmetric Red-and-White Athletic Hero (White primary field + Crimson live venue board) --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <div class="lg:col-span-7 sp-card-accent p-6 sm:p-9 flex flex-col justify-between gap-8">
                <div class="space-y-4">
                    <h1 class="sp-display text-4xl sm:text-5xl font-extrabold uppercase leading-[1.04] text-[var(--ink-primary)]">
                        {{ __('sportiva.welcome.title') }}
                    </h1>
                    <p class="text-base sm:text-lg sp-muted leading-relaxed max-w-xl">
                        {{ __('sportiva.welcome.subtitle') }}
                    </p>
                </div>

                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-3">
                        @auth
                            <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="sp-btn sp-btn-primary px-6">
                                {{ __('sportiva.welcome.open_dashboard') }}
                            </a>
                            @if (auth()->user()->role === \App\Models\User::ROLE_CUSTOMER)
                                <a href="{{ route('customer.facilities.index') }}" class="sp-btn sp-btn-secondary">
                                    {{ __('sportiva.welcome.browse_courts_cta') }}
                                </a>
                            @endif
                        @else
                            <a href="{{ route('register') }}" class="sp-btn sp-btn-primary px-6">
                                {{ __('sportiva.auth.create_account_cta') }}
                            </a>
                            <a href="{{ route('login') }}" class="sp-btn sp-btn-secondary">
                                {{ __('sportiva.auth.sign_in_cta') }}
                            </a>
                        @endauth
                    </div>

                    @auth
                        <p class="text-xs sp-muted">
                            {{ __('sportiva.welcome.signed_in_as', [
                                'name' => auth()->user()->name,
                                'role' => __('sportiva.roles.' . auth()->user()->role),
                            ]) }}
                        </p>
                    @endauth
                </div>
            </div>

            {{-- Live Venue Board powered strictly by database records --}}
            <aside class="lg:col-span-5 sp-red-panel p-6 sm:p-8 flex flex-col justify-between gap-6" aria-labelledby="live-board-heading">
                <div class="space-y-1">
                    <h2 id="live-board-heading" class="sp-display text-2xl font-bold uppercase tracking-wide text-white">
                        {{ __('sportiva.welcome.board_heading') }}
                    </h2>
                    <p class="text-sm text-white/90">
                        {{ __('sportiva.welcome.board_sub') }}
                    </p>
                </div>

                <dl class="grid grid-cols-2 gap-3">
                    <div class="sp-red-tile p-4">
                        <dt class="text-xs font-medium text-white/85">{{ __('sportiva.welcome.board_facilities_label') }}</dt>
                        <dd class="sp-display mt-1.5 text-4xl font-extrabold tabular-nums text-white leading-none">
                            {{ $activeFacilityCount }}
                        </dd>
                    </div>
                    <div class="sp-red-tile p-4">
                        <dt class="text-xs font-medium text-white/85">{{ __('sportiva.welcome.board_categories_label') }}</dt>
                        <dd class="sp-display mt-1.5 text-4xl font-extrabold tabular-nums text-white leading-none">
                            {{ $categories->count() }}
                        </dd>
                    </div>
                    <div class="sp-red-tile p-4 col-span-2">
                        <dt class="text-xs font-medium text-white/85">{{ __('sportiva.welcome.board_lowest_rate_label') }}</dt>
                        <dd class="sp-display mt-1.5 text-3xl font-extrabold tabular-nums text-white leading-none">
                            @if ($lowestHourlyRate !== null)
                                Rp {{ number_format((int) $lowestHourlyRate, 0, ',', '.') }}
                                <span class="text-base font-semibold text-white/90">{{ __('sportiva.welcome.catalog_per_hour') }}</span>
                            @else
                                {{ __('sportiva.welcome.board_no_rate') }}
                            @endif
                        </dd>
                    </div>
                </dl>

                @if ($categories->isNotEmpty())
                    <ul class="flex flex-wrap gap-2 pt-1 border-t border-white/20">
                        @foreach ($categories as $category)
                            <li class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-white text-[#991B1B] text-xs font-bold">
                                <span>{{ $category->name }}</span>
                                <span class="tabular-nums opacity-80">({{ $category->facilities_count }})</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </aside>
        </section>

        {{-- Section 2: Real Facility Catalog (Featured Spotlight + Structured Court Roster) --}}
        <section class="space-y-5" aria-labelledby="catalog-heading">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b sp-divider pb-4">
                <div class="space-y-1">
                    <h2 id="catalog-heading" class="sp-display text-3xl font-extrabold uppercase text-[var(--ink-primary)]">
                        {{ __('sportiva.welcome.catalog_heading') }}
                    </h2>
                    <p class="text-sm sp-muted">
                        {{ __('sportiva.welcome.catalog_subtitle') }}
                    </p>
                </div>

                @auth
                    @if (auth()->user()->role === \App\Models\User::ROLE_CUSTOMER)
                        <a href="{{ route('customer.facilities.index') }}" class="sp-link text-sm shrink-0">
                            {{ __('sportiva.welcome.catalog_view_all') }}
                        </a>
                    @elseif (auth()->user()->role === \App\Models\User::ROLE_ADMIN)
                        <a href="{{ route('admin.facilities.index') }}" class="sp-link text-sm shrink-0">
                            {{ __('sportiva.dashboard.manage_facilities_cta') }}
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="sp-link text-sm shrink-0">
                        {{ __('sportiva.welcome.catalog_sign_in_to_check') }}
                    </a>
                @endauth
            </div>

            @if ($facilities->isEmpty())
                <div class="sp-card p-8 text-center" role="status">
                    <p class="text-sm sp-muted">{{ __('sportiva.welcome.catalog_empty') }}</p>
                </div>
            @else
                @php
                    $spotlight = $facilities->first();
                    $restFacilities = $facilities->slice(1);
                    $spotlightOpen = $spotlight->schedules->where('is_open', true);
                    $spotlightMinOpen = $spotlightOpen->min('open_time');
                    $spotlightMaxClose = $spotlightOpen->max('close_time');
                    $isCustomer = auth()->check() && auth()->user()->role === \App\Models\User::ROLE_CUSTOMER;
                @endphp

                {{-- Featured Court Spotlight with real area photography --}}
                <article class="sp-card-accent overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-stretch">
                    <div class="lg:col-span-5 bg-[var(--surface-subtle)] border-b lg:border-b-0 lg:border-r sp-divider">
                        @if ($spotlight->photoUrl())
                            <img
                                src="{{ $spotlight->photoUrl() }}"
                                alt="{{ $spotlight->name }} - {{ $spotlight->location }}"
                                width="640"
                                height="400"
                                fetchpriority="high"
                                class="w-full h-56 sm:h-64 lg:h-full object-cover"
                            >
                        @else
                            <div class="w-full h-56 sm:h-64 lg:h-full flex items-center justify-center text-xs sp-muted">
                                {{ __('facilities.hints.no_photo') }}
                            </div>
                        @endif
                    </div>

                    <div class="lg:col-span-4 p-6 flex flex-col justify-center space-y-2.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="sp-badge sp-badge-solid-red">{{ $spotlight->category?->name ?? '-' }}</span>
                            <span class="sp-badge">{{ $spotlight->location }}</span>
                            @if ($spotlight->capacity)
                                <span class="sp-badge">{{ __('sportiva.welcome.catalog_capacity', ['count' => $spotlight->capacity]) }}</span>
                            @endif
                        </div>

                        <h3 class="sp-display text-2xl sm:text-3xl font-extrabold text-[var(--ink-primary)]">
                            {{ $spotlight->name }}
                        </h3>

                        @if ($spotlight->description)
                            <p class="text-sm sp-muted leading-relaxed">
                                {{ $spotlight->description }}
                            </p>
                        @endif

                        @if ($spotlight->address)
                            <p class="text-xs sp-muted">{{ $spotlight->address }}</p>
                        @endif
                    </div>

                    <div class="lg:col-span-3 p-6 border-t lg:border-t-0 lg:border-l sp-divider flex flex-col justify-center gap-4 bg-[var(--surface-subtle)]/40">
                        <div>
                            <p class="text-xs font-semibold sp-muted">{{ __('sportiva.welcome.board_lowest_rate_label') }}</p>
                            <p class="sp-display text-3xl font-extrabold tabular-nums text-[var(--accent-link)]">
                                Rp {{ number_format((int) $spotlight->price_per_hour, 0, ',', '.') }}
                                <span class="font-sans text-xs font-medium sp-muted">{{ __('sportiva.welcome.catalog_per_hour') }}</span>
                            </p>
                            @if ($spotlightMinOpen && $spotlightMaxClose)
                                <p class="mt-1 text-xs sp-muted tabular-nums">
                                    {{ substr($spotlightMinOpen, 0, 5) }} - {{ substr($spotlightMaxClose, 0, 5) }} WIB
                                </p>
                            @endif
                        </div>

                        @if ($isCustomer)
                            <a href="{{ route('customer.facilities.show', $spotlight) }}" class="sp-btn sp-btn-primary w-full">
                                {{ __('sportiva.welcome.catalog_check_slots') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="sp-btn sp-btn-primary w-full">
                                {{ __('sportiva.welcome.catalog_sign_in_to_check') }}
                            </a>
                        @endif
                    </div>
                </article>

                {{-- Remaining Courts as Structured Roster Rows with Area Photos --}}
                @if ($restFacilities->isNotEmpty())
                    <div class="sp-card divide-y sp-divider">
                        @foreach ($restFacilities as $court)
                            @php
                                $openHours = $court->schedules->where('is_open', true);
                                $minOpen = $openHours->min('open_time');
                                $maxClose = $openHours->max('close_time');
                            @endphp
                            <div class="p-4 sm:px-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="flex flex-col sm:flex-row sm:items-center gap-4 min-w-0">
                                    @if ($court->photoUrl())
                                        <img
                                            src="{{ $court->photoUrl() }}"
                                            alt="{{ $court->name }} - {{ $court->location }}"
                                            width="240"
                                            height="160"
                                            loading="lazy"
                                            class="w-full sm:w-36 h-40 sm:h-24 rounded-md object-cover border sp-divider shrink-0"
                                        >
                                    @endif

                                    <div class="min-w-0 space-y-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="sp-badge sp-badge-accent">{{ $court->category?->name ?? '-' }}</span>
                                            <h3 class="text-base font-bold text-[var(--ink-primary)]">{{ $court->name }}</h3>
                                        </div>
                                        <p class="text-xs sp-muted">
                                            {{ $court->location }}
                                            @if ($minOpen && $maxClose)
                                                &middot; <span class="tabular-nums">{{ substr($minOpen, 0, 5) }} - {{ substr($maxClose, 0, 5) }} WIB</span>
                                            @endif
                                            @if ($court->capacity)
                                                &middot; {{ __('sportiva.welcome.catalog_capacity', ['count' => $court->capacity]) }}
                                            @endif
                                        </p>
                                        @if ($court->description)
                                            <p class="text-xs sp-muted line-clamp-1 max-w-xl">{{ $court->description }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between md:justify-end gap-4 shrink-0">
                                    <p class="text-base font-bold tabular-nums text-[var(--ink-primary)]">
                                        Rp {{ number_format((int) $court->price_per_hour, 0, ',', '.') }}
                                        <span class="text-xs font-normal sp-muted">{{ __('sportiva.welcome.catalog_per_hour') }}</span>
                                    </p>

                                    @if ($isCustomer)
                                        <a href="{{ route('customer.facilities.show', $court) }}" class="sp-btn sp-btn-secondary text-xs px-3.5">
                                            {{ __('sportiva.welcome.catalog_check_slots') }}
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" class="sp-btn sp-btn-secondary text-xs px-3.5">
                                            {{ __('sportiva.welcome.catalog_sign_in_to_check') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </section>

        {{-- Section 3: Asymmetric Split Module Matrix --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start" aria-labelledby="modules-heading">
            <div class="lg:col-span-4 space-y-2">
                <h2 id="modules-heading" class="sp-display text-3xl font-extrabold uppercase text-[var(--ink-primary)]">
                    {{ __('sportiva.welcome.modules_heading') }}
                </h2>
                <p class="text-sm sp-muted leading-relaxed">
                    {{ __('sportiva.welcome.modules_subtitle') }}
                </p>
            </div>

            <div class="lg:col-span-8 sp-card divide-y sp-divider">
                <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <h3 class="text-base font-bold">{{ __('sportiva.welcome.module_core_title') }}</h3>
                        <p class="text-sm sp-muted leading-relaxed">{{ __('sportiva.welcome.module_core_desc') }}</p>
                    </div>
                    <span class="sp-badge sp-badge-success self-start shrink-0">{{ __('sportiva.welcome.status_ready') }}</span>
                </div>

                <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <h3 class="text-base font-bold">{{ __('sportiva.welcome.module_facilities_title') }}</h3>
                        <p class="text-sm sp-muted leading-relaxed">{{ __('sportiva.welcome.module_facilities_desc') }}</p>
                    </div>
                    <span class="sp-badge sp-badge-success self-start shrink-0">{{ __('sportiva.welcome.status_ready') }}</span>
                </div>

                <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <h3 class="text-base font-bold">{{ __('sportiva.welcome.module_feedback_title') }}</h3>
                        <p class="text-sm sp-muted leading-relaxed">{{ __('sportiva.welcome.module_feedback_desc') }}</p>
                    </div>
                    <span class="sp-badge sp-badge-success self-start shrink-0">{{ __('sportiva.welcome.status_ready') }}</span>
                </div>

                <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <h3 class="text-base font-bold">{{ __('sportiva.welcome.module_booking_title') }}</h3>
                        <p class="text-sm sp-muted leading-relaxed">{{ __('sportiva.welcome.module_booking_desc') }}</p>
                    </div>
                    <span class="sp-badge self-start shrink-0">{{ __('sportiva.welcome.status_upcoming') }}</span>
                </div>
            </div>
        </section>

        {{-- Section 4: Focused Red-and-White Action Strip --}}
        <section class="sp-red-panel p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="space-y-1.5 max-w-2xl">
                <h2 class="sp-display text-2xl sm:text-3xl font-extrabold uppercase text-white">
                    {{ __('sportiva.welcome.closing_heading') }}
                </h2>
                <p class="text-sm text-white/90 leading-relaxed">
                    {{ __('sportiva.welcome.closing_body') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="sp-btn sp-btn-on-red px-5">
                        {{ __('sportiva.welcome.open_dashboard') }}
                    </a>
                @else
                    <a href="{{ route('register') }}" class="sp-btn sp-btn-on-red px-5">
                        {{ __('sportiva.auth.create_account_cta') }}
                    </a>
                @endauth
            </div>
        </section>
    </main>

    <footer class="border-t sp-divider bg-[var(--surface-card)] px-4 sm:px-6 py-4 text-xs sp-muted">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <span class="font-bold text-[var(--ink-primary)]">{{ __('sportiva.app_name') }}</span>
            <span>{{ __('sportiva.draft_notice') }}</span>
        </div>
    </footer>
</body>
</html>
