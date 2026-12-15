<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workshop', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sesi', 20)->unique();
            $table->string('judul_workshop');
            $table->string('pembicara');
            $table->unsignedInteger('kuota');
            $table->string('poster')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshop');
    }
};