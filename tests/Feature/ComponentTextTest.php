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

it('counts the characters of every field with a maxlength', function (string $component, string $text): void {
    $this->withViewErrors([])
        ->blade($component)
        ->assertSee('data-character-count="1200"', false)
        ->assertSeeText($text);
})->with([
    'field' => ['<x-field name="title" maxlength="1200" value="Beach" />', '5 / 1,200'],
    'textarea' => ['<x-textarea name="story" label="Story" maxlength="1200" value="Beach" />', '5 / 1,200'],
]);

it('shows no counter on a field without a maxlength', function (): void {
    $this->withViewErrors([])
        ->blade('<x-field name="title" />')
        ->assertDontSee('data-character-count', false);
});
