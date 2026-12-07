<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventResult extends Model
{
    //
    protected $fillable = ["event_id", "user_id", "message"];


    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
