<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['actor_id', 'actor_name', 'action', 'old_amount', 'new_amount', 'old_status', 'new_status'])]
class SubscriptionChange extends Model
{
    protected function casts(): array
    {
        return ['old_amount' => 'decimal:2', 'new_amount' => 'decimal:2'];
    }
}
