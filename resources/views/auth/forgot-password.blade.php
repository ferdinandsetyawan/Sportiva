<x-guest-layout :title="__('sportiva.auth.forgot_title')">
    <div class="space-y-6">
        <div class="space-y-1.5">
            <h1 class="text-xl font-bold">{{ __('sportiva.auth.forgot_title') }}</h1>
            <p class="text-sm sp-muted">{{ __('sportiva.auth.forgot_subtitle') }}</p>
        </div>

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4" novalidate>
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
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    @error('email') aria-describedby="email-error" @enderror
                    class="sp-input"
                >
                @error('email')
                    <p id="email-error" class="sp-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="sp-btn sp-btn-primary w-full">
                {{ __('sportiva.auth.send_reset_link') }}
            </button>
        </form>
    </div>
</x-guest-layout>
