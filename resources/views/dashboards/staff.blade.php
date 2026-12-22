<x-app-layout :title="__('sportiva.dashboard.staff_title')">
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1">
                <h1 class="sp-display text-3xl sm:text-4xl font-extrabold uppercase text-[var(--ink-primary)]">
                    {{ __('sportiva.dashboard.staff_title') }}
                </h1>
                <p class="text-sm sp-muted">{{ __('sportiva.dashboard.staff_subtitle') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('maintenance-slots.index') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.dashboard.manage_maintenance_cta') }}
                </a>
                <a href="{{ route('schedules.index') }}" class="sp-btn sp-btn-primary">
                    {{ __('sportiva.dashboard.manage_schedules_cta') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Operational Live Stats --}}
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-4" aria-label="{{ __('sportiva.dashboard.staff_title') }}">
            <div class="sp-red-panel p-5 flex flex-col justify-between gap-2">
                <p class="text-xs font-semibold text-white/85">{{ __('sportiva.dashboard.stats.active_facilities') }}</p>
                <p class="sp-display text-4xl font-extrabold tabular-nums text-white leading-none">
                    {{ $opsStats['active_facilities'] }}
                </p>
            </div>

            <a href="{{ route('schedules.index') }}" class="sp-card-interactive border-t-[3px] border-t-[var(--accent)] p-5 flex flex-col justify-between gap-2 no-underline">
                <p class="text-xs font-semibold sp-muted">{{ __('sportiva.dashboard.stats.open_schedules') }}</p>
                <p class="sp-display text-4xl font-extrabold tabular-nums text-[var(--ink-primary)] leading-none">
                    {{ $opsStats['open_schedules'] }}
                </p>
                <span class="text-xs font-semibold text-[var(--accent-link)]">
                    {{ __('sportiva.dashboard.manage_schedules_cta') }}
                </span>
            </a>

            <a href="{{ route('maintenance-slots.index') }}" class="sp-card-interactive border-t-[3px] border-t-[var(--border-control)] p-5 flex flex-col justify-between gap-2 no-underline">
                <p class="text-xs font-semibold sp-muted">{{ __('sportiva.dashboard.stats.upcoming_maintenance') }}</p>
                <p class="sp-display text-4xl font-extrabold tabular-nums text-[var(--ink-primary)] leading-none">
                    {{ $opsStats['upcoming_maintenance'] }}
                </p>
                <span class="text-xs font-semibold text-[var(--accent-link)]">
                    {{ __('sportiva.dashboard.manage_maintenance_cta') }}
                </span>
            </a>
        </section>

        {{-- Asymmetric Operational Workspace --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <section class="lg:col-span-7 sp-card overflow-hidden" aria-labelledby="staff-maintenance-heading">
                <div class="px-5 py-4 border-b sp-divider flex flex-wrap items-center justify-between gap-3">
                    <h2 id="staff-maintenance-heading" class="sp-display text-xl font-bold uppercase">
                        {{ __('sportiva.dashboard.upcoming_maintenance_title') }}
                    </h2>
                    <a href="{{ route('maintenance-slots.index') }}" class="text-sm sp-link">
                        {{ __('sportiva.dashboard.manage_maintenance_cta') }}
                    </a>
                </div>

                @if ($upcomingMaintenance->isEmpty())
                    <div class="p-6 text-sm sp-muted" role="status">
                        {{ __('sportiva.dashboard.upcoming_maintenance_empty') }}
                    </div>
                @else
                    <div class="divide-y sp-divider">
                        @foreach ($upcomingMaintenance as $slot)
                            <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-semibold text-sm truncate">{{ $slot->facility?->name ?? '-' }}</p>
                                    @if ($slot->reason)
                                        <p class="text-xs sp-muted truncate">{{ $slot->reason }}</p>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2 shrink-0 text-xs tabular-nums">
                                    <span class="sp-badge">{{ $slot->maintenance_date?->format('d M Y') }}</span>
                                    <span class="sp-badge sp-badge-danger">
                                        {{ $slot->formatTime($slot->start_time) }} - {{ $slot->formatTime($slot->end_time) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <div class="lg:col-span-5 space-y-5">
                <section class="sp-card p-5 space-y-4" aria-labelledby="staff-account-heading">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 id="staff-account-heading" class="sp-display text-xl font-bold uppercase">
                            {{ __('sportiva.dashboard.account_summary_title') }}
                        </h2>
                        <a href="{{ route('profile.edit') }}" class="text-sm sp-link">
                            {{ __('sportiva.dashboard.edit_profile_cta') }}
                        </a>
                    </div>
                    <dl class="space-y-3 text-sm">
                        <div class="sp-subtle-box p-3">
                            <dt class="text-xs font-semibold sp-muted">{{ __('users.fields.name') }}</dt>
                            <dd class="mt-0.5 font-semibold">{{ $user->name }}</dd>
                        </div>
                        <div class="sp-subtle-box p-3">
                            <dt class="text-xs font-semibold sp-muted">{{ __('users.fields.email') }}</dt>
                            <dd class="mt-0.5 font-semibold break-all">{{ $user->email }}</dd>
                        </div>
                        <div class="sp-subtle-box p-3 flex items-center justify-between gap-2">
                            <dt class="text-xs font-semibold sp-muted">{{ __('users.fields.role') }}</dt>
                            <dd><x-role-badge :role="$user->role" /></dd>
                        </div>
                    </dl>
                </section>

                @php $checkInMod = config('sportiva_nav.modules.check-in'); @endphp
                <section class="sp-card p-5 space-y-2.5" aria-labelledby="staff-checkin-heading">
                    <div class="flex items-center justify-between gap-2">
                        <h2 id="staff-checkin-heading" class="text-sm font-bold">{{ __($checkInMod['title_key']) }}</h2>
                        <span class="sp-badge">{{ __('sportiva.coming_soon') }}</span>
                    </div>
                    <p class="text-xs sp-muted leading-relaxed">{{ __($checkInMod['summary_key']) }}</p>
                    <div class="flex items-center justify-between gap-2 text-xs pt-1">
                        <span class="sp-muted">{{ __('sportiva.modules.owner_label') }}: {{ $checkInMod['owner'] }}</span>
                        <a href="{{ route('modules.show', ['module' => 'check-in']) }}" class="sp-link">
                            {{ __('sportiva.dashboard.open_module_status') }}
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
