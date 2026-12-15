<?php

declare(strict_types=1);

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * A person's name with capitals, also when it was typed or saved without them.
 *
 * @implements CastsAttributes<string, string>
 */
class PersonName implements CastsAttributes
{
    /** Words that stay small in a Dutch name, such as "van der" in "Anna van der Berg". */
    private const array PREFIXES = ['van', 'von', 'der', 'den', 'de', 'het', "'t", 'ten', 'ter', 'te', 'op', 'in'];

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return is_string($value) ? $this->capitalise($value) : null;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return is_string($value) ? $this->capitalise($value) : null;
    }

    /**
     * Only raises the first letters, so capitals someone typed, as in "McDonald", stay.
     */
    private function capitalise(string $name): string
    {
        $words = preg_split('/\s+/u', trim($name)) ?: [];

        return implode(' ', array_map(fn (string $word): string => in_array($word, self::PREFIXES, true)
            ? $word
            : (string) preg_replace_callback("/(?:^\p{L}['’]|^|-)\p{Ll}/u", fn (array $match): string => mb_strtoupper($match[0]), $word), $words));
    }
}
