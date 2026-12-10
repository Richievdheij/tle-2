<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEventPhotoRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...StoreEventPhotoRequest::cropRules('crop', 'required'),
            'cover' => ['boolean'],
        ];
    }

    /**
     * @return array{x: float, y: float, width: float}
     */
    public function crop(): array
    {
        return [
            'x' => $this->float('crop.x'),
            'y' => $this->float('crop.y'),
            'width' => $this->float('crop.width'),
        ];
    }
}
