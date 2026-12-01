<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'kode_jenis_surat' => 'KD01',
                'jenis_surat' => 'Nota Dinas',
            ],
            [
                'kode_jenis_surat' => 'KD02',
                'jenis_surat' => 'Surat Perintah',
            ],
            [
                'kode_jenis_surat' => 'KD03',
                'jenis_surat' => 'Surat Keputusan',
            ],
            [
                'kode_jenis_surat' => 'KD04',
                'jenis_surat' => 'Surat Undangan',
            ],
            [
                'kode_jenis_surat' => 'KD05',
                'jenis_surat' => 'Berita Acara',
            ],
            [
                'kode_jenis_surat' => 'KD06',
                'jenis_surat' => 'Surat Perintah Tugas',
            ],
            [
                'kode_jenis_surat' => 'KD07',
                'jenis_surat' => 'Memorandum',
            ],
            [
                'kode_jenis_surat' => 'KD08',
                'jenis_surat' => 'Surat Edaran',
            ],
            [
                'kode_jenis_surat' => 'KD09',
                'jenis_surat' => 'Pengumuman',
            ],
        ];

        foreach ($data as $item) {
            JenisSurat::updateOrCreate(
                ['kode_jenis_surat' => $item['kode_jenis_surat']],
                $item
            );
        }
    }
}
