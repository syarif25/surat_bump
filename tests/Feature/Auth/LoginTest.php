<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

class LoginTest extends TestCase
{
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('e-Surat BUMP');
        $response->assertSee('Username');
        $response->assertSee('Password');
        $response->assertDontSee('Demo UI');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $response->assertSessionHas('mock_user');
    }

    public function test_user_cannot_login_with_simulated_error(): void
    {
        $response = $this->from('/login')->post('/login', [
            'username' => 'error_user',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
    }
}
