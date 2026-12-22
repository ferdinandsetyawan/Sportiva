<x-app-layout :title="__('facilities.categories.edit_title')">
    <x-slot name="header">
        <div class="space-y-1">
            <h1 class="text-2xl font-bold">{{ __('facilities.categories.edit_title') }}</h1>
            <p class="text-sm sp-muted">{{ __('facilities.categories.edit_subtitle') }}</p>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="sp-card p-6 space-y-6">
            @csrf
            @method('PUT')

            @include('admin.categories._form', ['category' => $category])

            <div class="pt-2 border-t sp-divider flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.actions.cancel') }}
                </a>
                <button type="submit" class="sp-btn sp-btn-primary">
                    {{ __('facilities.categories.actions.update_submit') }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
