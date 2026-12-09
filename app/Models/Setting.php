<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_name',
        'bank_name',
        'account_number',
        'account_holder',
        'default_amount',
    ];

    protected $casts = [
        'default_amount' => 'integer',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'group_name' => 'Kas Anak Magang',
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder' => 'Nama Pemilik Rekening',
            'default_amount' => 50000,
        ]);
    }
}
