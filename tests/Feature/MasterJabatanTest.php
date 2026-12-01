<?php

namespace Tests\Feature;

use App\Models\Jabatan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterJabatanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\JabatanSeeder::class);
    }

    public function test_master_jabatan_screen_can_be_rendered(): void
    {
        $response = $this->get('/master/jabatan');

        $response->assertStatus(200);
        $response->assertSee('Master Data');
        $response->assertSee('Jabatan');
        $response->assertSee('ID Jabatan');
        $response->assertSee('Nama Jabatan');
        $response->assertSee('JBT-001');
        $response->assertSee('Kepala Dinas');
        $response->assertSee('table-sort');
        $response->assertSee('Filter ID...');
        $response->assertSee('Filter Nama Jabatan...');
    }

    public function test_user_can_store_jabatan_via_json(): void
    {
        $response = $this->postJson('/master/jabatan', [
            'id_jabatan' => 'JBT-010',
            'nama_jabatan' => 'Staf Pelaksana Teknis',
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('jabatan', [
            'id_jabatan' => 'JBT-010',
            'nama_jabatan' => 'Staf Pelaksana Teknis',
        ]);
    }

    public function test_store_jabatan_validation_error(): void
    {
        $response = $this->postJson('/master/jabatan', [
            'nama_jabatan' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['nama_jabatan']);
    }

    public function test_user_can_update_jabatan_via_json(): void
    {
        $response = $this->putJson('/master/jabatan/JBT-001', [
            'nama_jabatan' => 'Kepala Dinas Utama',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('jabatan', [
            'id_jabatan' => 'JBT-001',
            'nama_jabatan' => 'Kepala Dinas Utama',
        ]);
    }

    public function test_user_can_delete_jabatan_via_json(): void
    {
        $response = $this->deleteJson('/master/jabatan/JBT-001');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseMissing('jabatan', [
            'id_jabatan' => 'JBT-001',
        ]);
    }
}
