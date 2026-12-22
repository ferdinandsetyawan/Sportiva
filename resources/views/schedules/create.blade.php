<x-app-layout :title="__('schedules.create_title')">
    <x-slot name="header">
        <div class="space-y-1">
            <h1 class="text-2xl font-bold">{{ __('schedules.create_title') }}</h1>
            <p class="text-sm sp-muted">{{ __('schedules.create_subtitle') }}</p>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <form method="POST" action="{{ route('schedules.store') }}" class="sp-card p-6 space-y-6">
            @csrf

            @include('schedules._form')

            <div class="pt-2 border-t sp-divider flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('schedules.index') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.actions.cancel') }}
                </a>
                <button type="submit" class="sp-btn sp-btn-primary">
                    {{ __('schedules.actions.create_submit') }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
