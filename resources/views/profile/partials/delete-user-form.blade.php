<div
    class="space-y-4"
    x-data="{
        open: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }},
        showModal() {
            this.open = true;
            this.$nextTick(() => this.$refs.deletePassword?.focus());
        },
        closeModal() {
            this.open = false;
            this.$nextTick(() => this.$refs.deleteTrigger?.focus());
        }
    }"
    @keydown.escape.window="if (open) closeModal()"
>
    <header class="space-y-1">
        <h2 class="text-base font-bold">{{ __('sportiva.profile.delete_title') }}</h2>
        <p class="text-sm sp-muted">{{ __('sportiva.profile.delete_desc') }}</p>
    </header>

    <div>
        <button
            type="button"
            x-ref="deleteTrigger"
            @click="showModal()"
            class="sp-btn sp-btn-danger-outline"
        >
            {{ __('sportiva.profile.delete_cta') }}
        </button>
    </div>

    <div
        x-show="open"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-account-modal-title"
    >
        <div class="fixed inset-0 bg-black/50" @click="closeModal()" aria-hidden="true"></div>

        <form
            method="post"
            action="{{ route('profile.destroy') }}"
            class="relative z-10 sp-card w-full max-w-md p-6 space-y-4"
            novalidate
        >
            @csrf
            @method('delete')

            <h3 id="delete-account-modal-title" class="text-lg font-bold">
                {{ __('sportiva.profile.delete_confirm_title') }}
            </h3>
            <p class="text-sm sp-muted">
                {{ __('sportiva.profile.delete_confirm_desc') }}
            </p>

            <div>
                <label for="delete_account_password" class="sp-label">{{ __('users.fields.password') }}</label>
                <input
                    id="delete_account_password"
                    x-ref="deletePassword"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    aria-invalid="{{ $errors->userDeletion->has('password') ? 'true' : 'false' }}"
                    @if ($errors->userDeletion->has('password')) aria-describedby="delete-account-password-error" @endif
                    class="sp-input"
                >
                @if ($errors->userDeletion->has('password'))
                    <p id="delete-account-password-error" class="sp-field-error" role="alert">
                        {{ $errors->userDeletion->first('password') }}
                    </p>
                @endif
            </div>

            <div class="pt-2 flex flex-wrap justify-end gap-2">
                <button type="button" @click="closeModal()" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.actions.cancel') }}
                </button>
                <button type="submit" class="sp-btn sp-btn-danger">
                    {{ __('sportiva.profile.delete_cta') }}
                </button>
            </div>
        </form>
    </div>
</div>
