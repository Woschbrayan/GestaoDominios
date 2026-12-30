<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['domains.allow_registration' => true]);
    }

    public function test_visitors_register_as_operators_when_allowed(): void
    {
        $this->get('/login')->assertSee(route('register'));
        $this->get('/register')->assertOk();

        $this->post('/register', [
            'name' => 'Ana', 'email' => 'ana@example.com', 'password' => 'secret-pass', 'password_confirmation' => 'secret-pass', 'is_admin' => '1',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertFalse(User::sole()->is_admin);
    }
}
