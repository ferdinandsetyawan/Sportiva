<x-app-layout :title="__('sportiva.dashboard.customer_title')">
    <x-slot name="header">
        <div class="space-y-1">
            <h1 class="text-2xl font-bold">{{ __('sportiva.dashboard.customer_title') }}</h1>
            <p class="text-sm sp-muted">{{ __('sportiva.dashboard.customer_subtitle') }}</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="sp-card p-5 space-y-4" aria-labelledby="customer-account-heading">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 id="customer-account-heading" class="text-base font-bold">
                    {{ __('sportiva.dashboard.account_summary_title') }}
                </h2>
                <a href="{{ route('profile.edit') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.dashboard.edit_profile_cta') }}
                </a>
            </div>
            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div class="sp-subtle-box p-4">
                    <dt class="text-xs font-semibold sp-muted">{{ __('users.fields.name') }}</dt>
                    <dd class="mt-1 font-semibold">{{ $user->name }}</dd>
                </div>
                <div class="sp-subtle-box p-4">
                    <dt class="text-xs font-semibold sp-muted">{{ __('users.fields.email') }}</dt>
                    <dd class="mt-1 font-semibold break-all">{{ $user->email }}</dd>
                </div>
                <div class="sp-subtle-box p-4">
                    <dt class="text-xs font-semibold sp-muted">{{ __('users.fields.phone') }}</dt>
                    <dd class="mt-1 font-semibold">{{ $user->phone ?: __('users.hints.phone_empty') }}</dd>
                </div>
            </dl>
        </section>

        <section class="sp-card p-5 space-y-3" aria-labelledby="customer-upcoming-heading">
            <h2 id="customer-upcoming-heading" class="text-base font-bold">
                {{ __('sportiva.dashboard.upcoming_modules_title') }}
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                @foreach (['facilities', 'bookings', 'feedback'] as $moduleKey)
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
