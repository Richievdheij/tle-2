<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('database seeder creates the expected tags', function () {
    /** @var \Tests\TestCase $this */

    $this->seed();

    $this->assertDatabaseHas('tags', [
        'name' => 'Clean up',
    ]);

    $this->assertDatabaseHas('tags', [
        'name' => 'Collection',
    ]);
});
