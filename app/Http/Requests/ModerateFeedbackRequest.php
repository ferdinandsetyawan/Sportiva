<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ModerateFeedbackRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === "admin";
    }

    public function rules(): array
    {
        return [
            'status'      => ['required', 'in:pending,approved,rejected'],
            'admin_reply' => ['nullable', 'string', 'max:500'],
        ];
    }
}
