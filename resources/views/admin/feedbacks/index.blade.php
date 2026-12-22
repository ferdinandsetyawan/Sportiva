<x-app-layout :title="__('feedback.title_admin')">
    <x-slot name="header">
        <h1 class="text-2xl font-bold">{{ __('feedback.title_admin') }}</h1>
        <p class="text-sm sp-muted mt-1">{{ __('feedback.subtitle_admin') }}</p>
    </x-slot>

    {{-- Ringkasan Statistik --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
        <div class="sp-card p-4">
            <p class="text-xs sp-muted">{{ __('feedback.stat_total') }}</p>
            <p class="text-2xl font-bold mt-1">{{ $summary['total'] }}</p>
        </div>
        <div class="sp-card p-4">
            <p class="text-xs sp-muted">{{ __('feedback.stat_pending') }}</p>
            <p class="text-2xl font-bold mt-1 text-amber-600">{{ $summary['pending'] }}</p>
        </div>
        <div class="sp-card p-4">
            <p class="text-xs sp-muted">{{ __('feedback.stat_approved') }}</p>
            <p class="text-2xl font-bold mt-1 text-emerald-600">{{ $summary['approved'] }}</p>
        </div>
        <div class="sp-card p-4">
            <p class="text-xs sp-muted">{{ __('feedback.stat_avg') }}</p>
            <p class="text-2xl font-bold mt-1">{{ $summary['avg'] }} / 5</p>
        </div>
    </div>

    {{-- Filter & Search --}}
    <form method="GET" action="{{ route('admin.feedbacks.index') }}" class="sp-card p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="{{ __('feedback.search_placeholder') }}"
            class="flex-1 rounded-lg border sp-divider bg-transparent px-3 py-2 text-sm"
        >
        <select name="status" class="rounded-lg border sp-divider bg-transparent px-3 py-2 text-sm sm:w-48">
            <option value="">{{ __('feedback.all_status') }}</option>
            @foreach (['pending', 'approved', 'rejected'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>
                    {{ __('feedback.status_' . $st) }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="sp-btn sp-btn-primary text-sm">
            {{ __('feedback.btn_filter') }}
        </button>
    </form>

    @if ($feedbacks->isEmpty())
        <div class="sp-card p-8 text-center">
            <p class="sp-muted">{{ __('feedback.empty') }}</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($feedbacks as $item)
                <div class="sp-card p-5 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="font-semibold text-base break-words">{{ $item->subject }}</h2>
                            <div class="flex flex-wrap items-center gap-2 mt-1 text-xs sp-muted">
                                <span>{{ $item->user?->name ?? '-' }}</span>
                                <span>•</span>
                                <span class="sp-badge">{{ __('feedback.cat_' . $item->category) }}</span>
                                <span>{{ str_repeat('★', $item->rating) }}{{ str_repeat('☆', 5 - $item->rating) }}</span>
                                <span>{{ $item->created_at->format('d M Y, H:i') }}</span>
                            </div>
                        </div>
                        <span class="sp-badge self-start shrink-0">{{ __('feedback.status_' . $item->status) }}</span>
                    </div>

                    <p class="text-sm whitespace-pre-line break-words">{{ $item->message }}</p>

                    {{-- Form Moderasi --}}
                    <form method="POST" action="{{ route('admin.feedbacks.update', $item) }}" class="pt-3 border-t sp-divider space-y-3">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div>
                                <label class="block text-xs font-medium sp-muted mb-1">{{ __('feedback.status') }}</label>
                                <select name="status" class="w-full rounded-lg border sp-divider bg-transparent px-3 py-2 text-sm">
                                    @foreach (['pending', 'approved', 'rejected'] as $st)
                                        <option value="{{ $st }}" @selected($item->status === $st)>
                                            {{ __('feedback.status_' . $st) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-3">
                                <label class="block text-xs font-medium sp-muted mb-1">{{ __('feedback.admin_reply') }}</label>
                                <input
                                    type="text"
                                    name="admin_reply"
                                    value="{{ old('admin_reply', $item->admin_reply) }}"
                                    maxlength="500"
                                    class="w-full rounded-lg border sp-divider bg-transparent px-3 py-2 text-sm"
                                >
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <button type="submit" class="sp-btn sp-btn-primary text-xs px-4 py-2">
                                {{ __('feedback.btn_save_moderation') }}
                            </button>
                        </div>
                    </form>

                    <div class="flex justify-end">
                        <form method="POST" action="{{ route('admin.feedbacks.destroy', $item) }}"
                              onsubmit="return confirm(@js(__('feedback.confirm_delete')))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="sp-btn sp-btn-secondary text-xs px-3 py-1.5 text-rose-600 dark:text-rose-400">
                                {{ __('feedback.btn_delete') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $feedbacks->links() }}
        </div>
    @endif
</x-app-layout>