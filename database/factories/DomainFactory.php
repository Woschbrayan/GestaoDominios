<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Domain;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Domain> */
class DomainFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'company_id' => Company::factory(),
            'name' => fake()->unique()->domainWord().fake()->unique()->numberBetween().'.example',
            'expiration_date' => today()->addYear(),
        ];
    }

    public function expiresIn(int $days): static
    {
        return $this->state(['expiration_date' => today()->addDays($days)]);
    }

    public function pending(): static
    {
        return $this->state(['status' => 'Pendente']);
    }
}
