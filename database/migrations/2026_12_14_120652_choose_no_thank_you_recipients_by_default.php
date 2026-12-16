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
     * Nobody gets the thank-you until the host chooses, so it is never sent to everyone by accident.
     */
    public function up(): void
    {
        Schema::table('event_participants', function (Blueprint $table): void {
            $table->boolean('gets_thank_you')->default(false)->change();
        });

        DB::table('event_participants')
            ->whereNotIn('event_id', DB::table('event_results')->whereNotNull('recipients_chosen_at')->select('event_id'))
            ->update(['gets_thank_you' => false]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_participants', function (Blueprint $table): void {
            $table->boolean('gets_thank_you')->default(true)->change();
        });
    }
};
