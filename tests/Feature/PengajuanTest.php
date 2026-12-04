<?php

namespace Tests\Feature;

use App\Models\Pengajuan;
use Database\Seeders\JenisSuratSeeder;
use Database\Seeders\PengajuanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengajuanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JenisSuratSeeder::class);
        $this->seed(PengajuanSeeder::class);
    }

    public function test_pengajuan_screen_can_be_rendered(): void
    {
        $response = $this->get('/transaksi/pengajuan');

        $response->assertStatus(200);
        $response->assertSee('Transaksi Persuratan');
        $response->assertSee('Pengajuan Surat');
        $response->assertSee('PGJ-2026-001');
        $response->assertSee('Permohonan Fasilitasi Ruang Rapat');
        $response->assertSee('Ketua Yayasan');
        $response->assertSee('Pengasuh');
        $response->assertSee('BPK2M');
        $response->assertSee('Bendahara');
        $response->assertSee('PENGANTAR');
        $response->assertSee('LACAK');
        $response->assertSee('FILE1');
    }

    public function test_shortcut_pengajuan_redirects(): void
    {
        $response = $this->get('/pengajuan');

        $response->assertRedirect('/transaksi/pengajuan');
    }

    public function test_user_can_store_pengajuan_with_pdf_upload(): void
    {
        Storage::fake('local');

        $file1 = UploadedFile::fake()->create('draf_surat.pdf', 300, 'application/pdf');
        $file2 = UploadedFile::fake()->create('lampiran_acara.pdf', 200, 'application/pdf');

        $response = $this->post('/transaksi/pengajuan', [
            'nomor_surat' => '001/BUMP/XII/2026',
            'perihal' => 'Pengajuan Bantuan Sarana Laboratorium Komputer BUMP',
            'tujuan' => 'Pengasuh',
            'jenis_surat' => 'Nota Dinas',
            'file1' => $file1,
            'file2' => $file2,
        ]);

        $response->assertRedirect('/transaksi/pengajuan');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuan_surat', [
            'perihal' => 'Pengajuan Bantuan Sarana Laboratorium Komputer BUMP',
            'tujuan' => 'Pengasuh',
            'jenis_surat' => 'Nota Dinas',
            'tgl_kirim' => now()->toDateString(),
            'file1_name' => 'draf_surat.pdf',
            'file2_name' => 'lampiran_acara.pdf',
        ]);
    }

    public function test_store_pengajuan_fails_when_file_is_not_pdf(): void
    {
        Storage::fake('local');

        $invalidFile = UploadedFile::fake()->create('dokumen.docx', 500, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $response = $this->post('/transaksi/pengajuan', [
            'nomor_surat' => '002/BUMP/XII/2026',
            'perihal' => 'Pengajuan Naskah Uji Coba Format',
            'tujuan' => 'Bendahara',
            'jenis_surat' => 'Surat Pengantar',
            'file1' => $invalidFile,
        ]);

        $response->assertSessionHasErrors(['file1']);
    }

    public function test_store_pengajuan_fails_when_tujuan_is_invalid(): void
    {
        Storage::fake('local');

        $file1 = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $response = $this->post('/transaksi/pengajuan', [
            'nomor_surat' => '003/BUMP/XII/2026',
            'perihal' => 'Pengajuan Naskah Salah Tujuan',
            'tujuan' => 'Instansi Luar Tak Dikenal',
            'jenis_surat' => 'Nota Dinas',
            'file1' => $file1,
        ]);

        $response->assertSessionHasErrors(['tujuan']);
    }

    public function test_user_can_update_pengajuan(): void
    {
        $existing = Pengajuan::first();

        $response = $this->put("/transaksi/pengajuan/{$existing->id}", [
            'perihal' => 'Perihal Baru yang Direvisi Sesuai Arahan Pimpinan',
            'tujuan' => 'BPK2M',
            'jenis_surat' => 'Nota Dinas',
        ]);

        $response->assertRedirect('/transaksi/pengajuan');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuan_surat', [
            'id' => $existing->id,
            'perihal' => 'Perihal Baru yang Direvisi Sesuai Arahan Pimpinan',
            'tujuan' => 'BPK2M',
        ]);
    }

    public function test_user_can_delete_pengajuan_via_json(): void
    {
        $existing = Pengajuan::first();

        $response = $this->deleteJson("/transaksi/pengajuan/{$existing->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseMissing('pengajuan_surat', [
            'id' => $existing->id,
        ]);
    }
}
