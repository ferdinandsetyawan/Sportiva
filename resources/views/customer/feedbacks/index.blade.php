<x-app-layout :title="__('feedback.title_customer')">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
            <div class="space-y-1">
                <h1 class="sp-display text-3xl sm:text-4xl font-extrabold uppercase text-[var(--ink-primary)]">
                    {{ __('feedback.title_customer') }}
                </h1>
                <p class="text-sm sp-muted">{{ __('feedback.subtitle_customer') }}</p>
            </div>
            <a href="{{ route('customer.feedbacks.create') }}" class="sp-btn sp-btn-primary text-sm w-full sm:w-auto">
                {{ __('feedback.btn_add') }}
            </a>
        </div>
    </x-slot>

    @if ($feedbacks->isEmpty())
        <section class="sp-card-accent p-8 text-center space-y-4" role="status">
            <p class="text-sm sp-muted">{{ __('feedback.empty') }}</p>
            <div>
                <a href="{{ route('customer.feedbacks.create') }}" class="sp-btn sp-btn-primary text-sm">
                    {{ __('feedback.btn_add') }}
                </a>
            </div>
        </section>
    @else
        <div class="space-y-4">
            @foreach ($feedbacks as $item)
                @php
                    $statusBadge = match ($item->status) {
                        'approved' => 'sp-badge-success',
                        'rejected' => 'sp-badge-danger',
                        default => 'sp-badge-warning',
                    };
                @endphp

                <article class="sp-card p-5 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                        <div class="min-w-0 space-y-1.5">
                            <h2 class="font-bold text-base break-words text-[var(--ink-primary)]">{{ $item->subject }}</h2>
                            <div class="flex flex-wrap items-center gap-2 text-xs sp-muted">
                                <span class="sp-badge sp-badge-accent">{{ __('feedback.cat_' . $item->category) }}</span>
                                <span class="font-semibold text-[var(--ink-primary)] tabular-nums" aria-label="{{ $item->rating }} / 5">
                                    {{ $item->rating }}/5
                                </span>
                                <span class="tabular-nums">{{ $item->created_at->format('d M Y, H:i') }}</span>
                            </div>
                        </div>

                        <span class="sp-badge {{ $statusBadge }} self-start shrink-0">
                            {{ __('feedback.status_' . $item->status) }}
                        </span>
                    </div>

                    <p class="text-sm whitespace-pre-line break-words leading-relaxed">{{ $item->message }}</p>

                    @if ($item->admin_reply)
                        <div class="sp-subtle-box p-3.5 text-sm border-l-[3px] border-l-[var(--accent)]">
                            <p class="text-xs font-bold text-[var(--accent-link)] mb-1">{{ __('feedback.admin_reply') }}</p>
                            <p class="whitespace-pre-line">{{ $item->admin_reply }}</p>
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-2 pt-3 border-t sp-divider">
                        <a href="{{ route('customer.feedbacks.edit', $item) }}" class="sp-btn sp-btn-secondary text-xs px-3.5">
                            {{ __('feedback.btn_edit') }}
                        </a>

                        <form
                            method="POST"
                            action="{{ route('customer.feedbacks.destroy', $item) }}"
                            data-confirm-title="{{ __('feedback.btn_delete') }}"
                            data-confirm-text="{{ __('feedback.confirm_delete') }}"
                            data-confirm-button="{{ __('feedback.btn_delete') }}"
                            data-cancel-button="{{ __('feedback.btn_cancel') }}"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="sp-btn sp-btn-danger-outline text-xs px-3.5">
                                {{ __('feedback.btn_delete') }}
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($feedbacks->hasPages())
            <div class="mt-6">
                {{ $feedbacks->links() }}
            </div>
        @endif
    @endif
</x-app-layout>
