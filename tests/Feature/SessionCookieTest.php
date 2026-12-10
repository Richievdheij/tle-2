<?php

declare(strict_types=1);

it('only makes the session cookie secure when the site runs on https', function (string $appUrl, bool $secure): void {
    $_SERVER['APP_URL'] = $appUrl;
    $_SERVER['SESSION_SECURE_COOKIE'] = 'true';

    try {
        $session = require config_path('session.php');
    } finally {
        unset($_SERVER['APP_URL'], $_SERVER['SESSION_SECURE_COOKIE']);
    }

    expect($session['secure'])->toBe($secure);
})->with([
    'plain http' => ['example.test', false],
    'https' => ['https://example.test', true],
]);
