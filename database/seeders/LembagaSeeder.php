<?php

namespace Database\Seeders;

use App\Models\Lembaga;
use Illuminate\Database\Seeder;

class LembagaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lembagaData = [
            [
                'id_lembaga' => 'LMB-001',
                'nama_lembaga' => 'Kementerian Keuangan RI',
                'bidang' => 'Keuangan',
            ],
            [
                'id_lembaga' => 'LMB-002',
                'nama_lembaga' => 'Dinas Perhubungan Provinsi',
                'bidang' => 'Perhubungan',
            ],
            [
                'id_lembaga' => 'LMB-003',
                'nama_lembaga' => 'Sekretariat Daerah',
                'bidang' => 'Pemerintahan',
            ],
            [
                'id_lembaga' => 'LMB-004',
                'nama_lembaga' => 'Bappeda Kota',
                'bidang' => 'Perencanaan',
            ],
            [
                'id_lembaga' => 'LMB-005',
                'nama_lembaga' => 'Dinas Pendidikan dan Kebudayaan',
                'bidang' => 'Pendidikan',
            ],
            [
                'id_lembaga' => 'LMB-006',
                'nama_lembaga' => 'Dinas Kesehatan',
                'bidang' => 'Kesehatan',
            ],
            [
                'id_lembaga' => 'LMB-007',
                'nama_lembaga' => 'Badan Pendapatan Daerah',
                'bidang' => 'Keuangan',
            ],
            [
                'id_lembaga' => 'LMB-008',
                'nama_lembaga' => 'Inspektorat Daerah',
                'bidang' => 'Pengawasan',
            ],
        ];

        foreach ($lembagaData as $item) {
            Lembaga::updateOrCreate(
                ['id_lembaga' => $item['id_lembaga']],
                $item
            );
        }
    }
}
