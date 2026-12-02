<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UKSkatelizerTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugas = User::create([
            'name' => 'Petugas UKS',
            'email' => 'petugas@ukskatelizer.test',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
        ]);
    }

    public function test_guest_is_redirected_to_login_for_protected_routes(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/siswas')->assertRedirect('/login');
        $this->get('/obats')->assertRedirect('/login');
        $this->get('/kunjungans')->assertRedirect('/login');
        $this->get('/users')->assertRedirect('/login');
    }

    public function test_public_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_petugas_can_login_and_logout(): void
    {
        $this->post('/login', [
            'email' => 'petugas@ukskatelizer.test',
            'password' => 'password123',
        ])->assertRedirect('/');
        $this->assertAuthenticatedAs($this->petugas);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $this->post('/login', [
            'email' => 'petugas@ukskatelizer.test',
            'password' => 'salah123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_petugas_can_crud_siswa_obat_kunjungan_and_export_pdf_excel(): void
    {
        $this->actingAs($this->petugas);

        // Create Siswa
        $this->post('/siswas', [
            'nama' => 'Dinda Putri',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => '081234567890',
        ])->assertRedirect('/siswas');

        $siswa = Siswa::where('nama', 'Dinda Putri')->firstOrFail();

        // Update Siswa
        $this->put("/siswas/{$siswa->id}", [
            'nama' => 'Dinda Putri Updated',
            'kelas' => 'XII PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => '081234567891',
        ])->assertRedirect('/siswas');
        $this->assertDatabaseHas('siswa', ['id' => $siswa->id, 'nama' => 'Dinda Putri Updated']);

        // Create Obat
        $this->post('/obats', [
            'nama_obat' => 'Antasida',
            'kategori' => 'Obat Maag',
            'jumlah_stok' => 30,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => now()->addYear()->toDateString(),
        ])->assertRedirect('/obats');

        $obat = Obat::where('nama_obat', 'Antasida')->firstOrFail();

        // Create Kunjungan dengan jumlah_obat = 3 -> stok berkurang 3 (30 -> 27)
        $this->post('/kunjungans', [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Nyeri lambung',
            'jumlah_obat' => 3,
        ])->assertRedirect('/kunjungans');

        $this->assertEquals(27, $obat->fresh()->jumlah_stok);
        $kunjungan = Kunjungan::firstOrFail();
        $this->assertEquals($siswa->id, $kunjungan->siswa->id);
        $this->assertEquals($obat->id, $kunjungan->obat->id);

        // Dashboard, Detail, Search, Filter & Export
        $this->get('/')->assertOk()->assertSee('Akun Petugas UKS')->assertDontSee('Tren 7 Hari Terakhir');
        $this->get('/siswas?search=Dinda')->assertOk()->assertSee('Dinda Putri Updated');
        $this->get("/siswas/{$siswa->id}")->assertOk();
        $this->get('/obats?search=Antasida')->assertOk()->assertSee('Antasida');
        $this->get("/obats/{$obat->id}")->assertOk();
        $this->get('/kunjungans?search=Dinda')
            ->assertOk()
            ->assertSee('Dinda Putri Updated');
        $this->get("/kunjungans/{$kunjungan->id}")->assertOk();

        $this->get('/siswas/export/pdf')->assertOk();
        $this->get('/siswas/export/excel')->assertOk();
        $this->get('/obats/export/pdf')->assertOk();
        $this->get('/obats/export/excel')->assertOk();
        $this->get('/kunjungans/export/pdf')->assertOk();
        $this->get('/kunjungans/export/excel')->assertOk();

        // Delete Kunjungan -> stok kembali 3 (27 -> 30)
        $this->delete("/kunjungans/{$kunjungan->id}")->assertRedirect('/kunjungans');
        $this->assertEquals(30, $obat->fresh()->jumlah_stok);

        // Delete Obat & Siswa
        $this->delete("/obats/{$obat->id}")->assertRedirect('/obats');
        $this->assertDatabaseMissing('obat', ['id' => $obat->id]);

        $this->delete("/siswas/{$siswa->id}")->assertRedirect('/siswas');
        $this->assertDatabaseMissing('siswa', ['id' => $siswa->id]);
    }

    public function test_petugas_can_manage_petugas_accounts_and_cannot_delete_self(): void
    {
        $this->actingAs($this->petugas);

        $this->get('/users')->assertOk()->assertSee('Petugas UKS');

        $this->delete("/users/{$this->petugas->id}")
            ->assertRedirect('/users')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->petugas->id]);

        $this->post('/users', [
            'name' => 'Petugas Piket 2',
            'email' => 'petugas2@ukskatelizer.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/users');

        $newUser = User::where('email', 'petugas2@ukskatelizer.test')->firstOrFail();
        $this->assertEquals('petugas', $newUser->role);
        $this->assertTrue(Hash::check('password123', $newUser->password));

        $this->delete("/users/{$newUser->id}")->assertRedirect('/users');
        $this->assertDatabaseMissing('users', ['id' => $newUser->id]);
    }

    public function test_login_has_no_demo_credentials_and_petugas_can_change_password(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertDontSee('Demo')
            ->assertDontSee('password123');

        $this->actingAs($this->petugas);

        $this->get('/akun/password')->assertOk();

        $this->put('/akun/password', [
            'current_password' => 'wrongpassword',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertSessionHasErrors('current_password');

        $this->put('/akun/password', [
            'current_password' => 'password123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect('/akun/password')->assertSessionHas('success');

        $this->assertTrue(Hash::check('newpassword123', $this->petugas->fresh()->password));
    }
}
