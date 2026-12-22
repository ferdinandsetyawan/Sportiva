<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
            ],
            'name' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'price_per_hour' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => __('facilities.fields.category_id'),
            'name' => __('facilities.fields.name'),
            'location' => __('facilities.fields.location'),
            'address' => __('facilities.fields.address'),
            'price_per_hour' => __('facilities.fields.price_per_hour'),
            'capacity' => __('facilities.fields.capacity'),
            'photo' => __('facilities.fields.photo'),
            'description' => __('facilities.fields.description'),
            'is_active' => __('facilities.fields.is_active'),
        ];
    }
}
