<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Vendor;
use App\Models\Project;
use App\Models\Contract;
use Spatie\Permission\Models\Role;

use App\Policies\UserPolicy;
use App\Policies\RolePolicy;
use App\Policies\InvoicePolicy;
use App\Policies\VendorPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\ContractPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Role::class => RolePolicy::class, // Register Spatie Role policy
        Invoice::class => InvoicePolicy::class,
        Vendor::class => VendorPolicy::class,
        Project::class => ProjectPolicy::class,
        Contract::class => ContractPolicy::class,
        \App\Models\Rfq::class => \App\Policies\RfqPolicy::class,
        \App\Models\Bid::class => \App\Policies\BidPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Optionally add a fallback for super_admin role
        Gate::before(function ($user, $ability) {
            if ($user->hasRole('super_admin')) {
                return true;
            }
        });
    }
}
