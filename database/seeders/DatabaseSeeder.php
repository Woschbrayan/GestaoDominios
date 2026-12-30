<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Domain;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private const COMPANIES = [
        'UOL Host' => 'https://www.uolhost.com.br',
        'DialHost' => 'https://www.dialhost.com.br',
        'AWS' => 'https://aws.amazon.com',
        'HostGator' => 'https://www.hostgator.com.br',
    ];

    /** Days until the expiration of each fictional domain. */
    private const DOMAINS = [
        'bakery.example' => 365,
        'bookshop.example' => 210,
        'clinic.example' => 25,
        'garage.example' => 6,
        'florist.example' => 0,
        'studio.example' => -10,
        'travel.example' => -90,
        'courses.example' => 120,
    ];

    /** Adds fictional data and accounts with a public password. Never for production. */
    public function run(): void
    {
        foreach (['Admin' => true, 'Operator' => false] as $name => $isAdmin) {
            $user = User::firstOrNew(['email' => strtolower($name).'@example.com']);
            $user->fill(['name' => "Demo {$name}", 'password' => 'password']);
            $user->is_admin = $isAdmin;
            $user->save();
        }

        $companies = collect(self::COMPANIES)
            ->map(fn (string $website, string $name) => Company::firstOrCreate(['name' => $name], ['website' => $website]))
            ->values();

        foreach (array_keys(self::DOMAINS) as $index => $name) {
            $domain = Domain::firstOrNew(['name' => $name]);
            $domain->expiration_date = today()->addDays(self::DOMAINS[$name]);
            $domain->company()->associate($companies[$index % $companies->count()]);
            $domain->user()->associate(User::firstWhere('email', 'admin@example.com'));
            $domain->status = $name === 'courses.example' ? 'Pendente' : null;
            $domain->save();
        }
    }
}
