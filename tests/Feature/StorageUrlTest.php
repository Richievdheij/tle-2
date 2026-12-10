<?php

declare(strict_types=1);

it('links stored photos from the site root when APP_URL has no http://', function (): void {
    $_SERVER['APP_URL'] = 'example.test';

    try {
        $filesystems = require config_path('filesystems.php');
    } finally {
        unset($_SERVER['APP_URL']);
    }

    expect($filesystems['disks']['public']['url'])->toBe('http://example.test/storage');
});
