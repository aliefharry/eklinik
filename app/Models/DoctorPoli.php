<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class DoctorPoli extends Pivot
{
    protected $table = 'doctor_poli';

    protected $fillable = [
        'doctor_id',
        'poli_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
