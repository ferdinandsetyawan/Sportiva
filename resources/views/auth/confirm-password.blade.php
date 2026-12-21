<x-guest-layout :title="__('sportiva.auth.confirm_password_title')">
    <div class="space-y-6">
        <div class="space-y-1.5">
            <h1 class="text-xl font-bold">{{ __('sportiva.auth.confirm_password_title') }}</h1>
            <p class="text-sm sp-muted">{{ __('sportiva.auth.confirm_password_subtitle') }}</p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4" novalidate>
            @csrf

            <div>
                <label for="password" class="sp-label">{{ __('users.fields.password') }}</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                    @error('password') aria-describedby="password-error" @enderror
                    class="sp-input"
                >
                @error('password')
                    <p id="password-error" class="sp-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="sp-btn sp-btn-primary w-full">
                {{ __('sportiva.auth.confirm_cta') }}
            </button>
        </form>
    </div>
</x-guest-layout>
