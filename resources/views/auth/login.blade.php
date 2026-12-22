<x-guest-layout :title="__('sportiva.auth.login_title')">
    <div class="space-y-6">
        <div class="space-y-1.5">
            <h1 class="sp-display text-3xl font-extrabold uppercase text-[var(--ink-primary)]">{{ __('sportiva.auth.login_title') }}</h1>
            <p class="text-sm sp-muted">{{ __('sportiva.auth.login_subtitle') }}</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4" novalidate>
            @csrf

            <div>
                <label for="email" class="sp-label">{{ __('users.fields.email') }}</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="{{ __('users.placeholders.email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    @error('email') aria-describedby="email-error" @enderror
                    class="sp-input"
                >
                @error('email')
                    <p id="email-error" class="sp-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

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

            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                <label for="remember_me" class="inline-flex items-center gap-2 text-sm min-h-[44px]">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="h-4 w-4 rounded border-[var(--border-control)] text-[var(--accent)] focus:ring-[var(--accent)]"
                    >
                    <span>{{ __('sportiva.auth.remember_me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm sp-link">
                        {{ __('sportiva.auth.forgot_password') }}
                    </a>
                @endif
            </div>

            <button type="submit" class="sp-btn sp-btn-primary w-full">
                {{ __('sportiva.auth.sign_in_cta') }}
            </button>
        </form>

        @if (Route::has('register'))
            <p class="text-sm sp-muted text-center pt-2 border-t sp-divider">
                {{ __('sportiva.auth.no_account') }}
                <a href="{{ route('register') }}" class="sp-link">{{ __('sportiva.auth.create_account_cta') }}</a>
            </p>
        @endif
    </div>
</x-guest-layout>
