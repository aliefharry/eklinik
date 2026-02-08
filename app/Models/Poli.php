<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // =====================
    // RELATIONS
    // =====================
    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'doctor_poli')
            ->withPivot('is_active')
            ->withTimestamps();
    }

    // teknik ambil data by pivot
    // public function doctors()
    // {
    //     return $this->belongsToMany(Doctor::class, 'doctor_poli')
    //         ->using(DoctorPoli::class)
    //         ->withPivot('is_active')
    //         ->withTimestamps();
    // }
}
