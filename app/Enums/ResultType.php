<?php

declare(strict_types=1);

namespace App\Enums;

enum ResultType: string
{
    case Number = 'number';
    case Hours = 'hours';
    case Euro = 'euro';
    case Percent = 'percent';

    public function format(float $amount): string
    {
        $isWhole = floor($amount) === $amount;
        $number = number_format($amount, $isWhole ? 0 : 1);

        return match ($this) {
            self::Number => $number,
            self::Hours => $number.($amount === 1.0 ? ' hr' : ' hrs'),
            self::Euro => '€'.number_format($amount, $isWhole ? 0 : 2),
            self::Percent => $number.'%',
        };
    }

    /**
     * What the type is for, and what the page already counts, so the host does not fill it in twice.
     */
    public function explanation(): string
    {
        return match ($this) {
            self::Number => 'Something you counted yourself. People who took part are already counted.',
            self::Hours => 'Time spent on one task. Volunteer hours and the length of the event are already counted.',
            self::Euro => 'Euros that came in another way than donations. Donations are already counted.',
            self::Percent => 'A share of something you checked yourself.',
        };
    }

    /**
     * An example result: the amount and what it stands for.
     *
     * @return array{amount: int, name: string}
     */
    public function example(): array
    {
        return match ($this) {
            self::Number => ['amount' => 10, 'name' => 'bags of waste collected'],
            self::Hours => ['amount' => 2, 'name' => 'of extra work after the event'],
            self::Euro => ['amount' => 25, 'name' => 'collected on the day'],
            self::Percent => ['amount' => 50, 'name' => 'of the waste recycled'],
        };
    }

    public function max(): int
    {
        return $this === self::Percent ? 1000 : 999999;
    }
}
