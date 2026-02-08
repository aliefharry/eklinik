<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'user_id',
        'doctor_code',
        'sip_number',
        'specialization_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // =====================
    // RELATIONS
    // =====================

    // relasi ke user (login)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // relasi ke spesialis
    public function specialization()
    {
        return $this->belongsTo(DoctorSpecialization::class, 'specialization_id');
    }

    // relasi ke poli (many to many)
    // public function polies()
    // {
    //     return $this->belongsToMany(Poli::class, 'doctor_poli')
    //         ->withPivot('is_active')
    //         ->withTimestamps();
    // }

    // teknik ambil data by pivot
    public function polies()
    {
        return $this->belongsToMany(Poli::class, 'doctor_poli')
            ->using(DoctorPoli::class)   // ⬅️ DI SINI
            ->withPivot('is_active')
            ->withTimestamps();
    }

    // doctor code generate
    protected static function booted()
    {
        static::creating(function ($doctor) {
            $year = now()->format('y');
            $doctor->doctor_code = 'DR' . $year . str_pad(Doctor::count() + 1, 4, '0', STR_PAD_LEFT);
        });
    }
}