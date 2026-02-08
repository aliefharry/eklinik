<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();

            // relasi ke user (nullable, karena dokter bisa belum login)
            $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            $table->string('doctor_code')->unique(); // DR-0001
            $table->string('full_name');
            $table->enum('gender', ['M', 'F']);
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('sip_number')->nullable();

            // relasi spesialis
            $table->foreignId('specialization_id')
                ->constrained('doctor_specializations')
                ->restrictOnDelete();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};

