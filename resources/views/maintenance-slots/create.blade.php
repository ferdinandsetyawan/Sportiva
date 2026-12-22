<x-app-layout :title="__('schedules.maintenance.create_title')">
    <x-slot name="header">
        <div class="space-y-1">
            <h1 class="text-2xl font-bold">{{ __('schedules.maintenance.create_title') }}</h1>
            <p class="text-sm sp-muted">{{ __('schedules.maintenance.create_subtitle') }}</p>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('maintenance-slots.store') }}" class="sp-card p-6 space-y-6">
            @csrf

            @include('maintenance-slots._form')

            <div class="pt-2 border-t sp-divider flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('maintenance-slots.index') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.actions.cancel') }}
                </a>
                <button type="submit" class="sp-btn sp-btn-primary">
                    {{ __('schedules.maintenance.actions.create_submit') }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
