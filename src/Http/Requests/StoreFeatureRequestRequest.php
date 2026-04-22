<?php

namespace A2ZWeb\FeatureVoting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeatureRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:160'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }
}
