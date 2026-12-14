<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ModulPembelajaran;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        $samples = [
            ['gambar' => 'modul/gambar/default.svg', 'judul_modul' => 'Pengantar Pemrograman Web', 'mata_kuliah' => 'Rekayasa Web', 'jenjang' => 'S1', 'file' => 'modul/file/sample.pdf', 'tahun_terbit' => 2026],
            ['gambar' => 'modul/gambar/default.svg', 'judul_modul' => 'Basis Data Dasar', 'mata_kuliah' => 'Basis Data', 'jenjang' => 'S1', 'file' => 'modul/file/sample.pdf', 'tahun_terbit' => 2025],
        ];

        foreach ($samples as $sample) {
            ModulPembelajaran::create($sample);
        }
    }
}
