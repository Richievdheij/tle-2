<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Subscription;
use Illuminate\Foundation\Http\FormRequest;

class SubscriptionRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'action' => ['required', 'in:amount,pause,resume,cancel'],
            'amount' => ['exclude_unless:action,amount', ...DonationRequest::AMOUNT_RULES],
            'confirm' => ['exclude_unless:action,cancel', 'accepted'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $subscription = $this->route('subscription');
        if ($subscription instanceof Subscription) {
            $this->errorBag = $subscription->errorBag();
        }

        $amount = $this->input('amount');
        if (is_string($amount)) {
            $this->merge(['amount' => str_replace(',', '.', $amount)]);
        }
    }
}
