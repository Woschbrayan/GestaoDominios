<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Domain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DomainTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user)->withHeader('Accept-Language', 'en');
    }

    /** @return array<string, mixed> */
    private function data(array $data = []): array
    {
        return [
            'name' => 'site.example',
            'company_id' => Company::factory()->create()->id,
            'expiration_date' => today()->addYear()->format('Y-m-d'),
            ...$data,
        ];
    }

    public function test_a_domain_is_created_for_the_signed_in_user(): void
    {
        $other = User::factory()->create();

        $this->post('/domains', $this->data(['name' => ' https://Site.Example/path?x=1 ', 'user_id' => $other->id, 'status' => 'Expirado']))
            ->assertRedirect('/domains')->assertSessionHas('success');

        $domain = Domain::sole();
        $this->assertSame('site.example', $domain->name);
        $this->assertSame('Ativo', $domain->status);
        $this->assertTrue($domain->user->is($this->user));
    }

    /** @return array<string, array{array<string, mixed>, string}> */
    public static function invalidData(): array
    {
        return [
            'no name' => [['name' => ''], 'name'],
            'no extension' => [['name' => 'localhost'], 'name'],
            'spaces' => [['name' => 'my site.example'], 'name'],
            'leading hyphen' => [['name' => '-site.example'], 'name'],
            'markup' => [['name' => '<b>x</b>.example'], 'name'],
            'name as list' => [['name' => ['a.example']], 'name'],
            'unknown company' => [['company_id' => 999], 'company_id'],
            'bad date' => [['expiration_date' => 'tomorrow'], 'expiration_date'],
            'impossible year' => [['expiration_date' => '9999-01-01'], 'expiration_date'],
        ];
    }

    /** @param array<string, mixed> $data */
    #[DataProvider('invalidData')]
    public function test_invalid_domains_are_rejected(array $data, string $field): void
    {
        $this->post('/domains', $this->data($data))->assertSessionHasErrors($field);
        $this->assertDatabaseCount('domains', 0);
    }

    public function test_names_are_unique_but_a_domain_can_keep_its_own(): void
    {
        $domain = Domain::factory()->create(['name' => 'site.example']);

        $this->post('/domains', $this->data(['name' => 'SITE.example']))->assertSessionHasErrors('name');
        $this->put("/domains/{$domain->id}", $this->data(['pending' => '1']))->assertSessionHasNoErrors();
        $this->assertSame('Pendente', $domain->refresh()->status);

        $this->put("/domains/{$domain->id}", $this->data())->assertSessionHasNoErrors();
        $this->assertSame('Ativo', $domain->refresh()->status);
    }

    public function test_a_domain_can_be_deleted(): void
    {
        $domain = Domain::factory()->create();

        $this->delete("/domains/{$domain->id}")->assertRedirect('/domains');
        $this->assertModelMissing($domain);
        $this->delete("/domains/{$domain->id}")->assertNotFound();
    }

    public function test_the_status_filter_follows_the_date(): void
    {
        Domain::factory()->expiresIn(31)->create(['name' => 'active.example']);
        Domain::factory()->expiresIn(30)->create(['name' => 'expiring.example']);
        Domain::factory()->expiresIn(0)->create(['name' => 'today.example']);
        Domain::factory()->expiresIn(90)->pending()->create(['name' => 'pending.example']);
        Domain::factory()->expiresIn(-1)->pending()->create(['name' => 'expired.example']);

        $names = fn (string $status) => $this->get("/domains?status={$status}")->viewData('domains')->pluck('name')->all();

        $this->assertSame(['today.example', 'expiring.example', 'active.example'], $names('active'));
        $this->assertSame(['today.example', 'expiring.example'], $names('expiring'));
        $this->assertSame(['expired.example'], $names('expired'));
        $this->assertSame(['pending.example'], $names('pending'));
        $this->assertCount(5, $names('unknown'));
        $this->get('/domains?status[]=active&search[]=x')->assertOk();
    }

    public function test_a_status_stored_long_ago_is_corrected_by_the_date(): void
    {
        $domain = Domain::factory()->expiresIn(5)->create();
        $this->assertSame('Ativo', $domain->status);

        $this->travel(6)->days();

        $this->get('/domains?status=active')->assertDontSee($domain->name);
        $this->get('/domains?status=expired')->assertSee($domain->name);
    }

    public function test_search_does_not_leak_other_statuses(): void
    {
        $company = Company::factory()->create(['name' => 'Acme Host']);
        Domain::factory()->for($company)->create(['name' => 'one.example']);
        Domain::factory()->for($company)->expiresIn(-5)->create(['name' => 'two.example']);

        $this->get('/domains?status=expired&search=acme')->assertSee('two.example')->assertDontSee('one.example');
        $this->get('/domains?search=one')->assertSee('one.example')->assertDontSee('two.example');
    }

    public function test_addresses_of_the_first_version_still_work(): void
    {
        $this->get('/home')->assertRedirect('/dashboard');
        $this->get('/domains/expired')->assertRedirect('/domains?status=expired');
        $this->get('/domains/active')->assertRedirect('/domains?status=active');
    }

    public function test_the_overview_counts_and_lists_what_expires(): void
    {
        Domain::factory()->expiresIn(3)->create(['name' => 'soon.example']);
        Domain::factory()->expiresIn(300)->create(['name' => 'later.example']);

        $this->get('/dashboard')->assertSee('soon.example')->assertSee('3 days')->assertDontSee('later.example')
            ->assertViewHas('counts', fn ($counts) => $counts->all() === ['active' => 2, 'expiring' => 1, 'expired' => 0, 'pending' => 0]);
    }

    public function test_the_pages_render(): void
    {
        $this->get('/domains')->assertSee('No domains found');
        $this->get('/domains/create')->assertSee('Create a company before adding domains.');

        $domain = Domain::factory()->create();
        $this->get("/domains/{$domain->id}/edit")->assertSee($domain->name)->assertSee($domain->expiration_date->format('Y-m-d'));
    }
}
