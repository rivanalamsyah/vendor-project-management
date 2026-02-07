<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Repositories\Contracts\VendorRepositoryInterface::class, \App\Repositories\Eloquent\EloquentVendorRepository::class);
        $this->app->bind(\App\Repositories\Contracts\ProjectRepositoryInterface::class, \App\Repositories\Eloquent\EloquentProjectRepository::class);
        $this->app->bind(\App\Repositories\Contracts\ContractRepositoryInterface::class, \App\Repositories\Eloquent\EloquentContractRepository::class);
        $this->app->bind(\App\Repositories\Contracts\InvoiceRepositoryInterface::class, \App\Repositories\Eloquent\EloquentInvoiceRepository::class);
        $this->app->bind(\App\Repositories\Contracts\RfqRepositoryInterface::class, \App\Repositories\Eloquent\EloquentRfqRepository::class);
        $this->app->bind(\App\Repositories\Contracts\BidRepositoryInterface::class, \App\Repositories\Eloquent\EloquentBidRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
