<?php

declare(strict_types=1);

namespace App\Enums;

enum ParticipantStatus: string
{
    case Registered = 'registered';
    case Present = 'present';
    case Cancelled = 'cancelled';
    case NoShow = 'no_show';

    public function label(): string
    {
        return match ($this) {
            self::Registered => 'Joined',
            self::Present => 'Present',
            self::Cancelled => 'Cancelled',
            self::NoShow => 'No-show',
        };
    }

    /**
     * The tone of its <x-tag>.
     */
    public function tone(): string
    {
        return match ($this) {
            self::Registered => 'info',
            self::Present => 'success',
            self::Cancelled => 'neutral',
            self::NoShow => 'error',
        };
    }

    /**
     * The icon of its <x-tag>, for the statuses that are final.
     */
    public function icon(): ?string
    {
        return match ($this) {
            self::Registered => null,
            self::Present => 'check',
            self::Cancelled, self::NoShow => 'close',
        };
    }

    public function tookPart(): bool
    {
        return $this === self::Registered || $this === self::Present;
    }
}
