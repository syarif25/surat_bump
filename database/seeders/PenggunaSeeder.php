<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'id_pengguna' => 'USR-001',
                'name' => 'Administrator Persuratan',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'id_jabatan' => 'JBT-009',
                'level' => 'Administrator',
                'email' => 'admin@suratbump.local',
            ],
            [
                'id_pengguna' => 'USR-002',
                'name' => 'Kepala Dinas / Pimpinan',
                'username' => 'pimpinan_dinas',
                'password' => Hash::make('pimpinan2026'),
                'id_jabatan' => 'JBT-001',
                'level' => 'Kepala Dinas',
                'email' => 'pimpinan@suratbump.local',
            ],
            [
                'id_pengguna' => 'USR-003',
                'name' => 'Sekretaris Dinas',
                'username' => 'sekretaris_dinas',
                'password' => Hash::make('sekretaris123'),
                'id_jabatan' => 'JBT-002',
                'level' => 'Sekretaris Dinas',
                'email' => 'sekretaris@suratbump.local',
            ],
            [
                'id_pengguna' => 'USR-004',
                'name' => 'Staf Tata Usaha Persuratan',
                'username' => 'staf_persuratan',
                'password' => Hash::make('tu_persuratan'),
                'id_jabatan' => 'JBT-008',
                'level' => 'Pengadministrasi Persuratan',
                'email' => 'staf@suratbump.local',
            ],
            [
                'id_pengguna' => 'USR-005',
                'name' => 'Arsiparis Dokumen',
                'username' => 'arsiparis',
                'password' => Hash::make('arsip_rahasia'),
                'id_jabatan' => 'JBT-006',
                'level' => 'Arsiparis Ahli Pertama',
                'email' => 'arsiparis@suratbump.local',
            ],
            [
                'id_pengguna' => 'USR-006',
                'name' => 'Operator Surat Harian',
                'username' => 'operator_surat',
                'password' => Hash::make('operator2026'),
                'id_jabatan' => 'JBT-007',
                'level' => 'Pranata Komputer',
                'email' => 'operator@suratbump.local',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['username' => $userData['username']],
                $userData
            );
        }
    }
}
