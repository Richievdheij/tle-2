<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table): void {
            $table->date('next_simulation_on')->nullable()->index();
        });

        Schema::create('subscription_changes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('subscription_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name', 511);
            $table->string('action', 20);
            $table->decimal('old_amount', 8, 2);
            $table->decimal('new_amount', 8, 2);
            $table->string('old_status', 20);
            $table->string('new_status', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_changes');
        Schema::table('subscriptions', function (Blueprint $table): void {
            $table->dropIndex(['next_simulation_on']);
            $table->dropColumn('next_simulation_on');
        });
    }
};
