<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ModulPembelajaran;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminUsername = config('services.admin.username');
        $adminPassword = config('services.admin.password');

        if (! $adminPassword) {
            throw new \RuntimeException('Set ADMIN_PASSWORD before running the database seeder.');
        }

        User::updateOrCreate(
            ['username' => $adminUsername],
            ['password' => Hash::make($adminPassword)]
        );

        if (config('app.env') === 'production') {
            return;
        }

        $samples = [
            ['gambar' => 'modul/gambar/default.svg', 'judul_modul' => 'Pengantar Pemrograman Web', 'mata_kuliah' => 'Rekayasa Web', 'jenjang' => 'S1', 'file' => 'modul/file/sample.pdf', 'tahun_terbit' => 2026],
            ['gambar' => 'modul/gambar/default.svg', 'judul_modul' => 'Basis Data Dasar', 'mata_kuliah' => 'Basis Data', 'jenjang' => 'S1', 'file' => 'modul/file/sample.pdf', 'tahun_terbit' => 2025],
        ];

        foreach ($samples as $sample) {
            ModulPembelajaran::create($sample);
        }
    }
}
