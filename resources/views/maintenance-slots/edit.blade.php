<x-app-layout :title="__('schedules.maintenance.edit_title')">
    <x-slot name="header">
        <div class="space-y-1">
            <h1 class="text-2xl font-bold">{{ __('schedules.maintenance.edit_title') }}</h1>
            <p class="text-sm sp-muted">{{ __('schedules.maintenance.edit_subtitle') }}</p>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('maintenance-slots.update', $maintenanceSlot) }}" class="sp-card p-6 space-y-6">
            @csrf
            @method('PUT')

            @include('maintenance-slots._form', ['maintenanceSlot' => $maintenanceSlot])

            <div class="pt-2 border-t sp-divider flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('maintenance-slots.index') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.actions.cancel') }}
                </a>
                <button type="submit" class="sp-btn sp-btn-primary">
                    {{ __('schedules.maintenance.actions.update_submit') }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
