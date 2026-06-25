<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Kelas::insert([
            ['nama_kelas' => 'X RPL 1', 'tingkat' => 'X', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'X RPL 2', 'tingkat' => 'X', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'XI RPL 1', 'tingkat' => 'XI', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'XI RPL 2', 'tingkat' => 'XI', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'XII RPL 1', 'tingkat' => 'XII', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'XII RPL 2', 'tingkat' => 'XII', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
