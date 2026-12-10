<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * @property array{x: float, y: float, width: float}|null $crop
 * @property-read string $url
 * @property-read string $original_url
 */
#[Fillable(['event_result_id', 'path', 'original_path', 'crop', 'position'])]
class EventResultImage extends Model
{
    /**
     * @return BelongsTo<EventResult, $this>
     */
    public function result(): BelongsTo
    {
        return $this->belongsTo(EventResult::class, 'event_result_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'crop' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::deleted(fn (self $image): bool => Storage::disk('public')->delete(array_filter([$image->path, $image->original_path])));
    }

    /**
     * @return Attribute<string, never>
     */
    protected function url(): Attribute
    {
        return Attribute::get(fn (): string => Storage::disk('public')->url($this->path));
    }

    /**
     * @return Attribute<string, never>
     */
    protected function originalUrl(): Attribute
    {
        return Attribute::get(fn (): string => Storage::disk('public')->url($this->original_path ?? $this->path));
    }
}
