<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ResultType;
use App\Models\EventResult;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WrapUpRequest extends FormRequest
{
    private const int MAX_DRAFT = 10000;

    /**
     * The Publish button sends "publish", the "Yes, publish" button in the confirmation sends "confirm".
     */
    public function isPublishing(): bool
    {
        return in_array($this->input('action'), ['publish', 'confirm'], true);
    }

    public function isConfirmed(): bool
    {
        return $this->input('action') === 'confirm';
    }

    /**
     * @return array<string, mixed>
     */
    public function attributesToSave(): array
    {
        return [
            ...$this->safe()->only(['summary', 'message', 'own_results']),
            'donations_open' => $this->boolean('donations_open'),
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isPublishing = $this->isPublishing();
        $presence = $isPublishing ? 'required' : 'nullable';

        return [
            'action' => ['required', Rule::in(['draft', 'publish', 'confirm'])],
            'summary' => [$presence, 'string', 'max:'.($isPublishing ? EventResult::MAX_SUMMARY : self::MAX_DRAFT)],
            'message' => [$presence, 'string', 'max:'.($isPublishing ? EventResult::MAX_MESSAGE : self::MAX_DRAFT)],
            'donations_open' => ['boolean'],
            'cover' => ['integer'],
            'recipients' => ['array'],
            'recipients.*' => ['integer'],
            'own_results' => ['array', 'max:'.EventResult::MAX_OWN_RESULTS],
            'own_results.*.name' => [$presence, 'string', 'min:3', 'max:'.EventResult::MAX_NAME],
            'own_results.*.type' => ['required', Rule::enum(ResultType::class)],
            'own_results.*.amount' => ['bail', $presence, 'numeric', 'decimal:0,1', 'gt:0', $this->withinTypeLimit()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'summary.required' => 'Tell in a few words what you did together.',
            'message.required' => 'Write a thank-you before you publish.',
            'own_results.*.name.required' => 'Describe your result.',
            'own_results.*.name.min' => 'Use at least 3 characters.',
            'own_results.*.name.max' => 'Use at most '.EventResult::MAX_NAME.' characters.',
            'own_results.*.amount.required' => 'Fill in an amount.',
            'own_results.*.amount.numeric' => 'Fill in a number.',
            'own_results.*.amount.decimal' => 'Use at most one decimal.',
            'own_results.*.amount.gt' => 'Fill in a number above 0.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // A browser sends a line break as two characters, which would count double.
        foreach (['summary', 'message'] as $key) {
            $this->merge([$key => $this->string($key)->replace("\r\n", "\n")->toString() ?: null]);
        }

        $this->merge([
            'own_results' => $this->collect('own_results')
                ->filter(fn (mixed $result): bool => filled(data_get($result, 'name')) || filled(data_get($result, 'amount')))
                ->values()
                ->all(),
        ]);
    }

    private function withinTypeLimit(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $type = $this->enum(str_replace('.amount', '.type', $attribute), ResultType::class) ?? ResultType::Number;

            if ($value > $type->max()) {
                $fail('Fill in '.$type->format($type->max()).' at most.');
            }
        };
    }
}
