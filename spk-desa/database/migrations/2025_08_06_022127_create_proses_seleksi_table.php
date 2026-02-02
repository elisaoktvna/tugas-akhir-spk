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
        Schema::create('proses_seleksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_warga')->constrained('warga');
            $table->float('nilai_total_fuzzy');
            $table->dateTime('tanggal')->default(now());
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proses_seleksi');
    }
};
