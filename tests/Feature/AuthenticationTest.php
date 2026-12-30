<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_are_sent_to_login(): void
    {
        foreach (['/dashboard', '/domains', '/companies', '/users'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }

    public function test_login_starts_a_new_session_and_logout_ends_it(): void
    {
        $user = User::factory()->create();
        $this->get('/login')->assertOk();
        $before = session()->getId();

        $this->post('/login', ['email' => $user->email, 'password' => 'password', 'remember' => 'on'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($before, session()->getId());
        $this->assertNotNull($user->refresh()->remember_token);

        $this->post('/logout');
        $this->assertGuest();
    }

    public function test_repeated_failures_are_blocked(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registration_is_closed_by_default(): void
    {
        config(['domains.allow_registration' => false]);

        $this->get('/login')->assertDontSee(route('register'));
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['email' => 'visitor@example.com'])->assertNotFound();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_the_language_can_be_changed(): void
    {
        $this->withHeader('Accept-Language', 'en')->get('/login')->assertSee('Remember me');
        $this->put('/locale', ['locale' => 'pt_BR']);
        $this->get('/login')->assertSee('Manter conectado');
        $this->put('/locale', ['locale' => 'xx'])->assertSessionHasErrors('locale');
    }
}
