<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Models\Report;
use App\Policies\CategoryPolicy;
use App\Policies\ListingPolicy;
use App\Policies\UserPolicy;
use App\Policies\ReportPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Listing::class => ListingPolicy::class,
        User::class => UserPolicy::class,
        Category::class => CategoryPolicy::class,
        Report::class => ReportPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
