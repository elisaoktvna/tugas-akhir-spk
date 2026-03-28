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
        Schema::create('wargas', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->unique();
            $table->string('nama');
            $table->text('alamat');
            $table->string('rt', 3);
            $table->string('rw', 3);

            // Data Riil untuk Input Admin
            $table->bigInteger('c1_pendapatan');
            $table->integer('c2_tanggungan');
            $table->string('c3_status_rumah');
            $table->string('c4_aset');
            $table->string('c5_pekerjaan');
            $table->integer('c6_usia');

            // Bagian Verifikasi Dokumen
            $table->text('dokumen_pendukung')->nullable();
            $table->enum('status_verifikasi', ['pending', 'setuju', 'tolak'])->default('pending');
            $table->text('catatan')->nullable(); // Catatan dari Verifikator

            // Relasi ke User (Siapa yang verifikasi)
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');

            // Skor akhir hasil hitung F-AHP
            $table->double('skor_akhir')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wargas');
    }
};
