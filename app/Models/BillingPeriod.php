<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', // Prelim, Midterm, PF, Finals
        'amount',
        'semester', // e.g., '2nd Sem AY 2025-2026'
        'order',
        'active',
    ];

    protected $casts = [
        'amount' => 'integer',
        'order' => 'integer',
        'active' => 'boolean',
    ];
}
