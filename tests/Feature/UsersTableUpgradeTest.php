<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * The users migration was renamed after people had already run it, so Laravel
 * runs it again on their database. It has to upgrade the table that is there.
 * Its own in-memory connection, so the schema of the other tests stays intact.
 */

beforeEach(function (): void {
    config()->set('database.connections.existing', [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
        'foreign_key_constraints' => true,
    ]);

    $schema = Schema::connection('existing');

    $schema->create('users', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        $table->rememberToken();
        $table->timestamps();
    });
    $schema->create('password_reset_tokens', function (Blueprint $table): void {
        $table->string('email')->primary();
    });
    $schema->create('sessions', function (Blueprint $table): void {
        $table->string('id')->primary();
    });
});

afterEach(function (): void {
    DB::purge('existing');
});

it('upgrades an existing users table and keeps the accounts', function (): void {
    DB::connection('existing')->table('users')->insert([
        ['name' => 'Ada van Lovelace', 'email' => 'ada@example.com', 'password' => 'secret'],
        ['name' => 'Plato', 'email' => 'plato@example.com', 'password' => 'secret'],
    ]);

    expect(Artisan::call('migrate', ['--database' => 'existing', '--force' => true]))->toBe(0)
        ->and(Schema::connection('existing')->hasColumn('users', 'name'))->toBeFalse()
        ->and(Schema::connection('existing')->hasTable('events'))->toBeTrue();

    $users = DB::connection('existing')->table('users')->orderBy('id')->get(['first_name', 'last_name', 'role', 'email']);

    expect($users->map(fn (stdClass $user): array => (array) $user)->all())->toBe([
        ['first_name' => 'Ada', 'last_name' => 'van Lovelace', 'role' => 'supporter', 'email' => 'ada@example.com'],
        ['first_name' => 'Plato', 'last_name' => '', 'role' => 'supporter', 'email' => 'plato@example.com'],
    ]);
});
