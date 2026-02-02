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
        Schema::create('perangkingan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_proses_seleksi')->constrained('proses_seleksi');
            $table->foreignId('id_warga')->constrained('warga');
            $table->float('nilai_warga');
            $table->enum('status', ['layak', 'tidak layak']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perangkingan');
    }
};
