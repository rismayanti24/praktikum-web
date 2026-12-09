<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuFilterTest extends TestCase
{
    use RefreshDatabase;

    private function siapkanData(): Kategori
    {
        $k = Kategori::forceCreate(['nama' => 'Pemrograman']);
        Buku::forceCreate(['kode' => 'BK001', 'judul' => 'Dasar PHP', 'kategori_id' => $k->id]);
        Buku::forceCreate(['kode' => 'BK002', 'judul' => 'Belajar Laravel', 'kategori_id' => $k->id]);
        return $k;
    }

    private function buatUser(string $role): User
    {
        return User::forceCreate([
            'name' => ucfirst($role),
            'email' => $role.'@test.test',
            'password' => bcrypt('password'),
            'role' => $role,
        ]);
    }

    public function test_admin_cari_laravel_hanya_bk002_dengan_aksi(): void
    {
        $this->siapkanData();
        $res = $this->actingAs($this->buatUser('admin'))->get('/buku?cari=Laravel');
        $res->assertOk()->assertSee('BK002')->assertDontSee('BK001')
            ->assertSee('Aksi')->assertSee('Tambah Buku');
    }

    public function test_pembaca_cari_laravel_tanpa_aksi(): void
    {
        $this->siapkanData();
        $res = $this->actingAs($this->buatUser('pembaca'))->get('/buku?cari=Laravel');
        $res->assertOk()->assertSee('BK002')->assertDontSee('BK001')
            ->assertDontSee('Aksi')->assertDontSee('Tambah Buku');
    }

    public function test_filter_kategori_menampilkan_dua_buku(): void
    {
        $k = $this->siapkanData();
        $res = $this->actingAs($this->buatUser('pembaca'))->get('/buku?kategori_id='.$k->id);
        $res->assertOk()->assertSee('BK001')->assertSee('BK002');
    }

    public function test_cari_tidak_ada_menampilkan_pesan_kosong(): void
    {
        $this->siapkanData();
        $res = $this->actingAs($this->buatUser('admin'))->get('/buku?cari=TidakAda');
        $res->assertOk()->assertSee('Buku tidak ditemukan.');
    }

    public function test_pembaca_tidak_boleh_membuka_create(): void
    {
        $this->actingAs($this->buatUser('pembaca'))->get('/buku/create')->assertForbidden();
    }

    public function test_kategori_tidak_ada_ditolak_validasi(): void
    {
        $this->siapkanData();
        $this->actingAs($this->buatUser('admin'))->get('/buku?kategori_id=999')
            ->assertSessionHasErrors('kategori_id');
    }
}