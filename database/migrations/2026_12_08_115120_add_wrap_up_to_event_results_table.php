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
     * A draft can be empty, so the message becomes nullable.
     */
    public function up(): void
    {
        Schema::table('event_results', function (Blueprint $table): void {
            $table->text('summary')->nullable()->after('event_id');
            $table->text('message')->nullable()->change();
            $table->json('own_results')->nullable()->after('message');
            $table->boolean('donations_open')->default(true)->after('own_results');
            $table->timestamp('recipients_chosen_at')->nullable()->after('donations_open');
            $table->timestamp('published_at')->nullable()->after('recipients_chosen_at');
        });

        Schema::table('event_participants', function (Blueprint $table): void {
            $table->boolean('gets_thank_you')->default(true)->after('show_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_participants', function (Blueprint $table): void {
            $table->dropColumn('gets_thank_you');
        });

        DB::table('event_results')->whereNull('message')->update(['message' => '']);

        Schema::table('event_results', function (Blueprint $table): void {
            $table->dropColumn(['summary', 'own_results', 'donations_open', 'recipients_chosen_at', 'published_at']);
            $table->text('message')->nullable(false)->change();
        });
    }
};
