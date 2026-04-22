<?php

namespace A2ZWeb\FeatureVoting\Http\Requests;

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateFeatureRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', new Enum(FeatureRequestStatus::class)],
            'admin_response' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
