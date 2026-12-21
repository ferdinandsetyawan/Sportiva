<x-app-layout :title="__('users.create_title')">
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold">{{ __('users.create_title') }}</h1>
                <p class="text-sm sp-muted">{{ __('users.create_subtitle') }}</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="sp-btn sp-btn-secondary">
                {{ __('users.actions.back_to_list') }}
            </a>
        </div>
    </x-slot>

    <section class="sp-card p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6" novalidate>
            @csrf

            @include('admin.users._form', ['roles' => $roles])

            <div class="pt-4 border-t sp-divider flex flex-wrap items-center gap-3">
                <button type="submit" class="sp-btn sp-btn-primary">
                    {{ __('users.actions.create_submit') }}
                </button>
                <a href="{{ route('admin.users.index') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.actions.cancel') }}
                </a>
            </div>
        </form>
    </section>
</x-app-layout>
