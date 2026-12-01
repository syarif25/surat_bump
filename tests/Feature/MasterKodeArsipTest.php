<?php

namespace Tests\Feature;

use App\Models\KodeArsip;
use Database\Seeders\KodeArsipSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterKodeArsipTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(KodeArsipSeeder::class);
    }

    public function test_master_kode_arsip_screen_can_be_rendered(): void
    {
        $response = $this->get('/master/kode-arsip');

        $response->assertStatus(200);
        $response->assertSee('Master Data');
        $response->assertSee('Kode Arsip');
        $response->assertSee('Nama Arsip');
        $response->assertSee('Jenis');
        $response->assertSee('Status');
        $response->assertSee('005');
        $response->assertSee('Undangan');
        $response->assertSee('table-sort');
        $response->assertSee('Filter Kode...');
        $response->assertSee('Filter Nama Arsip...');
        $response->assertSee('Semua Jenis');
        $response->assertSee('Semua Status');
    }

    public function test_user_can_store_kode_arsip_via_json(): void
    {
        $response = $this->postJson('/master/kode-arsip', [
            'kode_arsip' => '020',
            'nama_arsip' => 'Peralatan dan Perlengkapan',
            'jenis' => 'Masuk',
            'status' => 'Aktif',
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('kode_arsip', [
            'kode_arsip' => '020',
            'nama_arsip' => 'Peralatan dan Perlengkapan',
            'jenis' => 'Masuk',
            'status' => 'Aktif',
        ]);
    }

    public function test_store_kode_arsip_validation_error(): void
    {
        $response = $this->postJson('/master/kode-arsip', [
            'kode_arsip' => '',
            'nama_arsip' => '',
            'jenis' => 'TidakValid',
            'status' => 'TidakValid',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['kode_arsip', 'nama_arsip', 'jenis', 'status']);
    }

    public function test_user_can_update_kode_arsip_via_json(): void
    {
        $response = $this->putJson('/master/kode-arsip/005', [
            'nama_arsip' => 'Undangan Rapat Resmi Terjadwal',
            'jenis' => 'Keluar',
            'status' => 'Aktif',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('kode_arsip', [
            'kode_arsip' => '005',
            'nama_arsip' => 'Undangan Rapat Resmi Terjadwal',
            'jenis' => 'Keluar',
        ]);
    }

    public function test_user_can_delete_kode_arsip_via_json(): void
    {
        $response = $this->deleteJson('/master/kode-arsip/005');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseMissing('kode_arsip', [
            'kode_arsip' => '005',
        ]);
    }
}
