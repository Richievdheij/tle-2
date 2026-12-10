<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This file used to be 0001_01_01_000000_create_users_table, so a database
     * that ran it under that name already has these tables.
     */
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            $this->upgradeExistingUsers();

            return;
        }

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('role', 20)->default('supporter')->comment('supporter, support or admin (PHP enum in the model)');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table): void {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }

    /**
     * Split the old name column into first_name and last_name, and add the role.
     */
    private function upgradeExistingUsers(): void
    {
        if (! Schema::hasColumn('users', 'name')) {
            return;
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 20)->default('supporter')->comment('supporter, support or admin (PHP enum in the model)')->after('id');
            $table->string('first_name')->default('')->after('role');
            $table->string('last_name')->default('')->after('first_name');
        });

        foreach (DB::table('users')->pluck('name', 'id') as $id => $name) {
            [$firstName, $lastName] = array_pad(explode(' ', is_string($name) ? trim($name) : '', 2), 2, '');

            DB::table('users')->where('id', $id)->update(['first_name' => $firstName, 'last_name' => $lastName]);
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->string('first_name')->default(null)->change();
            $table->string('last_name')->default(null)->change();
            $table->dropColumn('name');
        });
    }
};
