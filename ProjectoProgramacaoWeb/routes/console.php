<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

# app\Console\Commands aplicando-se a ActivateDueRentals.php e ReleaseExpiredTickets.php

# php artisan schedule:run | php artisan rentals:activate-due | php artisan tickets:release-expired
Schedule::command('rentals:activate-due')->daily()->withoutOverlapping();
Schedule::command('tickets:release-expired')->daily()->withoutOverlapping();
