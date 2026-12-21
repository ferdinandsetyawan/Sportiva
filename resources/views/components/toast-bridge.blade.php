@php
    $toasts = [];

    foreach (['success', 'error', 'warning', 'info'] as $type) {
        if (session()->has($type)) {
            $toasts[] = [
                'type' => $type,
                'message' => (string) session($type),
            ];
        }
    }

    if (session()->has('status')) {
        $statusKey = (string) session('status');
        $statusMap = [
            'profile-updated' => __('sportiva.profile.profile_updated'),
            'password-updated' => __('sportiva.profile.password_updated'),
            'verification-link-sent' => __('sportiva.profile.verification_sent'),
        ];

        $toasts[] = [
            'type' => 'success',
            'message' => $statusMap[$statusKey] ?? $statusKey,
        ];
    }
@endphp

<div id="sportiva-live-region" class="sr-only" aria-live="polite" aria-atomic="true"></div>

@if (count($toasts) > 0)
    <script id="sportiva-toast-data" type="application/json">@json($toasts)</script>

    <noscript>
        <div class="mb-4 px-4 py-3 text-sm {{ $toasts[0]['type'] === 'error' ? 'sp-alert-error' : 'sp-alert-success' }}" role="status">
            {{ $toasts[0]['message'] }}
        </div>
    </noscript>
@endif
