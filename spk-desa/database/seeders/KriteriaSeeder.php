<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kriterias = [
            ['kode' => 'C1', 'nama' => 'Pendapatan'],
            ['kode' => 'C2', 'nama' => 'Jumlah Tanggungan'],
            ['kode' => 'C3', 'nama' => 'Status Tempat Tinggal'],
            ['kode' => 'C4', 'nama' => 'Kepemilikan Aset'],
            ['kode' => 'C5', 'nama' => 'Pekerjaan'],
            ['kode' => 'C6', 'nama' => 'Usia Kepala Keluarga'],
        ];

        foreach ($kriterias as $k) {
            DB::table('kriterias')->updateOrInsert(
                ['kode' => $k['kode']],
                [
                    'nama' => $k['nama'],
                    'bobot' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
