@php
    $isEdit = isset($category);
    $isActive = (bool) old('is_active', $isEdit ? $category->is_active : true);
@endphp

<div class="space-y-4">
    <div>
        <label for="name" class="sp-label">{{ __('facilities.categories.fields.name') }}</label>
        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $category->name ?? '') }}"
            placeholder="{{ __('facilities.categories.placeholders.name') }}"
            required
            aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
            @error('name') aria-describedby="name-error" @enderror
            class="sp-input"
        >
        @error('name')
            <p id="name-error" class="sp-field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="sp-label">{{ __('facilities.categories.fields.description') }}</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            placeholder="{{ __('facilities.categories.placeholders.description') }}"
            aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}"
            @error('description') aria-describedby="description-error" @enderror
            class="sp-input"
        >{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')
            <p id="description-error" class="sp-field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="pt-1">
        <input type="hidden" name="is_active" value="0">
        <label for="is_active" class="inline-flex items-start gap-3">
            <input
                id="is_active"
                type="checkbox"
                name="is_active"
                value="1"
                @checked($isActive)
                class="mt-1 rounded border-[var(--border-control)] text-[var(--accent)] focus:ring-[var(--accent)]"
            >
            <span>
                <span class="block text-sm font-semibold">{{ __('facilities.categories.fields.is_active') }}</span>
                <span class="block text-xs sp-muted">{{ __('facilities.categories.hints.is_active') }}</span>
            </span>
        </label>
        @error('is_active')
            <p class="sp-field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>
</div>
