@php
    $isEdit = isset($user);
    $isSelf = $isSelf ?? false;
@endphp

<div class="space-y-4">
    <div>
        <label for="name" class="sp-label">{{ __('users.fields.name') }}</label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $user->name ?? '') }}"
            placeholder="{{ __('users.placeholders.name') }}"
            required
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
            value="{{ old('email', $user->email ?? '') }}"
            placeholder="{{ __('users.placeholders.email') }}"
            required
            autocomplete="email"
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
            value="{{ old('phone', $user->phone ?? '') }}"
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
        <label for="role" class="sp-label">{{ __('users.fields.role') }}</label>
        @if ($isSelf)
            <input type="hidden" name="role" value="{{ $user->role }}">
        @endif
        <select
            id="role"
            name="{{ $isSelf ? 'role_display' : 'role' }}"
            @disabled($isSelf)
            aria-invalid="{{ $errors->has('role') ? 'true' : 'false' }}"
            aria-describedby="{{ trim(($isSelf ? 'role-self-hint ' : '') . ($errors->has('role') ? 'role-error' : '')) }}"
            class="sp-input"
        >
            @foreach ($roles as $roleOption)
                <option value="{{ $roleOption }}" @selected(old('role', $user->role ?? \App\Models\User::ROLE_CUSTOMER) === $roleOption)>
                    {{ __('sportiva.roles.' . $roleOption) }}
                </option>
            @endforeach
        </select>
        @if ($isSelf)
            <p id="role-self-hint" class="mt-1.5 text-xs sp-muted">{{ __('users.hints.self_role_locked') }}</p>
        @endif
        @error('role')
            <p id="role-error" class="sp-field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="password" class="sp-label">{{ __('users.fields.password') }}</label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="{{ $isEdit ? __('users.placeholders.password_optional') : __('users.placeholders.password') }}"
                @required(! $isEdit)
                autocomplete="new-password"
                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                aria-describedby="{{ trim(($isEdit ? 'password-hint ' : '') . ($errors->has('password') ? 'password-error' : '')) }}"
                class="sp-input"
            >
            @if ($isEdit)
                <p id="password-hint" class="mt-1.5 text-xs sp-muted">{{ __('users.hints.password_optional') }}</p>
            @endif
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
                @required(! $isEdit)
                autocomplete="new-password"
                class="sp-input"
            >
        </div>
    </div>
</div>
