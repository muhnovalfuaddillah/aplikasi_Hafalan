<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
          Schema::create('evaluasi_hafalan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_setoran')->constrained('setoran_hafalan')->onDelete('cascade');
            $table->integer('kelancaran'); // Skala 1-100 atau 1-5
            $table->integer('tajwid');    // Skala 1-100 atau 1-5
            $table->integer('ketepatan'); // Skala 1-100 atau 1-5
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluasi_hafalan');
    }
};
