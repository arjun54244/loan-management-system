<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'loan_amount' => ['required', 'numeric', 'min:1000'],
            'tenure_months' => ['required', 'integer', 'min:1'],
            'purpose' => ['required', 'string', 'max:500'],
        ];
    }
}
