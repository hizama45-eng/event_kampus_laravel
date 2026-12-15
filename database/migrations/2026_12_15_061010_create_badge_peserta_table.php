<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('badge_peserta', function (Blueprint $table) {
            $table->id();

            $table->foreignId('peserta_id')
                ->unique()
                ->constrained('peserta')
                ->cascadeOnDelete();

            $table->string('kode_badge', 30)->unique();
            $table->string('kategori_tiket', 30);
            $table->string('foto_id')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('badge_peserta');
    }
};