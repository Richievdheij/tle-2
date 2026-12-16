<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('donations:simulate')]
#[Description('Record one simulated gift per due monthly demo plan')]
final class SimulateDonations extends Command
{
    public function handle(): void
    {
        foreach (Subscription::due()->lazyById() as $plan) {
            $plan->getConnection()->transaction(function () use ($plan): void {
                $due = Subscription::due()->lockForUpdate()->find($plan->id);
                if ($due === null) {
                    return;
                }

                $due->donations()->create([
                    'user_id' => $due->user_id, 'amount' => $due->amount,
                    'status' => 'simulated', 'is_anonymous' => false,
                ]);
                $due->next_simulation_on = today()->addMonthNoOverflow();
                $due->save();
            });
        }
    }
}
