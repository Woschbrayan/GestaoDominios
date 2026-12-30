<?php

use App\Console\Commands\RemindExpiringDomains;
use Illuminate\Support\Facades\Schedule;

Schedule::command(RemindExpiringDomains::class)->dailyAt('08:00');
