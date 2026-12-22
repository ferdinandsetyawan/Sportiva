<x-app-layout :title="__('sportiva.dashboard.customer_title')">
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1">
                <h1 class="sp-display text-3xl sm:text-4xl font-extrabold uppercase text-[var(--ink-primary)]">
                    {{ __('sportiva.dashboard.customer_title') }}
                </h1>
                <p class="text-sm sp-muted">{{ __('sportiva.dashboard.customer_subtitle') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('customer.feedbacks.create') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.dashboard.write_feedback_cta') }}
                </a>
                <a href="{{ route('customer.facilities.index') }}" class="sp-btn sp-btn-primary">
                    {{ __('sportiva.dashboard.browse_facilities_cta') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Red-and-White Focal Overview Banner --}}
        <section class="sp-red-panel p-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-xl">
                <p class="text-xs font-semibold text-white/85">{{ $user->name }}</p>
                <h2 class="sp-display text-2xl sm:text-3xl font-extrabold uppercase text-white leading-tight">
                    {{ __('sportiva.welcome.closing_heading') }}
                </h2>
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="{{ route('customer.facilities.index') }}" class="sp-btn sp-btn-on-red px-5">
                        {{ __('sportiva.dashboard.browse_facilities_cta') }}
                    </a>
                    <a href="{{ route('customer.feedbacks.index') }}" class="sp-btn border border-white/40 text-white hover:bg-white/10">
                        {{ __('sportiva.dashboard.view_feedback_cta') }}
                    </a>
                </div>
            </div>

            <dl class="grid grid-cols-2 gap-3 shrink-0 min-w-[230px]">
                <div class="sp-red-tile p-4">
                    <dt class="text-xs text-white/85">{{ __('sportiva.dashboard.stats.active_facilities') }}</dt>
                    <dd class="sp-display text-4xl font-extrabold tabular-nums text-white leading-none mt-1">
                        {{ $activeFacilityCount }}
                    </dd>
                </div>
                <div class="sp-red-tile p-4">
                    <dt class="text-xs text-white/85">{{ __('sportiva.dashboard.stats.my_feedbacks') }}</dt>
                    <dd class="sp-display text-4xl font-extrabold tabular-nums text-white leading-none mt-1">
                        {{ $myFeedbackCount }}
                    </dd>
                </div>
            </dl>
        </section>

        {{-- Asymmetric Lower Workspace: Real Active Courts + Account & Booking Status --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <section class="lg:col-span-8 sp-card overflow-hidden" aria-labelledby="customer-courts-heading">
                <div class="px-5 py-4 border-b sp-divider flex flex-wrap items-center justify-between gap-3">
                    <h2 id="customer-courts-heading" class="sp-display text-xl font-bold uppercase">
                        {{ __('sportiva.dashboard.featured_courts_title') }}
                    </h2>
                    <a href="{{ route('customer.facilities.index') }}" class="text-sm sp-link">
                        {{ __('sportiva.welcome.catalog_view_all') }}
                    </a>
                </div>

                @if ($featuredFacilities->isEmpty())
                    <div class="p-6 text-sm sp-muted" role="status">
                        {{ __('sportiva.dashboard.featured_courts_empty') }}
                    </div>
                @else
                    <div class="divide-y sp-divider">
                        @foreach ($featuredFacilities as $court)
                            @php
                                $openHours = $court->schedules->where('is_open', true);
                                $minOpen = $openHours->min('open_time');
                                $maxClose = $openHours->max('close_time');
                            @endphp
                            <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    @if ($court->photoUrl())
                                        <img
                                            src="{{ $court->photoUrl() }}"
                                            alt="{{ $court->name }} - {{ $court->location }}"
                                            width="192"
                                            height="128"
                                            loading="lazy"
                                            class="w-20 h-14 rounded object-cover border sp-divider shrink-0"
                                        >
                                    @endif
                                    <div class="min-w-0 space-y-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="sp-badge sp-badge-accent">{{ $court->category?->name ?? '-' }}</span>
                                            <h3 class="font-bold text-sm text-[var(--ink-primary)] truncate">{{ $court->name }}</h3>
                                        </div>
                                        <p class="text-xs sp-muted">
                                            {{ $court->location }}
                                            @if ($minOpen && $maxClose)
                                                &middot; <span class="tabular-nums">{{ substr($minOpen, 0, 5) }} - {{ substr($maxClose, 0, 5) }} WIB</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0">
                                    <span class="text-sm font-bold tabular-nums">
                                        Rp {{ number_format((int) $court->price_per_hour, 0, ',', '.') }}
                                    </span>
                                    <a href="{{ route('customer.facilities.show', $court) }}" class="sp-btn sp-btn-primary text-xs px-3.5 min-h-[40px]">
                                        {{ __('sportiva.welcome.catalog_check_slots') }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <div class="lg:col-span-4 space-y-5">
                <section class="sp-card p-5 space-y-4" aria-labelledby="customer-account-heading">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 id="customer-account-heading" class="sp-display text-xl font-bold uppercase">
                            {{ __('sportiva.dashboard.account_summary_title') }}
                        </h2>
                        <a href="{{ route('profile.edit') }}" class="text-sm sp-link">
                            {{ __('sportiva.dashboard.edit_profile_cta') }}
                        </a>
                    </div>
                    <dl class="space-y-2.5 text-sm">
                        <div class="sp-subtle-box p-3">
                            <dt class="text-xs font-semibold sp-muted">{{ __('users.fields.name') }}</dt>
                            <dd class="mt-0.5 font-semibold">{{ $user->name }}</dd>
                        </div>
                        <div class="sp-subtle-box p-3">
                            <dt class="text-xs font-semibold sp-muted">{{ __('users.fields.email') }}</dt>
                            <dd class="mt-0.5 font-semibold break-all">{{ $user->email }}</dd>
                        </div>
                        <div class="sp-subtle-box p-3">
                            <dt class="text-xs font-semibold sp-muted">{{ __('users.fields.phone') }}</dt>
                            <dd class="mt-0.5 font-semibold">{{ $user->phone ?: __('users.hints.phone_empty') }}</dd>
                        </div>
                    </dl>
                </section>

                @php $bookingMod = config('sportiva_nav.modules.bookings'); @endphp
                <section class="sp-card p-5 space-y-2.5" aria-labelledby="customer-booking-heading">
                    <div class="flex items-center justify-between gap-2">
                        <h2 id="customer-booking-heading" class="text-sm font-bold">{{ __($bookingMod['title_key']) }}</h2>
                        <span class="sp-badge">{{ __('sportiva.coming_soon') }}</span>
                    </div>
                    <p class="text-xs sp-muted leading-relaxed">{{ __($bookingMod['summary_key']) }}</p>
                    <div class="flex items-center justify-between gap-2 text-xs pt-1">
                        <span class="sp-muted">{{ __('sportiva.modules.owner_label') }}: {{ $bookingMod['owner'] }}</span>
                        <a href="{{ route('modules.show', ['module' => 'bookings']) }}" class="sp-link">
                            {{ __('sportiva.dashboard.open_module_status') }}
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
