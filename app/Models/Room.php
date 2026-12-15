<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Room extends Model
{
    protected $fillable = ['kost_id', 'room_number', 'price', 'facilities', 'status'];

    public function kost(): BelongsTo
    {
        return $this->belongsTo(Kost::class);
    }
}