<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;

class StoreEventRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'starts_at' => ['required', 'date_format:H:i'],
            'ends_at' => ['required', 'date_format:H:i', 'after:starts_at'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'img_link' => ['required', 'image', 'max:2048'],
            'goal' => ['required', 'string', 'max:255'],
            'impact' => ['required', 'string', 'max:500'],
            'tags' => ['array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date.after_or_equal' => 'Choose today or a day in the future.',
            'ends_at.after' => 'The end time must be after the start time.',
        ];
    }

    public function startsAt(): Carbon
    {
        return Date::parse($this->string('date').' '.$this->string('starts_at'));
    }

    public function endsAt(): Carbon
    {
        return Date::parse($this->string('date').' '.$this->string('ends_at'));
    }

    public function coverImage(): UploadedFile
    {
        $image = $this->file('img_link');
        abort_unless($image instanceof UploadedFile, 422);

        return $image;
    }
}
