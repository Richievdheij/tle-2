<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::create('event_result_images', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('event_result_id');
            $table->foreign('event_result_id')->references('id')->on('event_results');
            $table->string('path', 255);
            $table->unsignedSmallInteger('position');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_result_images');
    }
};
