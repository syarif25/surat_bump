<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jabatanData = [
            [
                'id_jabatan' => 'JBT-001',
                'nama_jabatan' => 'Kepala Dinas',
            ],
            [
                'id_jabatan' => 'JBT-002',
                'nama_jabatan' => 'Sekretaris Dinas',
            ],
            [
                'id_jabatan' => 'JBT-003',
                'nama_jabatan' => 'Kepala Bagian Tata Usaha',
            ],
            [
                'id_jabatan' => 'JBT-004',
                'nama_jabatan' => 'Kasubag Umum & Kepegawaian',
            ],
            [
                'id_jabatan' => 'JBT-005',
                'nama_jabatan' => 'Kasubag Perencanaan & Keuangan',
            ],
            [
                'id_jabatan' => 'JBT-006',
                'nama_jabatan' => 'Arsiparis Ahli Pertama',
            ],
            [
                'id_jabatan' => 'JBT-007',
                'nama_jabatan' => 'Pranata Komputer',
            ],
            [
                'id_jabatan' => 'JBT-008',
                'nama_jabatan' => 'Pengadministrasi Persuratan',
            ],
            [
                'id_jabatan' => 'JBT-009',
                'nama_jabatan' => 'Administrator',
            ],
        ];

        foreach ($jabatanData as $item) {
            Jabatan::updateOrCreate(
                ['id_jabatan' => $item['id_jabatan']],
                $item
            );
        }
    }
}
