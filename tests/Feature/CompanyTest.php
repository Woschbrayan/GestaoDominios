<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Domain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_companies_are_created_edited_and_deleted(): void
    {
        $this->get('/companies/create')->assertOk();
        $this->post('/companies', ['name' => 'Acme', 'website' => 'https://acme.example'])->assertRedirect('/companies');

        $company = Company::sole();
        $this->get('/companies')->assertSee('Acme')->assertSee('https://acme.example');
        $this->get("/companies/{$company->id}/edit")->assertOk();
        $this->put("/companies/{$company->id}", ['name' => 'Acme Host'])->assertRedirect('/companies');
        $this->assertSame('Acme Host', $company->refresh()->name);

        $this->delete("/companies/{$company->id}")->assertSessionHas('success');
        $this->assertModelMissing($company);
    }

    public function test_invalid_companies_are_rejected(): void
    {
        Company::factory()->create(['name' => 'Acme']);

        $this->post('/companies', ['name' => 'Acme'])->assertSessionHasErrors('name');
        $this->post('/companies', ['name' => 'Other', 'website' => 'javascript:alert(1)'])->assertSessionHasErrors('website');
    }

    public function test_a_company_with_domains_is_kept(): void
    {
        $domain = Domain::factory()->create();

        $this->delete("/companies/{$domain->company_id}")->assertSessionHas('error');
        $this->assertModelExists($domain);
        $this->assertModelExists($domain->company);
    }
}
