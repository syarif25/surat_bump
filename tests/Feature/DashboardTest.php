<?php

namespace Tests\Feature;

use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_dashboard_screen_can_be_rendered(): void
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Persuratan');
        $response->assertSee('Surat Masuk');
        $response->assertSee('Surat Keluar');
        $response->assertSee('Disposisi');
        $response->assertSee('Surat Masuk Terbaru');
    }
}
