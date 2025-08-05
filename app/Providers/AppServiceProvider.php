<?php

namespace App\Providers;

use App\Repositories\Contracts\PrivacyTermsRepoInterface;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\SiteContentInterface;
use App\Repositories\PrivacyTermsRepository;
use App\Repositories\SiteContentRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // $this->app->bind(\App\Repositories\SiteContentRepository::class);
        $this->app->bind(SiteContentInterface::class, SiteContentRepository::class);
        $this->app->bind(PrivacyTermsRepoInterface::class, PrivacyTermsRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
