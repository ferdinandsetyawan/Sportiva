<x-app-layout :title="__($module['title_key'])">
    <x-slot name="header">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-bold">{{ __($module['title_key']) }}</h1>
            <span class="sp-badge">{{ __('sportiva.coming_soon') }}</span>
        </div>
    </x-slot>

    <section class="sp-card p-6 sm:p-8 max-w-2xl space-y-5">
        <div class="space-y-2">
            <h2 class="text-lg font-semibold">{{ __('sportiva.modules.status_heading') }}</h2>
            <p class="text-sm sp-muted leading-relaxed">
                {{ __($module['summary_key']) }}
            </p>
        </div>

        <dl class="sp-subtle-box p-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-xs font-semibold sp-muted">{{ __('sportiva.modules.owner_label') }}</dt>
                <dd class="mt-1 font-semibold">{{ $module['owner'] }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold sp-muted">{{ __('sportiva.modules.role_access_label') }}</dt>
                <dd class="mt-1 flex flex-wrap gap-1.5">
                    @foreach ($module['roles'] as $allowedRole)
                        <x-role-badge :role="$allowedRole" />
                    @endforeach
                </dd>
            </div>
        </dl>

        <div>
            <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="sp-btn sp-btn-secondary">
                {{ __('sportiva.modules.back_to_dashboard') }}
            </a>
        </div>
    </section>
</x-app-layout>
