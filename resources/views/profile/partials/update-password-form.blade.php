<div class="space-y-5">
    <header class="space-y-1">
        <h2 class="text-base font-bold">{{ __('sportiva.profile.password_title') }}</h2>
        <p class="text-sm sp-muted">{{ __('sportiva.profile.password_desc') }}</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4" novalidate>
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="sp-label">{{ __('users.fields.current_password') }}</label>
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                aria-invalid="{{ $errors->updatePassword->has('current_password') ? 'true' : 'false' }}"
                @if ($errors->updatePassword->has('current_password')) aria-describedby="current-password-error" @endif
                class="sp-input"
            >
            @if ($errors->updatePassword->has('current_password'))
                <p id="current-password-error" class="sp-field-error" role="alert">
                    {{ $errors->updatePassword->first('current_password') }}
                </p>
            @endif
        </div>

        <div>
            <label for="update_password_password" class="sp-label">{{ __('users.fields.new_password') }}</label>
            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                aria-invalid="{{ $errors->updatePassword->has('password') ? 'true' : 'false' }}"
                @if ($errors->updatePassword->has('password')) aria-describedby="new-password-error" @endif
                class="sp-input"
            >
            @if ($errors->updatePassword->has('password'))
                <p id="new-password-error" class="sp-field-error" role="alert">
                    {{ $errors->updatePassword->first('password') }}
                </p>
            @endif
        </div>

        <div>
            <label for="update_password_password_confirmation" class="sp-label">{{ __('users.fields.password_confirmation') }}</label>
            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="sp-input"
            >
        </div>

        <div>
            <button type="submit" class="sp-btn sp-btn-primary">
                {{ __('sportiva.profile.update_password') }}
            </button>
        </div>
    </form>
</div>
