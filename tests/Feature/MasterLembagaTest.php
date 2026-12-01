<?php

namespace Tests\Feature;

use App\Models\Lembaga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterLembagaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\LembagaSeeder::class);
    }

    public function test_master_lembaga_screen_can_be_rendered(): void
    {
        $response = $this->get('/master/lembaga');

        $response->assertStatus(200);
        $response->assertSee('Master Data');
        $response->assertSee('Lembaga');
        $response->assertSee('ID Lembaga');
        $response->assertSee('Nama Lembaga');
        $response->assertSee('Bidang');
        $response->assertSee('LMB-001');
        $response->assertSee('Kementerian Keuangan RI');
        $response->assertSee('table-sort');
        $response->assertSee('Filter ID...');
        $response->assertSee('Filter Nama Lembaga...');
        $response->assertSee('Semua Bidang');
    }

    public function test_user_can_store_lembaga_via_json(): void
    {
        $response = $this->postJson('/master/lembaga', [
            'id_lembaga' => 'LMB-009',
            'nama_lembaga' => 'Dinas Lingkungan Hidup',
            'bidang' => 'Lingkungan',
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('lembaga', [
            'id_lembaga' => 'LMB-009',
            'nama_lembaga' => 'Dinas Lingkungan Hidup',
            'bidang' => 'Lingkungan',
        ]);
    }

    public function test_store_lembaga_validation_error(): void
    {
        $response = $this->postJson('/master/lembaga', [
            'nama_lembaga' => '',
            'bidang' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['nama_lembaga', 'bidang']);
    }

    public function test_user_can_update_lembaga_via_json(): void
    {
        $response = $this->putJson('/master/lembaga/LMB-001', [
            'nama_lembaga' => 'Kementerian Keuangan RI (Pusat)',
            'bidang' => 'Keuangan Negara',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('lembaga', [
            'id_lembaga' => 'LMB-001',
            'nama_lembaga' => 'Kementerian Keuangan RI (Pusat)',
            'bidang' => 'Keuangan Negara',
        ]);
    }

    public function test_user_can_delete_lembaga_via_json(): void
    {
        $response = $this->deleteJson('/master/lembaga/LMB-001');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseMissing('lembaga', [
            'id_lembaga' => 'LMB-001',
        ]);
    }
}
