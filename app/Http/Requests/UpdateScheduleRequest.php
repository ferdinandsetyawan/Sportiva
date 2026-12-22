<?php

namespace App\Http\Requests;

use App\Models\FacilitySchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_ADMIN, User::ROLE_STAFF) ?? false;
    }

    public function rules(): array
    {
        /** @var FacilitySchedule|null $schedule */
        $schedule = $this->route('schedule');

        return [
            'facility_id' => [
                'required',
                'integer',
                Rule::exists('facilities', 'id')->whereNull('deleted_at'),
            ],
            'day_of_week' => [
                'required',
                'integer',
                'between:1,7',
                Rule::unique('facility_schedules', 'day_of_week')
                    ->where(fn ($query) => $query->where('facility_id', $this->input('facility_id')))
                    ->ignore($schedule?->id),
            ],
            'is_open' => ['nullable', 'boolean'],
            'open_time' => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i', 'after:open_time'],
            'peak_start_time' => ['nullable', 'date_format:H:i', 'required_with:peak_end_time,peak_price_per_hour'],
            'peak_end_time' => ['nullable', 'date_format:H:i', 'required_with:peak_start_time,peak_price_per_hour'],
            'peak_price_per_hour' => [
                'nullable',
                'integer',
                'min:1000',
                'max:100000000',
                'required_with:peak_start_time,peak_end_time',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $open = (string) $this->input('open_time');
                $close = (string) $this->input('close_time');

                $openAt = Carbon::createFromFormat('H:i', $open);
                $closeAt = Carbon::createFromFormat('H:i', $close);

                if ($closeAt->diffInMinutes($openAt, true) < 60) {
                    $validator->errors()->add('close_time', __('schedules.validation.min_one_hour'));
                }

                $peakStart = $this->input('peak_start_time');
                $peakEnd = $this->input('peak_end_time');

                if (! empty($peakStart) && ! empty($peakEnd)) {
                    if ($peakEnd <= $peakStart) {
                        $validator->errors()->add('peak_end_time', __('schedules.validation.peak_end_after_start'));
                    } elseif ($peakStart < $open || $peakEnd > $close) {
                        $validator->errors()->add('peak_start_time', __('schedules.validation.peak_outside_hours'));
                    }
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'day_of_week.unique' => __('schedules.validation.duplicate_day'),
        ];
    }

    public function attributes(): array
    {
        return [
            'facility_id' => __('schedules.fields.facility_id'),
            'day_of_week' => __('schedules.fields.day_of_week'),
            'is_open' => __('schedules.fields.is_open'),
            'open_time' => __('schedules.fields.open_time'),
            'close_time' => __('schedules.fields.close_time'),
            'peak_start_time' => __('schedules.fields.peak_start_time'),
            'peak_end_time' => __('schedules.fields.peak_end_time'),
            'peak_price_per_hour' => __('schedules.fields.peak_price_per_hour'),
        ];
    }
}
