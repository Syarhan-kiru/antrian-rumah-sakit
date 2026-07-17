<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class antrian extends Model
{
    protected $fillable = [
        'tanggal',
        'nomor_urut',
        'nomor_antrian',
        'loket',
        'status',
        'call_token',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}