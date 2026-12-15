<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['bill_id', 'amount', 'paid_at', 'method', 'notes'];

    protected $casts = ['paid_at' => 'date'];

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }
}