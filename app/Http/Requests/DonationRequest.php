<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DonationRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'amount' => ['bail', 'required', 'string', 'regex:/\A[0-9]{1,6}(?:\.[0-9]{1,2})?\z/', 'numeric', 'min:0.01'],
            'intent' => ['required', 'uuid'],
            'event_id' => ['nullable', 'integer', 'min:1'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['amount.regex' => 'Enter €0.01 to €999999.99 with at most two decimal places.'];
    }

    protected function prepareForValidation(): void
    {
        $amount = $this->input('amount');
        if (is_string($amount)) {
            $this->merge(['amount' => str_replace(',', '.', $amount)]);
        }
    }
}
