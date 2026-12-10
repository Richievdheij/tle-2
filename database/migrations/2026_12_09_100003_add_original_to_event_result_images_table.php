<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * The original stays, so the host can choose another part of the photo later.
     */
    public function up(): void
    {
        Schema::table('event_result_images', function (Blueprint $table): void {
            $table->string('original_path')->nullable()->after('path');
            $table->json('crop')->nullable()->after('original_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_result_images', function (Blueprint $table): void {
            $table->dropColumn(['original_path', 'crop']);
        });
    }
};
