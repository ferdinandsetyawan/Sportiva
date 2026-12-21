<x-app-layout :title="__('sportiva.dashboard.admin_title')">
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold">{{ __('sportiva.dashboard.admin_title') }}</h1>
                <p class="text-sm sp-muted">{{ __('sportiva.dashboard.admin_subtitle') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.users.index') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.dashboard.manage_users_cta') }}
                </a>
                <a href="{{ route('admin.users.create') }}" class="sp-btn sp-btn-primary">
                    {{ __('sportiva.dashboard.add_user_cta') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="sp-card p-5" aria-label="{{ __('sportiva.dashboard.admin_title') }}">
            <dl class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <div class="sp-subtle-box p-4">
                    <dt class="text-xs font-semibold sp-muted">{{ __('sportiva.dashboard.stats.total_active') }}</dt>
                    <dd class="mt-2 text-2xl font-bold tabular-nums">{{ $stats['total_active'] }}</dd>
                </div>
                <div class="sp-subtle-box p-4">
                    <dt class="text-xs font-semibold sp-muted">{{ __('sportiva.dashboard.stats.admins') }}</dt>
                    <dd class="mt-2 text-2xl font-bold tabular-nums">{{ $stats['admins'] }}</dd>
                </div>
                <div class="sp-subtle-box p-4">
                    <dt class="text-xs font-semibold sp-muted">{{ __('sportiva.dashboard.stats.staff') }}</dt>
                    <dd class="mt-2 text-2xl font-bold tabular-nums">{{ $stats['staff'] }}</dd>
                </div>
                <div class="sp-subtle-box p-4">
                    <dt class="text-xs font-semibold sp-muted">{{ __('sportiva.dashboard.stats.customers') }}</dt>
                    <dd class="mt-2 text-2xl font-bold tabular-nums">{{ $stats['customers'] }}</dd>
                </div>
                <div class="sp-subtle-box p-4 col-span-2 sm:col-span-1">
                    <dt class="text-xs font-semibold sp-muted">{{ __('sportiva.dashboard.stats.archived') }}</dt>
                    <dd class="mt-2 text-2xl font-bold tabular-nums">{{ $stats['archived'] }}</dd>
                </div>
            </dl>
        </section>

        <section class="sp-card overflow-hidden" aria-labelledby="recent-users-heading">
            <div class="px-5 py-4 border-b sp-divider flex flex-wrap items-center justify-between gap-3">
                <h2 id="recent-users-heading" class="text-base font-bold">
                    {{ __('sportiva.dashboard.recent_users_title') }}
                </h2>
                <a href="{{ route('admin.users.index') }}" class="text-sm sp-link">
                    {{ __('sportiva.dashboard.manage_users_cta') }}
                </a>
            </div>

            @if ($recentUsers->isEmpty())
                <div class="p-6 text-sm sp-muted">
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

        <section class="sp-card p-5 space-y-3" aria-labelledby="admin-upcoming-heading">
            <h2 id="admin-upcoming-heading" class="text-base font-bold">
                {{ __('sportiva.dashboard.upcoming_modules_title') }}
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach (['facilities', 'schedules', 'bookings', 'feedback'] as $moduleKey)
                    @php $mod = config('sportiva_nav.modules.' . $moduleKey); @endphp
                    <div class="sp-subtle-box p-4 flex flex-col justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="text-sm font-semibold">{{ __($mod['title_key']) }}</h3>
                                <span class="sp-badge">{{ __('sportiva.coming_soon') }}</span>
                            </div>
                            <p class="text-xs sp-muted">{{ __($mod['summary_key']) }}</p>
                        </div>
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="sp-muted">{{ __('sportiva.modules.owner_label') }}: {{ $mod['owner'] }}</span>
                            <a href="{{ route('modules.show', ['module' => $moduleKey]) }}" class="sp-link">
                                {{ __('sportiva.dashboard.open_module_status') }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-app-layout>
