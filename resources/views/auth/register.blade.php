<x-guest-layout :title="__('sportiva.auth.register_title')">
    <div class="space-y-6">
        <div class="space-y-1.5">
            <h1 class="sp-display text-3xl font-extrabold uppercase text-[var(--ink-primary)]">{{ __('sportiva.auth.register_title') }}</h1>
            <p class="text-sm sp-muted">{{ __('sportiva.auth.register_subtitle') }}</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4" novalidate>
            @csrf

            <div>
                <label for="name" class="sp-label">{{ __('users.fields.name') }}</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="{{ __('users.placeholders.name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                    @error('name') aria-describedby="name-error" @enderror
                    class="sp-input"
                >
                @error('name')
                    <p id="name-error" class="sp-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="sp-label">{{ __('users.fields.email') }}</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="{{ __('users.placeholders.email') }}"
                    required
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
                <label for="phone" class="sp-label">{{ __('users.fields.phone') }}</label>
                <input
                    id="phone"
                    type="tel"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="{{ __('users.placeholders.phone') }}"
                    autocomplete="tel"
                    aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                    @error('phone') aria-describedby="phone-error" @enderror
                    class="sp-input"
                >
                @error('phone')
                    <p id="phone-error" class="sp-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="sp-label">{{ __('users.fields.password') }}</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="{{ __('users.placeholders.password') }}"
                    required
                    autocomplete="new-password"
                    aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                    @error('password') aria-describedby="password-error" @enderror
                    class="sp-input"
                >
                @error('password')
                    <p id="password-error" class="sp-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="sp-label">{{ __('users.fields.password_confirmation') }}</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="{{ __('users.placeholders.password_confirmation') }}"
                    required
                    autocomplete="new-password"
                    aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                    @error('password_confirmation') aria-describedby="password-confirmation-error" @enderror
                    class="sp-input"
                >
                @error('password_confirmation')
                    <p id="password-confirmation-error" class="sp-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="sp-btn sp-btn-primary w-full">
                {{ __('sportiva.auth.create_account_cta') }}
            </button>
        </form>

        <p class="text-sm sp-muted text-center pt-2 border-t sp-divider">
            {{ __('sportiva.auth.have_account') }}
            <a href="{{ route('login') }}" class="sp-link">{{ __('sportiva.auth.sign_in_cta') }}</a>
        </p>
    </div>
</x-guest-layout>
