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
        Schema::create('warga', function (Blueprint $table) {
            $table->id();
            $table->string('nama_warga');
            $table->string('nik')->unique();
            $table->text('alamat');
            $table->integer('pendapatan');
            $table->integer('jumlah_tanggungan');
            $table->string('status_tempat_tinggal');
            $table->string('kepemilikan_aset');
            $table->string('pekerjaan');
            $table->integer('usia_kepala_keluarga');
            $table->string('dokumen')->nullable();
            $table->enum('status_verifikasi', ['pending', 'diterima', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warga');
    }
};
