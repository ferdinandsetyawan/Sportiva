<x-app-layout :title="__('feedback.title_admin')">
    <x-slot name="header">
        <div class="space-y-1">
            <h1 class="sp-display text-3xl sm:text-4xl font-extrabold uppercase text-[var(--ink-primary)]">
                {{ __('feedback.title_admin') }}
            </h1>
            <p class="text-sm sp-muted">{{ __('feedback.subtitle_admin') }}</p>
        </div>
    </x-slot>

    {{-- Live Summary Strip --}}
    <dl class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
        <div class="sp-red-panel p-4">
            <dt class="text-xs font-semibold text-white/85">{{ __('feedback.stat_total') }}</dt>
            <dd class="sp-display text-3xl font-extrabold tabular-nums text-white mt-1 leading-none">{{ $summary['total'] }}</dd>
        </div>
        <div class="sp-card p-4 border-t-[3px] border-t-[var(--warning-border)]">
            <dt class="text-xs font-semibold sp-muted">{{ __('feedback.stat_pending') }}</dt>
            <dd class="sp-display text-3xl font-extrabold tabular-nums mt-1 leading-none text-[var(--warning-ink)]">{{ $summary['pending'] }}</dd>
        </div>
        <div class="sp-card p-4 border-t-[3px] border-t-[var(--success-border)]">
            <dt class="text-xs font-semibold sp-muted">{{ __('feedback.stat_approved') }}</dt>
            <dd class="sp-display text-3xl font-extrabold tabular-nums mt-1 leading-none text-[var(--success-ink)]">{{ $summary['approved'] }}</dd>
        </div>
        <div class="sp-card p-4 border-t-[3px] border-t-[var(--accent)]">
            <dt class="text-xs font-semibold sp-muted">{{ __('feedback.stat_avg') }}</dt>
            <dd class="sp-display text-3xl font-extrabold tabular-nums mt-1 leading-none">{{ $summary['avg'] }} / 5</dd>
        </div>
    </dl>

    {{-- Filter & Search --}}
    <form method="GET" action="{{ route('admin.feedbacks.index') }}" class="sp-card p-4 mb-6 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
        <div class="sm:col-span-6">
            <label for="feedback-search" class="sp-label">{{ __('sportiva.actions.search') }}</label>
            <input
                id="feedback-search"
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="{{ __('feedback.search_placeholder') }}"
                class="sp-input"
            >
        </div>
        <div class="sm:col-span-4">
            <label for="feedback-status-filter" class="sp-label">{{ __('feedback.status') }}</label>
            <select id="feedback-status-filter" name="status" class="sp-input">
                <option value="">{{ __('feedback.all_status') }}</option>
                @foreach (['pending', 'approved', 'rejected'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>
                        {{ __('feedback.status_' . $st) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <button type="submit" class="sp-btn sp-btn-primary w-full">
                {{ __('feedback.btn_filter') }}
            </button>
        </div>
    </form>

    @if ($feedbacks->isEmpty())
        <section class="sp-card p-8 text-center" role="status">
            <p class="text-sm sp-muted">{{ __('feedback.empty') }}</p>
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

                <article class="sp-card p-5 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                        <div class="min-w-0 space-y-1.5">
                            <h2 class="font-bold text-base break-words text-[var(--ink-primary)]">{{ $item->subject }}</h2>
                            <div class="flex flex-wrap items-center gap-2 text-xs sp-muted">
                                <span class="font-semibold text-[var(--ink-primary)]">{{ $item->user?->name ?? '-' }}</span>
                                <span aria-hidden="true">&middot;</span>
                                <span class="sp-badge sp-badge-accent">{{ __('feedback.cat_' . $item->category) }}</span>
                                <span class="font-semibold text-[var(--ink-primary)] tabular-nums" aria-label="{{ $item->rating }} / 5">{{ $item->rating }}/5</span>
                                <span class="tabular-nums">{{ $item->created_at->format('d M Y, H:i') }}</span>
                            </div>
                        </div>
                        <span class="sp-badge {{ $statusBadge }} self-start shrink-0">
                            {{ __('feedback.status_' . $item->status) }}
                        </span>
                    </div>

                    <p class="text-sm whitespace-pre-line break-words leading-relaxed">{{ $item->message }}</p>

                    {{-- Moderation Form --}}
                    <form method="POST" action="{{ route('admin.feedbacks.update', $item) }}" class="pt-4 border-t sp-divider space-y-3">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div>
                                <label for="status-{{ $item->id }}" class="sp-label">{{ __('feedback.status') }}</label>
                                <select id="status-{{ $item->id }}" name="status" class="sp-input">
                                    @foreach (['pending', 'approved', 'rejected'] as $st)
                                        <option value="{{ $st }}" @selected($item->status === $st)>
                                            {{ __('feedback.status_' . $st) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-3">
                                <label for="reply-{{ $item->id }}" class="sp-label">{{ __('feedback.admin_reply') }}</label>
                                <input
                                    id="reply-{{ $item->id }}"
                                    type="text"
                                    name="admin_reply"
                                    value="{{ old('admin_reply', $item->admin_reply) }}"
                                    maxlength="500"
                                    class="sp-input"
                                >
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <button type="submit" class="sp-btn sp-btn-primary text-xs px-4">
                                {{ __('feedback.btn_save_moderation') }}
                            </button>
                        </div>
                    </form>

                    <div class="flex justify-end pt-2 border-t sp-divider">
                        <form
                            method="POST"
                            action="{{ route('admin.feedbacks.destroy', $item) }}"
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
