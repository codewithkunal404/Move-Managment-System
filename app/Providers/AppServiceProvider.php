<?php

namespace App\Providers;

use App\Models\MoveOutRequest;
use App\Policies\MoveOutRequestPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     */
    protected $policies = [
        MoveOutRequest::class => MoveOutRequestPolicy::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register policies
        Gate::policy(MoveOutRequest::class, MoveOutRequestPolicy::class);
    }
}
