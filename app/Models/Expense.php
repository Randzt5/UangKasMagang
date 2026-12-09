<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'amount',
        'date',
        'proof_file',
        'proof_type',
    ];

    protected $casts = [
        'amount' => 'integer',
        'date' => 'date',
    ];
}
