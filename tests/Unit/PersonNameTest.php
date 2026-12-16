<?php

declare(strict_types=1);

use App\Models\Donation;
use App\Models\EventParticipant;
use App\Models\User;

it('gives a name its capitals', function (string $typed, string $shown): void {
    $participant = new EventParticipant(['name' => $typed]);

    expect($participant->name)->toBe($shown)
        ->and($participant->getAttributes()['name'])->toBe($shown);
})->with([
    'first and last name' => ['richie jansen', 'Richie Jansen'],
    'Dutch prefix stays small' => ['anna van der berg', 'Anna van der Berg'],
    'double name' => ['anne-marie smit', 'Anne-Marie Smit'],
    'apostrophe' => ["sean o'brien", "Sean O'Brien"],
    'accent' => ['émile bakker', 'Émile Bakker'],
    'own capitals are kept' => ['Ronald McDonald', 'Ronald McDonald'],
    'capital prefix is kept' => ['Mo El Amrani', 'Mo El Amrani'],
    'extra spaces' => ['  richie   jansen ', 'Richie Jansen'],
]);

it('also shows a name with capitals when it was saved without them', function (): void {
    $user = (new User)->setRawAttributes(['first_name' => 'richie', 'last_name' => 'de boer']);
    $donation = (new Donation)->setRawAttributes(['donor_name' => 'richie']);

    expect($user->name)->toBe('Richie de Boer')
        ->and($donation->donor_name)->toBe('Richie')
        ->and((new Donation)->donor_name)->toBeNull();
});
