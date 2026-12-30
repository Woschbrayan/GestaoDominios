<?php

namespace Tests\Feature;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_operators_cannot_manage_users(): void
    {
        $operator = User::factory()->create();
        $this->actingAs($operator);

        $this->get('/users')->assertForbidden();
        $this->post('/users')->assertForbidden();
        $this->put("/users/{$operator->id}", ['is_admin' => '1'])->assertForbidden();
        $this->delete("/users/{$operator->id}")->assertForbidden();
        $this->get('/dashboard')->assertDontSee(route('users.index'));
    }

    public function test_admins_create_edit_and_search_users(): void
    {
        $this->actingAs(User::factory()->admin()->create(['name' => 'Root']));

        $this->post('/users', ['name' => 'Ana', 'email' => 'ana@example.com', 'password' => 'secret-pass', 'password_confirmation' => 'secret-pass'])
            ->assertRedirect('/users');
        $user = User::firstWhere('email', 'ana@example.com');
        $this->assertFalse($user->is_admin);

        $this->put("/users/{$user->id}", ['name' => 'Ana Maria', 'email' => 'ana@example.com', 'is_admin' => '1'])->assertRedirect('/users');
        $this->assertTrue($user->refresh()->is_admin);
        $this->assertTrue(Hash::check('secret-pass', $user->password));

        $this->assertSame(['Ana Maria'], $this->get('/users?search=ana@')->viewData('users')->pluck('name')->all());
        $this->get("/users/{$user->id}/edit")->assertOk();
    }

    public function test_deleting_a_user_keeps_the_domains(): void
    {
        $domain = Domain::factory()->create();

        $this->actingAs(User::factory()->admin()->create())->delete("/users/{$domain->user_id}")->assertSessionHas('success');

        $this->assertNull($domain->refresh()->user_id);
        $this->get('/domains')->assertSee($domain->name);
    }

    public function test_an_administrator_always_remains(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->delete("/users/{$admin->id}")->assertForbidden();
        $this->put("/users/{$admin->id}", ['name' => 'X', 'email' => $admin->email])->assertSessionHasErrors('is_admin');
        $this->assertTrue($admin->refresh()->is_admin);
    }

    public function test_the_command_promotes_an_existing_user(): void
    {
        $user = User::factory()->create();

        $this->artisan('app:create-admin', ['email' => $user->email])->assertSuccessful();
        $this->assertTrue($user->refresh()->is_admin);
    }
}
