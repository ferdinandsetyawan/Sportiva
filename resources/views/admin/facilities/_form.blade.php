@php
    $isEdit = isset($facility);
    $isActive = (bool) old('is_active', $isEdit ? $facility->is_active : true);
@endphp

<div class="space-y-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="name" class="sp-label">{{ __('facilities.fields.name') }}</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name', $facility->name ?? '') }}"
                placeholder="{{ __('facilities.placeholders.name') }}"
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
            <label for="category_id" class="sp-label">{{ __('facilities.fields.category_id') }}</label>
            <select
                id="category_id"
                name="category_id"
                required
                aria-invalid="{{ $errors->has('category_id') ? 'true' : 'false' }}"
                @error('category_id') aria-describedby="category_id-error" @enderror
                class="sp-input"
            >
                <option value="">{{ __('facilities.filters.all_categories') }}</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((int) old('category_id', $facility->category_id ?? 0) === $cat->id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p id="category_id-error" class="sp-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="location" class="sp-label">{{ __('facilities.fields.location') }}</label>
            <input
                id="location"
                type="text"
                name="location"
                value="{{ old('location', $facility->location ?? '') }}"
                placeholder="{{ __('facilities.placeholders.location') }}"
                required
                aria-invalid="{{ $errors->has('location') ? 'true' : 'false' }}"
                @error('location') aria-describedby="location-error" @enderror
                class="sp-input"
            >
            @error('location')
                <p id="location-error" class="sp-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="capacity" class="sp-label">{{ __('facilities.fields.capacity') }}</label>
            <input
                id="capacity"
                type="number"
                name="capacity"
                min="1"
                max="500"
                value="{{ old('capacity', $facility->capacity ?? '') }}"
                placeholder="{{ __('facilities.placeholders.capacity') }}"
                aria-invalid="{{ $errors->has('capacity') ? 'true' : 'false' }}"
                @error('capacity') aria-describedby="capacity-error" @enderror
                class="sp-input"
            >
            @error('capacity')
                <p id="capacity-error" class="sp-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="price_per_hour" class="sp-label">{{ __('facilities.fields.price_per_hour') }}</label>
        <input
            id="price_per_hour"
            type="number"
            name="price_per_hour"
            min="1000"
            step="1000"
            value="{{ old('price_per_hour', $facility->price_per_hour ?? '') }}"
            placeholder="{{ __('facilities.placeholders.price_per_hour') }}"
            required
            aria-invalid="{{ $errors->has('price_per_hour') ? 'true' : 'false' }}"
            @error('price_per_hour') aria-describedby="price_per_hour-error" @enderror
            class="sp-input"
        >
        @error('price_per_hour')
            <p id="price_per_hour-error" class="sp-field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="address" class="sp-label">{{ __('facilities.fields.address') }}</label>
        <input
            id="address"
            type="text"
            name="address"
            value="{{ old('address', $facility->address ?? '') }}"
            placeholder="{{ __('facilities.placeholders.address') }}"
            aria-invalid="{{ $errors->has('address') ? 'true' : 'false' }}"
            @error('address') aria-describedby="address-error" @enderror
            class="sp-input"
        >
        @error('address')
            <p id="address-error" class="sp-field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="sp-label">{{ __('facilities.fields.description') }}</label>
        <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="{{ __('facilities.placeholders.description') }}"
            aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}"
            @error('description') aria-describedby="description-error" @enderror
            class="sp-input"
        >{{ old('description', $facility->description ?? '') }}</textarea>
        @error('description')
            <p id="description-error" class="sp-field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div
        class="space-y-2"
        data-invalid-type="{{ __('facilities.hints.invalid_file_type') }}"
        data-too-large="{{ __('facilities.hints.file_too_large') }}"
        x-data="{
            isDragging: false,
            previewUrl: null,
            fileName: '',
            fileSizeLabel: '',
            clientError: '',
            allowedTypes: ['image/jpeg', 'image/png', 'image/webp'],
            maxBytes: 2 * 1024 * 1024,
            formatSize(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
            },
            handleFiles(fileList, fromDrop = false) {
                this.clientError = '';
                const file = fileList && fileList.length > 0 ? fileList[0] : null;
                if (!file) return;

                if (!this.allowedTypes.includes(file.type)) {
                    this.clearSelection(false);
                    this.clientError = this.$root.dataset.invalidType;
                    return;
                }

                if (file.size > this.maxBytes) {
                    this.clearSelection(false);
                    this.clientError = this.$root.dataset.tooLarge;
                    return;
                }

                if (fromDrop) {
                    const transfer = new DataTransfer();
                    transfer.items.add(file);
                    this.$refs.photoInput.files = transfer.files;
                }

                const removeCheckbox = document.getElementById('remove_photo');
                if (removeCheckbox) removeCheckbox.checked = false;

                this.fileName = file.name;
                this.fileSizeLabel = this.formatSize(file.size);

                const reader = new FileReader();
                reader.onload = (e) => {
                    this.previewUrl = e.target.result;
                };
                reader.readAsDataURL(file);
            },
            handleDrop(event) {
                this.isDragging = false;
                this.handleFiles(event.dataTransfer?.files, true);
            },
            clearSelection(clearError = true) {
                this.previewUrl = null;
                this.fileName = '';
                this.fileSizeLabel = '';
                if (clearError) this.clientError = '';
                if (this.$refs.photoInput) this.$refs.photoInput.value = '';
            }
        }"
    >
        <label for="photo" class="sp-label">{{ __('facilities.fields.photo') }}</label>
        @if ($isEdit && $facility->photoUrl())
            <div class="sp-subtle-box p-3 flex flex-wrap items-center gap-4">
                <img
                    src="{{ $facility->photoUrl() }}"
                    alt="{{ $facility->name }}"
                    class="w-24 h-20 rounded object-cover border sp-divider"
                >
                <div class="space-y-1">
                    <p class="text-xs font-semibold">{{ __('facilities.hints.current_photo') }}</p>
                    <label for="remove_photo" class="inline-flex items-center gap-2 text-xs sp-muted">
                        <input
                            id="remove_photo"
                            type="checkbox"
                            name="remove_photo"
                            value="1"
                            @checked(old('remove_photo') == '1')
                            class="rounded border-[var(--border-control)] text-[var(--danger)] focus:ring-[var(--danger)]"
                        >
                        <span>{{ __('facilities.hints.remove_photo') }}</span>
                    </label>
                </div>
            </div>
        @endif

        <input
            id="photo"
            type="file"
            name="photo"
            accept="image/jpeg,image/png,image/webp"
            x-ref="photoInput"
            @change="handleFiles($event.target.files, false)"
            aria-invalid="{{ $errors->has('photo') ? 'true' : 'false' }}"
            aria-describedby="{{ trim('photo-hint ' . ($errors->has('photo') ? 'photo-error' : '')) }}"
            class="sr-only"
        >

        <div
            role="button"
            tabindex="0"
            @click="$refs.photoInput.click()"
            @keydown.enter.prevent="$refs.photoInput.click()"
            @keydown.space.prevent="$refs.photoInput.click()"
            @dragenter.prevent="isDragging = true"
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="if (!$event.currentTarget.contains($event.relatedTarget)) isDragging = false"
            @drop.prevent="handleDrop($event)"
            :class="isDragging
                ? 'border-[var(--accent)] bg-[var(--accent-tint-bg)]'
                : (clientError ? 'border-[var(--danger-border)] bg-[var(--danger-bg)]' : 'border-[var(--border-control)] bg-[var(--surface-subtle)] hover:border-[var(--accent)]')"
            class="border-2 border-dashed rounded-lg p-6 text-center transition cursor-pointer"
        >
            <template x-if="!previewUrl">
                <div class="space-y-1.5">
                    <p
                        class="text-sm font-semibold"
                        x-text="isDragging ? @js(__('facilities.hints.dropzone_active')) : @js(__('facilities.hints.dropzone_title'))"
                    ></p>
                    <p id="photo-hint" class="text-xs sp-muted">{{ __('facilities.hints.photo_rules') }}</p>
                </div>
            </template>

            <template x-if="previewUrl">
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 text-left">
                    <img
                        :src="previewUrl"
                        :alt="fileName"
                        class="w-28 h-24 rounded object-cover border sp-divider shrink-0"
                    >
                    <div class="min-w-0 space-y-1 text-center sm:text-left">
                        <p class="text-xs font-semibold sp-muted">{{ __('facilities.hints.selected_photo') }}</p>
                        <p class="text-sm font-semibold break-all" x-text="fileName"></p>
                        <p class="text-xs sp-muted tabular-nums" x-text="fileSizeLabel"></p>
                        <button
                            type="button"
                            @click.stop="clearSelection(true)"
                            class="sp-btn sp-btn-danger-outline text-xs px-3 mt-1"
                        >
                            {{ __('facilities.hints.clear_selected') }}
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <p x-show="clientError" x-cloak class="sp-field-error" role="alert" x-text="clientError"></p>
        @error('photo')
            <p id="photo-error" class="sp-field-error" role="alert">{{ $message }}</p>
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
                <span class="block text-sm font-semibold">{{ __('facilities.fields.is_active') }}</span>
                <span class="block text-xs sp-muted">{{ __('facilities.hints.is_active') }}</span>
            </span>
        </label>
        @error('is_active')
            <p class="sp-field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>
</div>
