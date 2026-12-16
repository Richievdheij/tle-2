<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

final class ChangeSubscription
{
    public function handle(Subscription $subscription, User $actor, string $action, string $amount): void
    {
        $subscription->getConnection()->transaction(function () use ($subscription, $actor, $action, $amount): void {
            $plan = Subscription::query()->lockForUpdate()->findOrFail($subscription->id);
            Gate::forUser($actor)->authorize('update', $plan);
            $status = $plan->status;
            $previous = $plan->amount;

            if (! in_array($status, ['active', 'paused'], true)) {
                throw ValidationException::withMessages(['action' => 'This monthly donation has ended.'])->errorBag($plan->errorBag());
            }

            match (true) {
                $action === 'amount' => $plan->amount = $amount,
                $action === 'pause' && $status === 'active' => $plan->status = 'paused',
                $action === 'resume' && $status === 'paused' => $plan->status = 'active',
                $action === 'cancel' => $plan->status = 'cancelled',
                default => throw ValidationException::withMessages(['action' => 'This change is no longer available.'])->errorBag($plan->errorBag()),
            };

            if ($plan->amount === $previous && $plan->status === $status) {
                throw ValidationException::withMessages(['amount' => 'Choose a different amount.'])->errorBag($plan->errorBag());
            }

            if ($action === 'resume' && $plan->next_simulation_on !== null) {
                $plan->next_simulation_on = today()->addMonthNoOverflow();
            }

            $plan->save();
            $plan->changes()->create([
                'actor_id' => $actor->id, 'actor_name' => $actor->name, 'action' => $action,
                'old_amount' => $previous, 'new_amount' => $plan->amount,
                'old_status' => $status, 'new_status' => $plan->status,
            ]);
        });
    }
}
