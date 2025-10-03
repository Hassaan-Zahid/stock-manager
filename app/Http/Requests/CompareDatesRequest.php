<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompareDatesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'company' => ['required', 'string', 'max:255'],
            'from_date' => ['required', 'date', 'before_or_equal:to_date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'company.required' => 'Company name is required.',
            'company.string' => 'Company name must be a string.',
            'from_date.required' => 'From date is required.',
            'from_date.date' => 'From date must be a valid date.',
            'from_date.before_or_equal' => 'From date must be before or equal to to date.',
            'to_date.required' => 'To date is required.',
            'to_date.date' => 'To date must be a valid date.',
            'to_date.after_or_equal' => 'To date must be after or equal to from date.',
        ];
    }
}
