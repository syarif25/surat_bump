<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use Database\Seeders\JenisSuratSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterJenisSuratTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JenisSuratSeeder::class);
    }

    public function test_master_jenis_surat_screen_can_be_rendered(): void
    {
        $response = $this->get('/master/jenis-surat');

        $response->assertStatus(200);
        $response->assertSee('Master Data');
        $response->assertSee('Jenis Surat');
        $response->assertSee('Kode Jenis Surat');
        $response->assertSee('KD01');
        $response->assertSee('Nota Dinas');
        $response->assertSee('KD02');
        $response->assertSee('Surat Perintah');
        $response->assertSee('table-sort');
        $response->assertSee('Filter Kode...');
        $response->assertSee('Filter Jenis Surat...');
    }

    public function test_user_can_store_jenis_surat_with_auto_generated_code(): void
    {
        // Seeder has KD01 .. KD09, next auto code should be KD10
        $response = $this->postJson('/master/jenis-surat', [
            'jenis_surat' => 'Surat Pengantar',
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'data' => [
                'kode_jenis_surat' => 'KD10',
                'jenis_surat' => 'Surat Pengantar',
            ],
            'nextKode' => 'KD11',
        ]);

        $this->assertDatabaseHas('jenis_surat', [
            'kode_jenis_surat' => 'KD10',
            'jenis_surat' => 'Surat Pengantar',
        ]);
    }

    public function test_user_can_store_jenis_surat_with_explicit_code(): void
    {
        $response = $this->postJson('/master/jenis-surat', [
            'kode_jenis_surat' => 'KD99',
            'jenis_surat' => 'Surat Kuasa Khusus',
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('jenis_surat', [
            'kode_jenis_surat' => 'KD99',
            'jenis_surat' => 'Surat Kuasa Khusus',
        ]);
    }

    public function test_store_jenis_surat_validation_error(): void
    {
        $response = $this->postJson('/master/jenis-surat', [
            'jenis_surat' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['jenis_surat']);
    }

    public function test_user_can_update_jenis_surat_via_json(): void
    {
        $response = $this->putJson('/master/jenis-surat/KD01', [
            'jenis_surat' => 'Nota Dinas Internal Baru',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('jenis_surat', [
            'kode_jenis_surat' => 'KD01',
            'jenis_surat' => 'Nota Dinas Internal Baru',
        ]);
    }

    public function test_user_can_delete_jenis_surat_via_json(): void
    {
        $response = $this->deleteJson('/master/jenis-surat/KD01');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseMissing('jenis_surat', [
            'kode_jenis_surat' => 'KD01',
        ]);
    }
}
