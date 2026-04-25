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
           Schema::create('setoran_hafalan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_santri')->constrained('santri')->onDelete('cascade');
            $table->foreignId('id_pengurus')->constrained('pengurus')->onDelete('cascade');
            $table->integer('juz');
            $table->string('surat');
            $table->integer('ayat_mulai');
            $table->integer('ayat_selesai');
            $table->date('tanggal_setoran');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setoran_hafalan');
    }
};
