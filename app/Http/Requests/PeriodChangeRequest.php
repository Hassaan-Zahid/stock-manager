<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PeriodChangeRequest extends FormRequest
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
            'period' => ['required', 'string', 'in:1D,1M,3M,6M,YTD,1Y,3Y,5Y,10Y,MAX'],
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
            'period.required' => 'Period is required.',
            'period.in' => 'Period must be one of: 1D, 1M, 3M, 6M, YTD, 1Y, 3Y, 5Y, 10Y, MAX.',
        ];
    }
}
