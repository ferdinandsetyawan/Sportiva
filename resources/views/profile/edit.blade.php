<x-app-layout :title="__('sportiva.profile.title')">
    <x-slot name="header">
        <div class="space-y-1">
            <h1 class="text-2xl font-bold">{{ __('sportiva.profile.title') }}</h1>
            <p class="text-sm sp-muted">{{ __('sportiva.profile.subtitle') }}</p>
        </div>
    </x-slot>

    <div class="space-y-6 max-w-2xl">
        <section class="sp-card p-6">
            @include('profile.partials.update-profile-information-form')
        </section>

        <section class="sp-card p-6">
            @include('profile.partials.update-password-form')
        </section>

        <section class="sp-card p-6">
            @include('profile.partials.delete-user-form')
        </section>
    </div>
</x-app-layout>
