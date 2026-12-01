<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\JabatanSeeder;
use Database\Seeders\PenggunaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MasterPenggunaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JabatanSeeder::class);
        $this->seed(PenggunaSeeder::class);
    }

    public function test_master_pengguna_screen_can_be_rendered_from_database(): void
    {
        $response = $this->get('/master/pengguna');

        $response->assertStatus(200);
        $response->assertSee('Master Data');
        $response->assertSee('Pengguna');
        $response->assertSee('ID Pengguna');
        $response->assertSee('Username');
        $response->assertSee('Jabatan');
        $response->assertSee('USR-001');
        $response->assertSee('admin');
        $response->assertSee('table-sort');
        $response->assertSee('Filter ID...');
        $response->assertSee('Filter Username...');
        $response->assertSee('Semua Jabatan');
    }

    public function test_user_can_store_pengguna_to_database(): void
    {
        $response = $this->post('/master/pengguna', [
            'id_pengguna' => 'USR-099',
            'username' => 'operator_baru',
            'password' => 'rahasia123',
            'id_jabatan' => 'JBT-007',
        ]);

        $response->assertRedirect('/master/pengguna');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id_pengguna' => 'USR-099',
            'username' => 'operator_baru',
            'id_jabatan' => 'JBT-007',
        ]);

        $user = User::where('username', 'operator_baru')->first();
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertEquals('Pranata Komputer', $user->nama_jabatan);
    }

    public function test_store_pengguna_fails_when_username_duplicate(): void
    {
        $response = $this->post('/master/pengguna', [
            'username' => 'admin', // already seeded
            'password' => 'password123',
            'id_jabatan' => 'JBT-007',
        ]);

        $response->assertSessionHasErrors('username');
    }

    public function test_user_can_update_pengguna_in_database(): void
    {
        $response = $this->put('/master/pengguna/USR-001', [
            'username' => 'admin_updated',
            'password' => 'admin_baru',
            'id_jabatan' => 'JBT-001',
        ]);

        $response->assertRedirect('/master/pengguna');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id_pengguna' => 'USR-001',
            'username' => 'admin_updated',
            'id_jabatan' => 'JBT-001',
        ]);

        $user = User::where('id_pengguna', 'USR-001')->first();
        $this->assertTrue(Hash::check('admin_baru', $user->password));
        $this->assertEquals('Kepala Dinas', $user->nama_jabatan);
    }

    public function test_user_can_delete_pengguna_from_database(): void
    {
        $this->assertDatabaseHas('users', ['id_pengguna' => 'USR-006']);

        $response = $this->delete('/master/pengguna/USR-006');

        $response->assertRedirect('/master/pengguna');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id_pengguna' => 'USR-006']);
    }
}
