<?php

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('Open event-page and check content', function (): void {
    get('/events')
        ->assertOk()
        ->assertSee('Events');
});


it('Apply filters and check results', function (): void {
    get('/events?searchValue=Beach')
        ->assertOk()
        ->assertSee('Events');
});

it('Apply multiple filters and check results', function (): void {
    get('https://tle-2.test/events?searchValue=beach&tags%5B%5D=Cleanup')
        ->assertOk()
        ->assertSee('Events')
        ->assertSee('Cleanup')
        ->assertDontSee('Beach');
});

it('Check no results', function (): void {
    get('/events?searchValue=testNoResult')
        ->assertOk()
        ->assertSee('Events');
});
