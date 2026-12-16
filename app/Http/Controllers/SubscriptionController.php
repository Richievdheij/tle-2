<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\ChangeSubscription;
use App\Http\Requests\SubscriptionRequest;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\RedirectResponse;

class SubscriptionController extends Controller
{
    public function update(SubscriptionRequest $request, Subscription $subscription, #[CurrentUser] User $user, ChangeSubscription $change): RedirectResponse
    {
        $action = $request->string('action')->toString();
        $change->handle($subscription, $user, $action, $action === 'amount' ? $request->string('amount')->toString() : '');
        $return = $user->id === $subscription->user_id
            ? to_route('donations.index')
            : to_route('support.donations.show', $subscription->user_id);

        return $return->with('status', match ($action) {
            'cancel' => 'Monthly donation cancelled. Previous donations are still in the history.',
            'pause' => 'Monthly donation paused.',
            'resume' => 'Monthly donation resumed.',
            default => 'Monthly amount updated. Previous donations are unchanged.',
        });
    }
}
