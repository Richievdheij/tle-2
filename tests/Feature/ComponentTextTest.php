<?php

declare(strict_types=1);

use Illuminate\Pagination\LengthAwarePaginator;

it('writes the participant count in the singular for one and the plural otherwise', function (int $count, string $text): void {
    $this->blade('<x-participants :count="$count" />', ['count' => $count])
        ->assertSee($text);
})->with([
    'one' => [1, '1 participant'],
    'many' => [40, '40 participants'],
    'none' => [0, '0 participants'],
]);

it('summarises the range of a paginator', function (): void {
    $paginator = new LengthAwarePaginator(range(1, 10), 45, 10, 2);

    $this->blade('<x-pagination :paginator="$paginator" />', ['paginator' => $paginator])
        ->assertSee('11–20 of 45');
});
