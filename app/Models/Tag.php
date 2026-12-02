<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    //
    protected $fillable = ["id", "name"];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function Events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class);
    }
}
