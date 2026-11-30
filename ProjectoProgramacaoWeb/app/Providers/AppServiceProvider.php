<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Client;
use App\Models\RentalRecord;
use App\Policies\ClientPolicy;
use App\Policies\RentalRecordPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(RentalRecord::class, RentalRecordPolicy::class);
        Gate::policy(Client::class, ClientPolicy::class);

        Gate::define('rent', fn ($user): bool => $user instanceof Client);

        Gate::define('admin.view', fn ($user): bool => $user instanceof Admin);

        Gate::define(
            'admin.manage-inventory',
            fn ($user): bool => $user instanceof Admin && ($user->isFull() || $user->isPartial())
        );

        Gate::define(
            'admin.process-rentals',
            fn ($user): bool => $user instanceof Admin && ($user->isFull() || $user->isPartial())
        );

        Gate::define(
            'admin.force-edit-clients',
            fn ($user): bool => $user instanceof Admin && $user->isFull()
        );

        Gate::define(
            'admin.manage-admins',
            fn ($user): bool => $user instanceof Admin && $user->isFull()
        );
    }
}
