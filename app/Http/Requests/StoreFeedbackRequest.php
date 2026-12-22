<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreFeedbackRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === "customer";
    }

    public function rules(): array
    {
        return [
            'rating'   => ['required', 'integer', 'min:1', 'max:5'],
            'category' => ['required', 'in:general,facility,booking,app'],
            'subject'  => ['required', 'string', 'min:5', 'max:120'],
            'message'  => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required'   => __('feedback.val_rating_required'),
            'rating.min'        => __('feedback.val_rating_range'),
            'rating.max'        => __('feedback.val_rating_range'),
            'category.required' => __('feedback.val_category_required'),
            'subject.required'  => __('feedback.val_subject_required'),
            'subject.min'       => __('feedback.val_subject_min'),
            'message.required'  => __('feedback.val_message_required'),
            'message.min'       => __('feedback.val_message_min'),
        ];
    }
}
