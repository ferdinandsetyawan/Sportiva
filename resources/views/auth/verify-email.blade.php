<x-guest-layout :title="__('sportiva.auth.verify_title')">
    <div class="space-y-6">
        <div class="space-y-1.5">
            <h1 class="text-xl font-bold">{{ __('sportiva.auth.verify_title') }}</h1>
            <p class="text-sm sp-muted">{{ __('sportiva.auth.verify_subtitle') }}</p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="sp-btn sp-btn-primary">
                    {{ __('sportiva.auth.resend_verification') }}
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sp-btn sp-btn-secondary">
                    {{ __('sportiva.nav.logout') }}
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
