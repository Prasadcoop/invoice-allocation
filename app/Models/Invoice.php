<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $fillable = [
        'invoice_number',
        'invoice_amount',
        'accepted_amount',
        'accepted_pp_amount',
        'invoice_due_date',
        'allocated_amount',
        'adjusted_amount',
        'invoice_balance',
        'final_pay',
        'allocated_at',
    ];

    protected $casts = [
    'invoice_due_date' => 'date',
    ];
}
