<x-app-layout :title="__('feedback.title_customer')">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold">{{ __('feedback.title_customer') }}</h1>
                <p class="text-sm sp-muted mt-1">{{ __('feedback.subtitle_customer') }}</p>
            </div>
            <a href="{{ route('customer.feedbacks.create') }}" class="sp-btn sp-btn-primary text-sm w-full sm:w-auto text-center">
                + {{ __('feedback.btn_add') }}
            </a>
        </div>
    </x-slot>

    @if ($feedbacks->isEmpty())
        <div class="sp-card p-8 text-center">
            <p class="sp-muted mb-4">{{ __('feedback.empty') }}</p>
            <a href="{{ route('customer.feedbacks.create') }}" class="sp-btn sp-btn-primary text-sm">
                {{ __('feedback.btn_add') }}
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($feedbacks as $item)
                @php
                    $statusClasses = [
                        'pending'  => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                        'approved' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                        'rejected' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
                    ];
                @endphp

                <div class="sp-card p-5 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="font-semibold text-base break-words">{{ $item->subject }}</h2>
                            <div class="flex flex-wrap items-center gap-2 mt-1 text-xs sp-muted">
                                <span class="sp-badge">{{ __('feedback.cat_' . $item->category) }}</span>
                                <span aria-label="{{ $item->rating }} / 5">
                                    {{ str_repeat('★', $item->rating) }}{{ str_repeat('☆', 5 - $item->rating) }}
                                </span>
                                <span>{{ $item->created_at->format('d M Y, H:i') }}</span>
                            </div>
                        </div>

                        <span class="px-2.5 py-1 rounded-full text-xs font-medium self-start shrink-0 {{ $statusClasses[$item->status] ?? '' }}">
                            {{ __('feedback.status_' . $item->status) }}
                        </span>
                    </div>

                    <p class="text-sm whitespace-pre-line break-words">{{ $item->message }}</p>

                    @if ($item->admin_reply)
                        <div class="p-3 rounded-lg border sp-divider bg-black/5 dark:bg-white/5 text-sm">
                            <p class="text-xs font-semibold sp-muted mb-1">{{ __('feedback.admin_reply') }}</p>
                            <p class="whitespace-pre-line">{{ $item->admin_reply }}</p>
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t sp-divider">
                        <a href="{{ route('customer.feedbacks.edit', $item) }}" class="sp-btn sp-btn-secondary text-xs px-3 py-1.5">
                            {{ __('feedback.btn_edit') }}
                        </a>

                        <form method="POST" action="{{ route('customer.feedbacks.destroy', $item) }}"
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