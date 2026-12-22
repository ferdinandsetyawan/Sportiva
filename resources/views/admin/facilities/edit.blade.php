<x-app-layout :title="__('facilities.edit_title')">
    <x-slot name="header">
        <div class="space-y-1">
            <h1 class="text-2xl font-bold">{{ __('facilities.edit_title') }}</h1>
            <p class="text-sm sp-muted">{{ __('facilities.edit_subtitle') }}</p>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <form
            method="POST"
            action="{{ route('admin.facilities.update', $facility) }}"
            enctype="multipart/form-data"
            class="sp-card p-6 space-y-6"
        >
            @csrf
            @method('PUT')

            @include('admin.facilities._form', ['facility' => $facility])

            <div class="pt-2 border-t sp-divider flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('admin.facilities.index') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.actions.cancel') }}
                </a>
                <button type="submit" class="sp-btn sp-btn-primary">
                    {{ __('facilities.actions.update_submit') }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
