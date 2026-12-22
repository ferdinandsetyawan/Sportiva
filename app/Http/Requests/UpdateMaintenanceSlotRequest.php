<?php

namespace App\Http\Requests;

use App\Models\MaintenanceSlot;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateMaintenanceSlotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_ADMIN, User::ROLE_STAFF) ?? false;
    }

    public function rules(): array
    {
        return [
            'facility_id' => [
                'required',
                'integer',
                Rule::exists('facilities', 'id')->whereNull('deleted_at'),
            ],
            'maintenance_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'reason' => ['required', 'string', 'max:255'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                /** @var MaintenanceSlot|null $slot */
                $slot = $this->route('maintenance_slot');

                $overlaps = MaintenanceSlot::hasOverlap(
                    (int) $this->input('facility_id'),
                    (string) $this->input('maintenance_date'),
                    (string) $this->input('start_time'),
                    (string) $this->input('end_time'),
                    $slot?->id,
                );

                if ($overlaps) {
                    $validator->errors()->add('start_time', __('schedules.validation.overlap'));
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'facility_id' => __('schedules.maintenance.fields.facility_id'),
            'maintenance_date' => __('schedules.maintenance.fields.maintenance_date'),
            'start_time' => __('schedules.maintenance.fields.start_time'),
            'end_time' => __('schedules.maintenance.fields.end_time'),
            'reason' => __('schedules.maintenance.fields.reason'),
        ];
    }
}
