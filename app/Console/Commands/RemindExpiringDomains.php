<?php

namespace App\Console\Commands;

use App\Models\Domain;
use App\Models\User;
use App\Notifications\DomainsExpiring;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class RemindExpiringDomains extends Command
{
    protected $signature = 'domains:remind';

    protected $description = 'Email administrators about domains that expire soon';

    public function handle(): int
    {
        $domains = Domain::with('company')
            ->where(function ($query) {
                foreach (config('domains.reminder_days') as $days) {
                    $query->orWhereDate('expiration_date', today()->addDays($days));
                }
            })
            ->orderBy('expiration_date')
            ->get();

        if (config('domains.reminder_days') === [] || $domains->isEmpty()) {
            $this->info('No reminders for today.');

            return self::SUCCESS;
        }

        Notification::send(User::query()->where('is_admin', true)->get(), new DomainsExpiring($domains));
        $this->info("Reminder sent for {$domains->count()} domain(s).");

        return self::SUCCESS;
    }
}
