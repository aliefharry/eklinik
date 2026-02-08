<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DoctorSpecialization;

class DoctorSpecializationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DoctorSpecialization::insert([
            ['name' => 'Dokter Umum', 'is_active' => true],
            ['name' => 'Spesialis Anak', 'is_active' => true],
            ['name' => 'Spesialis Penyakit Dalam', 'is_active' => true],
        ]);
    }
}
