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
        Schema::create('pendaftarans', function (Blueprint $table) {

            $table->id();

            // Relasi ke tabel users
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Relasi ke tabel jadwals
            $table->foreignId('jadwal_id')
                ->constrained()
                ->cascadeOnDelete();

            // Nomor antrean
            $table->string('nomor_antrean');

            // Tanggal kunjungan
            $table->date('tanggal_kunjungan');

            // Status
            $table->enum('status', [
                'Menunggu',
                'Selesai'
            ])->default('Menunggu');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};