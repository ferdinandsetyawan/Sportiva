@php
    $isEdit = isset($schedule);
    $isOpen = (bool) old('is_open', $isEdit ? $schedule->is_open : true);
    $selectedFacility = (int) old('facility_id', $isEdit ? $schedule->facility_id : ($selectedFacilityId ?? 0));
    $selectedDay = (int) old('day_of_week', $isEdit ? $schedule->day_of_week : 1);
@endphp

<div class="space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="facility_id" class="sp-label">{{ __('schedules.fields.facility_id') }}</label>
            <x-facility-combobox
                :facilities="$facilities"
                :selected="$selectedFacility ? (string) $selectedFacility : ''"
                :placeholder="__('schedules.filters.facility_search_placeholder')"
                :empty-label="__('schedules.filters.no_facility_match')"
                :invalid="$errors->has('facility_id')"
                :described-by="$errors->has('facility_id') ? 'facility_id-error' : ''"
            />
            @error('facility_id')
                <p id="facility_id-error" class="sp-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="day_of_week" class="sp-label">{{ __('schedules.fields.day_of_week') }}</label>
            <select
                id="day_of_week"
                name="day_of_week"
                required
                aria-invalid="{{ $errors->has('day_of_week') ? 'true' : 'false' }}"
                @error('day_of_week') aria-describedby="day_of_week-error" @enderror
                class="sp-input"
            >
                @foreach ($dayKeys as $dayNumber => $dayKey)
                    <option value="{{ $dayNumber }}" @selected($selectedDay === $dayNumber)>
                        {{ __('schedules.days.' . $dayKey) }}
                    </option>
                @endforeach
            </select>
            @error('day_of_week')
                <p id="day_of_week-error" class="sp-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <input type="hidden" name="is_open" value="0">
        <label for="is_open" class="inline-flex items-start gap-3">
            <input
                id="is_open"
                type="checkbox"
                name="is_open"
                value="1"
                @checked($isOpen)
                class="mt-1 rounded border-[var(--border-control)] text-[var(--accent)] focus:ring-[var(--accent)]"
            >
            <span>
                <span class="block text-sm font-semibold">{{ __('schedules.fields.is_open') }}</span>
                <span class="block text-xs sp-muted">{{ __('schedules.hints.is_open') }}</span>
            </span>
        </label>
        @error('is_open')
            <p class="sp-field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="open_time" class="sp-label">{{ __('schedules.fields.open_time') }}</label>
            <input
                id="open_time"
                type="time"
                name="open_time"
                value="{{ old('open_time', $isEdit ? $schedule->formatTime($schedule->open_time) : '07:00') }}"
                required
                aria-invalid="{{ $errors->has('open_time') ? 'true' : 'false' }}"
                @error('open_time') aria-describedby="open_time-error" @enderror
                class="sp-input"
            >
            @error('open_time')
                <p id="open_time-error" class="sp-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="close_time" class="sp-label">{{ __('schedules.fields.close_time') }}</label>
            <input
                id="close_time"
                type="time"
                name="close_time"
                value="{{ old('close_time', $isEdit ? $schedule->formatTime($schedule->close_time) : '22:00') }}"
                required
                aria-invalid="{{ $errors->has('close_time') ? 'true' : 'false' }}"
                @error('close_time') aria-describedby="close_time-error" @enderror
                class="sp-input"
            >
            @error('close_time')
                <p id="close_time-error" class="sp-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="sp-subtle-box p-4 space-y-4">
        <div class="space-y-1">
            <h2 class="text-sm font-bold">{{ __('schedules.hints.peak_section_title') }}</h2>
            <p class="text-xs sp-muted">{{ __('schedules.hints.peak_section_desc') }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="peak_start_time" class="sp-label">{{ __('schedules.fields.peak_start_time') }}</label>
                <input
                    id="peak_start_time"
                    type="time"
                    name="peak_start_time"
                    value="{{ old('peak_start_time', $isEdit ? $schedule->formatTime($schedule->peak_start_time) : '') }}"
                    aria-invalid="{{ $errors->has('peak_start_time') ? 'true' : 'false' }}"
                    @error('peak_start_time') aria-describedby="peak_start_time-error" @enderror
                    class="sp-input"
                >
                @error('peak_start_time')
                    <p id="peak_start_time-error" class="sp-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="peak_end_time" class="sp-label">{{ __('schedules.fields.peak_end_time') }}</label>
                <input
                    id="peak_end_time"
                    type="time"
                    name="peak_end_time"
                    value="{{ old('peak_end_time', $isEdit ? $schedule->formatTime($schedule->peak_end_time) : '') }}"
                    aria-invalid="{{ $errors->has('peak_end_time') ? 'true' : 'false' }}"
                    @error('peak_end_time') aria-describedby="peak_end_time-error" @enderror
                    class="sp-input"
                >
                @error('peak_end_time')
                    <p id="peak_end_time-error" class="sp-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="peak_price_per_hour" class="sp-label">{{ __('schedules.fields.peak_price_per_hour') }}</label>
                <input
                    id="peak_price_per_hour"
                    type="number"
                    name="peak_price_per_hour"
                    min="1000"
                    step="1000"
                    value="{{ old('peak_price_per_hour', $isEdit ? $schedule->peak_price_per_hour : '') }}"
                    placeholder="{{ __('schedules.placeholders.peak_price_per_hour') }}"
                    aria-invalid="{{ $errors->has('peak_price_per_hour') ? 'true' : 'false' }}"
                    @error('peak_price_per_hour') aria-describedby="peak_price_per_hour-error" @enderror
                    class="sp-input"
                >
                @error('peak_price_per_hour')
                    <p id="peak_price_per_hour-error" class="sp-field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</div>
