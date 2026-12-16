<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    public const CATEGORIES = ['Listrik', 'Air', 'Internet', 'Perawatan', 'Kebersihan', 'Gaji', 'Lainnya'];

    protected $fillable = ['category', 'description', 'amount', 'spent_at'];

    protected $casts = ['spent_at' => 'date'];
}