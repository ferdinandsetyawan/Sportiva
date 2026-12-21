<div class="space-y-5">
    <header class="space-y-1">
        <h2 class="text-base font-bold">{{ __('sportiva.profile.info_title') }}</h2>
        <p class="text-sm sp-muted">{{ __('sportiva.profile.info_desc') }}</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4" novalidate>
        @csrf
        @method('patch')

        <div>
            <label for="profile_name" class="sp-label">{{ __('users.fields.name') }}</label>
            <input
                id="profile_name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autocomplete="name"
                aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                @error('name') aria-describedby="profile-name-error" @enderror
                class="sp-input"
            >
            @error('name')
                <p id="profile-name-error" class="sp-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="profile_email" class="sp-label">{{ __('users.fields.email') }}</label>
            <input
                id="profile_email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                @error('email') aria-describedby="profile-email-error" @enderror
                class="sp-input"
            >
            @error('email')
                <p id="profile-email-error" class="sp-field-error" role="alert">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 text-xs sp-muted space-y-1">
                    <p>{{ __('sportiva.profile.email_unverified') }}</p>
                    <button form="send-verification" type="submit" class="sp-link text-xs">
                        {{ __('sportiva.profile.resend_verification_link') }}
                    </button>
                </div>
            @endif
        </div>

        <div>
            <label for="profile_phone" class="sp-label">{{ __('users.fields.phone') }}</label>
            <input
                id="profile_phone"
                name="phone"
                type="tel"
                value="{{ old('phone', $user->phone) }}"
                placeholder="{{ __('users.placeholders.phone') }}"
                autocomplete="tel"
                aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                @error('phone') aria-describedby="profile-phone-error" @enderror
                class="sp-input"
            >
            @error('phone')
                <p id="profile-phone-error" class="sp-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <button type="submit" class="sp-btn sp-btn-primary">
                {{ __('sportiva.profile.save_changes') }}
            </button>
        </div>
    </form>
</div>
