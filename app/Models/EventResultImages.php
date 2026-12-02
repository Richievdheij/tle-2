<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventResultImages extends Model
{
    //
    protected $fillable = ["event_result_id", "path", "position"];
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
