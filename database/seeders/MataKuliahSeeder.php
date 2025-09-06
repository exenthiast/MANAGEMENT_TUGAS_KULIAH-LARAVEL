<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mata_kuliah')->insert([
            ['kode_mk' => 'IF101', 'nama_mk' => 'Pemrograman Dasar'],
            ['kode_mk' => 'IF102', 'nama_mk' => 'Struktur Data'],
            ['kode_mk' => 'IF103', 'nama_mk' => 'Basis Data'],
        ]);
    }
}
