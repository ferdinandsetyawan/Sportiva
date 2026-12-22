@php
    $isEdit = isset($maintenanceSlot);
    $selectedFacility = (int) old('facility_id', $isEdit ? $maintenanceSlot->facility_id : ($selectedFacilityId ?? 0));
@endphp

<div class="space-y-4">
    <div>
        <label for="facility_id" class="sp-label">{{ __('schedules.maintenance.fields.facility_id') }}</label>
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
        <label for="maintenance_date" class="sp-label">{{ __('schedules.maintenance.fields.maintenance_date') }}</label>
        <input
            id="maintenance_date"
            type="date"
            name="maintenance_date"
            value="{{ old('maintenance_date', $isEdit ? $maintenanceSlot->maintenance_date?->format('Y-m-d') : now()->addDay()->toDateString()) }}"
            required
            aria-invalid="{{ $errors->has('maintenance_date') ? 'true' : 'false' }}"
            @error('maintenance_date') aria-describedby="maintenance_date-error" @enderror
            class="sp-input"
        >
        @error('maintenance_date')
            <p id="maintenance_date-error" class="sp-field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="start_time" class="sp-label">{{ __('schedules.maintenance.fields.start_time') }}</label>
            <input
                id="start_time"
                type="time"
                name="start_time"
                value="{{ old('start_time', $isEdit ? $maintenanceSlot->formatTime($maintenanceSlot->start_time) : '10:00') }}"
                required
                aria-invalid="{{ $errors->has('start_time') ? 'true' : 'false' }}"
                @error('start_time') aria-describedby="start_time-error" @enderror
                class="sp-input"
            >
            @error('start_time')
                <p id="start_time-error" class="sp-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="end_time" class="sp-label">{{ __('schedules.maintenance.fields.end_time') }}</label>
            <input
                id="end_time"
                type="time"
                name="end_time"
                value="{{ old('end_time', $isEdit ? $maintenanceSlot->formatTime($maintenanceSlot->end_time) : '12:00') }}"
                required
                aria-invalid="{{ $errors->has('end_time') ? 'true' : 'false' }}"
                @error('end_time') aria-describedby="end_time-error" @enderror
                class="sp-input"
            >
            @error('end_time')
                <p id="end_time-error" class="sp-field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="reason" class="sp-label">{{ __('schedules.maintenance.fields.reason') }}</label>
        <input
            id="reason"
            type="text"
            name="reason"
            value="{{ old('reason', $maintenanceSlot->reason ?? '') }}"
            placeholder="{{ __('schedules.maintenance.placeholders.reason') }}"
            required
            aria-invalid="{{ $errors->has('reason') ? 'true' : 'false' }}"
            @error('reason') aria-describedby="reason-error" @enderror
            class="sp-input"
        >
        @error('reason')
            <p id="reason-error" class="sp-field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>
</div>
