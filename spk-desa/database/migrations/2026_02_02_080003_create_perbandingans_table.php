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
        Schema::create('perbandingans', function (Blueprint $table) {
            $table->id();
            $table->string('kriteria_kiri');
            $table->string('kriteria_kanan');
            $table->double('nilai_skala'); // Angka 1-9 dari Pak Kades
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perbandingans');
    }
};
