<x-app-layout :title="__('users.edit_title')">
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold">{{ __('users.edit_title') }}</h1>
                <p class="text-sm sp-muted">{{ __('users.edit_subtitle') }}</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="sp-btn sp-btn-secondary">
                {{ __('users.actions.back_to_list') }}
            </a>
        </div>
    </x-slot>

    <section class="sp-card p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6" novalidate>
            @csrf
            @method('PUT')

            @include('admin.users._form', ['user' => $user, 'roles' => $roles, 'isSelf' => $isSelf])

            <div class="pt-4 border-t sp-divider flex flex-wrap items-center gap-3">
                <button type="submit" class="sp-btn sp-btn-primary">
                    {{ __('users.actions.update_submit') }}
                </button>
                <a href="{{ route('admin.users.index') }}" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.actions.cancel') }}
                </a>
            </div>
        </form>
    </section>
</x-app-layout>
