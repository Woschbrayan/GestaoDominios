<?php

namespace Tests\Feature;

use App\Models\Domain;
use App\Models\User;
use App\Notifications\DomainsExpiring;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrators_receive_the_domains_of_each_reminder_day(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();
        $operator = User::factory()->create();

        foreach ([30, 29, 7, 1, 0, -1] as $days) {
            Domain::factory()->for($operator)->expiresIn($days)->create(['name' => "day{$days}.example"]);
        }

        $this->artisan('domains:remind')->assertSuccessful();

        Notification::assertNotSentTo($operator, DomainsExpiring::class);
        Notification::assertSentTo($admin, DomainsExpiring::class, function (DomainsExpiring $notification) {
            $text = $notification->toMail()->render()->toHtml();

            return $notification->domains->pluck('name')->all() === ['day0.example', 'day1.example', 'day7.example', 'day30.example']
                && str_contains($text, 'day7.example');
        });
    }

    public function test_nothing_is_sent_without_domains_or_reminder_days(): void
    {
        Notification::fake();
        User::factory()->admin()->create();

        $this->artisan('domains:remind')->expectsOutput('No reminders for today.');

        Domain::factory()->expiresIn(1)->create();
        config(['domains.reminder_days' => []]);
        $this->artisan('domains:remind')->expectsOutput('No reminders for today.');

        Notification::assertNothingSent();
    }
}
