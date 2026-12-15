<?php

namespace Tests\Feature;

use App\Models\ModulPembelajaran;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ModulPembelajaranTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_is_accessible(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Modul Pembelajaran');
    }

    public function test_admin_page_requires_login(): void
    {
        $this->get(route('admin.modul.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_login_create_validate_update_and_delete_module(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        $this->post(route('login.post'), [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.modul.index'));

        $this->post(route('admin.modul.store'), [
            'judul_modul' => '',
            'mata_kuliah' => 'Rekayasa Web',
            'jenjang' => 'S1',
            'tahun_terbit' => 2026,
            'gambar' => UploadedFile::fake()->image('cover.jpg'),
            'file' => UploadedFile::fake()->create('modul.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('judul_modul');

        $this->post(route('admin.modul.store'), [
            'judul_modul' => 'Laravel 12',
            'mata_kuliah' => 'Rekayasa Web',
            'jenjang' => 'S1',
            'tahun_terbit' => 2026,
            'gambar' => UploadedFile::fake()->image('cover.jpg'),
            'file' => UploadedFile::fake()->create('modul.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('admin.modul.index'));

        $modul = ModulPembelajaran::where('judul_modul', 'Laravel 12')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.modul.update', $modul), [
            'judul_modul' => 'Laravel 12 Lanjutan',
            'mata_kuliah' => 'Pemrograman Web',
            'jenjang' => 'D3',
            'tahun_terbit' => 2025,
        ])->assertRedirect(route('admin.modul.index'));

        $this->assertDatabaseHas('modul_pembelajarans', [
            'id_modul' => $modul->id_modul,
            'judul_modul' => 'Laravel 12 Lanjutan',
        ]);

        $this->actingAs($admin)->delete(route('admin.modul.destroy', $modul))
            ->assertRedirect(route('admin.modul.index'));

        $this->assertDatabaseMissing('modul_pembelajarans', [
            'id_modul' => $modul->id_modul,
        ]);
    }

    public function test_admin_can_export_pdf(): void
    {
        $admin = User::factory()->create();
        ModulPembelajaran::create([
            'gambar' => 'modul/gambar/default.svg',
            'judul_modul' => 'Modul Uji Ekspor',
            'mata_kuliah' => 'Rekayasa Web',
            'jenjang' => 'S1',
            'file' => 'modul/file/sample.pdf',
            'tahun_terbit' => 2026,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.modul.export-pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'attachment; filename=laporan-modul-pembelajaran.pdf');

        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_module_uploads_use_the_configured_storage_disk(): void
    {
        Storage::fake('s3');
        config(['filesystems.upload_disk' => 's3']);

        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.modul.store'), [
            'judul_modul' => 'Modul pada Object Storage',
            'mata_kuliah' => 'Rekayasa Web',
            'jenjang' => 'S1',
            'tahun_terbit' => 2026,
            'gambar' => UploadedFile::fake()->image('cover.jpg'),
            'file' => UploadedFile::fake()->create('modul.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('admin.modul.index'));

        $modul = ModulPembelajaran::where('judul_modul', 'Modul pada Object Storage')->firstOrFail();

        Storage::disk('s3')->assertExists($modul->gambar);
        Storage::disk('s3')->assertExists($modul->file);
    }

    public function test_database_seeder_uses_configured_admin_credentials(): void
    {
        config([
            'services.admin.username' => 'seeded_admin',
            'services.admin.password' => 'test-password',
        ]);

        $this->seed(DatabaseSeeder::class);

        $user = User::where('username', 'seeded_admin')->firstOrFail();

        $this->assertTrue(Hash::check('test-password', $user->password));
    }

    public function test_database_seeder_does_not_add_sample_modules_in_production(): void
    {
        config([
            'app.env' => 'production',
            'services.admin.username' => 'production_admin',
            'services.admin.password' => 'test-password',
        ]);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['username' => 'production_admin']);
        $this->assertDatabaseCount('modul_pembelajarans', 0);
    }
}
