<x-app-layout :title="__('sportiva.dashboard.admin_title')">
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1">
                <h1 class="sp-display text-3xl sm:text-4xl font-extrabold uppercase text-[var(--ink-primary)]">
                    {{ __('sportiva.dashboard.admin_title') }}
                </h1>
                <p class="text-sm sp-muted">{{ __('sportiva.dashboard.admin_subtitle') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.facilities.index') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.dashboard.manage_facilities_cta') }}
                </a>
                <a href="{{ route('admin.users.create') }}" class="sp-btn sp-btn-primary">
                    {{ __('sportiva.dashboard.add_user_cta') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Asymmetric Red-and-White KPI Strip (1 primary crimson focal card + 3 operational stat cards) --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-4" aria-label="{{ __('sportiva.dashboard.admin_title') }}">
            <div class="lg:col-span-5 sp-red-panel p-5 flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold text-white/85">{{ __('sportiva.dashboard.stats.total_active') }}</p>
                        <p class="sp-display text-5xl font-extrabold tabular-nums text-white leading-none mt-1.5">
                            {{ $stats['total_active'] }}
                        </p>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="sp-btn sp-btn-on-red text-xs px-3 min-h-[38px]">
                        {{ __('sportiva.dashboard.manage_users_cta') }}
                    </a>
                </div>

                <dl class="grid grid-cols-2 gap-2 pt-3 border-t border-white/20 text-xs">
                    <div class="sp-red-tile px-3 py-2">
                        <dt class="text-white/80">{{ __('sportiva.dashboard.stats.admins') }}</dt>
                        <dd class="font-bold text-base tabular-nums text-white">{{ $stats['admins'] }}</dd>
                    </div>
                    <div class="sp-red-tile px-3 py-2">
                        <dt class="text-white/80">{{ __('sportiva.dashboard.stats.staff') }}</dt>
                        <dd class="font-bold text-base tabular-nums text-white">{{ $stats['staff'] }}</dd>
                    </div>
                    <div class="sp-red-tile px-3 py-2">
                        <dt class="text-white/80">{{ __('sportiva.dashboard.stats.customers') }}</dt>
                        <dd class="font-bold text-base tabular-nums text-white">{{ $stats['customers'] }}</dd>
                    </div>
                    <div class="sp-red-tile px-3 py-2">
                        <dt class="text-white/80">{{ __('sportiva.dashboard.stats.archived') }}</dt>
                        <dd class="font-bold text-base tabular-nums text-white">{{ $stats['archived'] }}</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="{{ route('admin.facilities.index') }}" class="sp-card-interactive border-t-[3px] border-t-[var(--accent)] p-5 flex flex-col justify-between gap-3 no-underline">
                    <p class="text-xs font-semibold sp-muted">{{ __('sportiva.dashboard.stats.active_facilities') }}</p>
                    <p class="sp-display text-4xl font-extrabold tabular-nums text-[var(--ink-primary)] leading-none">
                        {{ $stats['active_facilities'] }}
                    </p>
                    <span class="text-xs font-semibold text-[var(--accent-link)]">
                        {{ __('sportiva.dashboard.manage_facilities_cta') }}
                    </span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="sp-card-interactive border-t-[3px] border-t-[var(--border-control)] p-5 flex flex-col justify-between gap-3 no-underline">
                    <p class="text-xs font-semibold sp-muted">{{ __('sportiva.dashboard.stats.active_categories') }}</p>
                    <p class="sp-display text-4xl font-extrabold tabular-nums text-[var(--ink-primary)] leading-none">
                        {{ $stats['active_categories'] }}
                    </p>
                    <span class="text-xs font-semibold text-[var(--accent-link)]">
                        {{ __('sportiva.nav.facilities') }}
                    </span>
                </a>

                <a href="{{ route('admin.feedbacks.index') }}" class="sp-card-interactive border-t-[3px] border-t-[var(--accent)] p-5 flex flex-col justify-between gap-3 no-underline">
                    <p class="text-xs font-semibold sp-muted">{{ __('sportiva.dashboard.stats.pending_feedback') }}</p>
                    <p class="sp-display text-4xl font-extrabold tabular-nums text-[var(--ink-primary)] leading-none">
                        {{ $stats['pending_feedback'] }}
                    </p>
                    <span class="text-xs font-semibold text-[var(--accent-link)]">
                        {{ __('sportiva.dashboard.moderate_feedback_cta') }}
                    </span>
                </a>
            </div>
        </section>

        {{-- Lower Asymmetric Grid: Recent Users + Live Module Directory --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <section class="lg:col-span-7 sp-card overflow-hidden" aria-labelledby="recent-users-heading">
                <div class="px-5 py-4 border-b sp-divider flex flex-wrap items-center justify-between gap-3">
                    <h2 id="recent-users-heading" class="sp-display text-xl font-bold uppercase">
                        {{ __('sportiva.dashboard.recent_users_title') }}
                    </h2>
                    <a href="{{ route('admin.users.index') }}" class="text-sm sp-link">
                        {{ __('sportiva.dashboard.manage_users_cta') }}
                    </a>
                </div>

                @if ($recentUsers->isEmpty())
                    <div class="p-6 text-sm sp-muted" role="status">
                        {{ __('sportiva.dashboard.no_users_yet') }}
                    </div>
                @else
                    <div class="divide-y sp-divider">
                        @foreach ($recentUsers as $item)
                            <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-semibold text-sm truncate">{{ $item->name }}</p>
                                    <p class="text-xs sp-muted truncate">
                                        {{ $item->email }}
                                        @if ($item->phone)
                                            &middot; {{ $item->phone }}
                                        @endif
                                    </p>
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    <x-role-badge :role="$item->role" />
                                    <a href="{{ route('admin.users.edit', $item) }}" class="text-sm sp-link">
                                        {{ __('users.actions.edit') }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="lg:col-span-5 sp-card overflow-hidden" aria-labelledby="admin-modules-heading">
                <div class="px-5 py-4 border-b sp-divider">
                    <h2 id="admin-modules-heading" class="sp-display text-xl font-bold uppercase">
                        {{ __('sportiva.dashboard.modules_panel_title') }}
                    </h2>
                </div>

                @php
                    $adminModules = [
                        ['key' => 'facilities', 'route' => route('admin.facilities.index'), 'ready' => true],
                        ['key' => 'schedules', 'route' => route('schedules.index'), 'ready' => true],
                        ['key' => 'feedback', 'route' => route('admin.feedbacks.index'), 'ready' => true],
                        ['key' => 'bookings', 'route' => route('modules.show', ['module' => 'bookings']), 'ready' => false],
                    ];
                @endphp

                <div class="divide-y sp-divider">
                    @foreach ($adminModules as $entry)
                        @php $mod = config('sportiva_nav.modules.' . $entry['key']); @endphp
                        <div class="p-4 flex flex-col gap-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="text-sm font-bold">{{ __($mod['title_key']) }}</h3>
                                <span class="sp-badge {{ $entry['ready'] ? 'sp-badge-success' : '' }}">
                                    {{ $entry['ready'] ? __('sportiva.welcome.status_ready') : __('sportiva.coming_soon') }}
                                </span>
                            </div>
                            <p class="text-xs sp-muted leading-relaxed">{{ __($mod['summary_key']) }}</p>
                            <div class="flex items-center justify-between gap-2 text-xs pt-1">
                                <span class="sp-muted">{{ __('sportiva.modules.owner_label') }}: {{ $mod['owner'] }}</span>
                                <a href="{{ $entry['route'] }}" class="sp-link">
                                    {{ $entry['ready'] ? __('sportiva.dashboard.open_module_cta') : __('sportiva.dashboard.open_module_status') }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
