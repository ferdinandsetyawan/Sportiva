<x-app-layout :title="__('feedback.edit_title')">
    <x-slot name="header">
        <div class="space-y-1">
            <h1 class="sp-display text-3xl sm:text-4xl font-extrabold uppercase text-[var(--ink-primary)]">
                {{ __('feedback.edit_title') }}
            </h1>
            <p class="text-sm sp-muted">{{ __('feedback.subtitle_customer') }}</p>
        </div>
    </x-slot>

    <div class="sp-card-accent p-5 sm:p-6 max-w-2xl">
        <form method="POST" action="{{ route('customer.feedbacks.update', $feedback) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="rating" class="sp-label">{{ __('feedback.rating') }} (1-5)</label>
                    <select
                        id="rating"
                        name="rating"
                        aria-invalid="{{ $errors->has('rating') ? 'true' : 'false' }}"
                        @error('rating') aria-describedby="rating-error" @enderror
                        class="sp-input"
                    >
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected((int) old('rating', $feedback->rating) === $i)>
                                {{ $i }} / 5
                            </option>
                        @endfor
                    </select>
                    @error('rating')
                        <p id="rating-error" class="sp-field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="sp-label">{{ __('feedback.category') }}</label>
                    <select
                        id="category"
                        name="category"
                        aria-invalid="{{ $errors->has('category') ? 'true' : 'false' }}"
                        @error('category') aria-describedby="category-error" @enderror
                        class="sp-input"
                    >
                        @foreach (['general', 'facility', 'booking', 'app'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $feedback->category) === $cat)>
                                {{ __('feedback.cat_' . $cat) }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p id="category-error" class="sp-field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="subject" class="sp-label">{{ __('feedback.subject') }}</label>
                <input
                    id="subject"
                    type="text"
                    name="subject"
                    value="{{ old('subject', $feedback->subject) }}"
                    maxlength="120"
                    aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}"
                    @error('subject') aria-describedby="subject-error" @enderror
                    class="sp-input"
                >
                @error('subject')
                    <p id="subject-error" class="sp-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="message" class="sp-label">{{ __('feedback.message') }}</label>
                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    maxlength="1000"
                    aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                    @error('message') aria-describedby="message-error" @enderror
                    class="sp-input"
                >{{ old('message', $feedback->message) }}</textarea>
                @error('message')
                    <p id="message-error" class="sp-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row gap-2 pt-2">
                <a href="{{ route('customer.feedbacks.index') }}" class="sp-btn sp-btn-secondary">
                    {{ __('feedback.btn_cancel') }}
                </a>
                <button type="submit" class="sp-btn sp-btn-primary">
                    {{ __('feedback.btn_update') }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
