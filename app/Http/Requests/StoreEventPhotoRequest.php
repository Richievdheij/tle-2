<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Event;
use App\Models\EventResult;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

class StoreEventPhotoRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $event = $this->route('event');
        $left = EventResult::MAX_PHOTOS - ($event instanceof Event ? $event->photos()->count() : 0);

        return [
            'photos' => ['required', 'array', 'max:'.max(0, $left)],
            'photos.*' => ['bail', 'file', 'mimes:jpg,png', 'max:10240', 'dimensions:max_width=4500,max_height=4500'],
            'crops' => ['array'],
            ...self::cropRules('crops.*'),
        ];
    }

    /**
     * The part of a photo to show, as fractions of the photo: the left and top edge, and the width.
     *
     * @return array<string, list<string>>
     */
    public static function cropRules(string $key, string $presence = 'nullable'): array
    {
        return [
            $key => [$presence, 'array'],
            "{$key}.x" => ["required_with:{$key}", 'numeric', 'between:0,1'],
            "{$key}.y" => ["required_with:{$key}", 'numeric', 'between:0,1'],
            "{$key}.width" => ["required_with:{$key}", 'numeric', 'gt:0', 'lte:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photos.required' => 'Choose a photo first.',
            'photos.max' => 'You can add up to '.EventResult::MAX_PHOTOS.' photos.',
            'photos.*.uploaded' => 'This photo is too large to upload.',
            'photos.*.mimes' => 'Use a JPG or PNG photo.',
            'photos.*.max' => 'A photo can be 10 MB at most.',
            'photos.*.dimensions' => 'A photo can be 4500 pixels wide or high at most.',
        ];
    }

    /**
     * @return list<UploadedFile>
     */
    public function photos(): array
    {
        return array_values(Arr::wrap($this->file('photos')));
    }

    /**
     * @return array{x: float, y: float, width: float}|null
     */
    public function crop(int $index): ?array
    {
        if (! $this->has("crops.{$index}")) {
            return null;
        }

        return [
            'x' => $this->float("crops.{$index}.x"),
            'y' => $this->float("crops.{$index}.y"),
            'width' => $this->float("crops.{$index}.width"),
        ];
    }
}
