<x-guest-layout :title="__('sportiva.auth.reset_title')">
    <div class="space-y-6">
        <h1 class="text-xl font-bold">{{ __('sportiva.auth.reset_title') }}</h1>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-4" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label for="email" class="sp-label">{{ __('users.fields.email') }}</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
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
                <label for="password" class="sp-label">{{ __('users.fields.new_password') }}</label>
                <input
                    id="password"
                    type="password"
                    name="password"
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
                {{ __('sportiva.auth.reset_cta') }}
            </button>
        </form>
    </div>
</x-guest-layout>
