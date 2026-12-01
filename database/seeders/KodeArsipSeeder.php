<?php

namespace Database\Seeders;

use App\Models\KodeArsip;
use Illuminate\Database\Seeder;

class KodeArsipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'kode_arsip' => '000',
                'nama_arsip' => 'Umum',
                'jenis' => 'Masuk',
                'status' => 'Aktif',
            ],
            [
                'kode_arsip' => '005',
                'nama_arsip' => 'Undangan',
                'jenis' => 'Keluar',
                'status' => 'Aktif',
            ],
            [
                'kode_arsip' => '050',
                'nama_arsip' => 'Perencanaan',
                'jenis' => 'Masuk',
                'status' => 'Aktif',
            ],
            [
                'kode_arsip' => '100',
                'nama_arsip' => 'Pemerintahan',
                'jenis' => 'Masuk',
                'status' => 'Aktif',
            ],
            [
                'kode_arsip' => '420',
                'nama_arsip' => 'Pendidikan dan Kebudayaan',
                'jenis' => 'Keluar',
                'status' => 'Aktif',
            ],
            [
                'kode_arsip' => '440',
                'nama_arsip' => 'Kesehatan',
                'jenis' => 'Masuk',
                'status' => 'Nonaktif',
            ],
            [
                'kode_arsip' => '700',
                'nama_arsip' => 'Pengawasan',
                'jenis' => 'Masuk',
                'status' => 'Aktif',
            ],
            [
                'kode_arsip' => '800',
                'nama_arsip' => 'Kepegawaian',
                'jenis' => 'Keluar',
                'status' => 'Aktif',
            ],
            [
                'kode_arsip' => '900',
                'nama_arsip' => 'Keuangan',
                'jenis' => 'Keluar',
                'status' => 'Aktif',
            ],
        ];

        foreach ($data as $item) {
            KodeArsip::updateOrCreate(
                ['kode_arsip' => $item['kode_arsip']],
                $item
            );
        }
    }
}
