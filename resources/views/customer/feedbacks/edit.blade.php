<x-app-layout :title="__('feedback.edit_title')">
    <x-slot name="header">
        <h1 class="text-2xl font-bold">{{ __('feedback.edit_title') }}</h1>
        <p class="text-sm sp-muted mt-1">{{ __('feedback.subtitle_customer') }}</p>
    </x-slot>

    <div class="sp-card p-5 sm:p-6 max-w-2xl">
        <form method="POST" action="{{ route('customer.feedbacks.update', $feedback) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="rating" class="block text-sm font-medium mb-1">{{ __('feedback.rating') }} (1–5)</label>
                <select id="rating" name="rating" class="w-full rounded-lg border sp-divider bg-transparent px-3 py-2 text-sm">
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected((int) old('rating', $feedback->rating) === $i)>
                            {{ str_repeat('★', $i) }} ({{ $i }}/5)
                        </option>
                    @endfor
                </select>
                @error('rating')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category" class="block text-sm font-medium mb-1">{{ __('feedback.category') }}</label>
                <select id="category" name="category" class="w-full rounded-lg border sp-divider bg-transparent px-3 py-2 text-sm">
                    @foreach (['general', 'facility', 'booking', 'app'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $feedback->category) === $cat)>
                            {{ __('feedback.cat_' . $cat) }}
                        </option>
                    @endforeach
                </select>
                @error('category')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="subject" class="block text-sm font-medium mb-1">{{ __('feedback.subject') }}</label>
                <input
                    id="subject"
                    type="text"
                    name="subject"
                    value="{{ old('subject', $feedback->subject) }}"
                    maxlength="120"
                    class="w-full rounded-lg border sp-divider bg-transparent px-3 py-2 text-sm"
                >
                @error('subject')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="message" class="block text-sm font-medium mb-1">{{ __('feedback.message') }}</label>
                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    maxlength="1000"
                    class="w-full rounded-lg border sp-divider bg-transparent px-3 py-2 text-sm"
                >{{ old('message', $feedback->message) }}</textarea>
                @error('message')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row gap-2 pt-2">
                <a href="{{ route('customer.feedbacks.index') }}" class="sp-btn sp-btn-secondary text-sm text-center">
                    {{ __('feedback.btn_cancel') }}
                </a>
                <button type="submit" class="sp-btn sp-btn-primary text-sm">
                    {{ __('feedback.btn_update') }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>