<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ParticipantStatus;
use App\Models\Event;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JoinEventRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $event = $this->route('event');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('event_participants', 'email')
                    ->where('event_id', $event instanceof Event ? $event->id : null)
                    ->whereNot('status', ParticipantStatus::Cancelled->value),
            ],
            'anonymous' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'You have already signed up for this event.',
        ];
    }

    /**
     * A signed-in supporter joins with the name and email of their account.
     */
    protected function prepareForValidation(): void
    {
        $user = $this->user();

        if ($user !== null) {
            $this->merge(['name' => $user->name, 'email' => $user->email]);
        }
    }
}
