<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;
    //
    protected $fillable = ["id", "name"];

    public function Events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class);
    }
}
