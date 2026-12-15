<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrasi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('peserta_id')
                ->constrained('peserta')
                ->cascadeOnDelete();

            $table->foreignId('workshop_id')
                ->constrained('workshop')
                ->cascadeOnDelete();

            $table->date('tanggal_daftar');
            $table->string('status_hadir', 20)->default('Terdaftar');

            $table->unique(['peserta_id', 'workshop_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrasi');
    }
};