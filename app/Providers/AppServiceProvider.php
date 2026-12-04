<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Services\ProfileService::class, function () {
            return new \App\Services\ProfileService();
        });

        $this->app->singleton(\App\Services\ProjectService::class, function () {
            return new \App\Services\ProjectService();
        });

        $this->app->singleton(\App\Services\SkillService::class, function () {
            return new \App\Services\SkillService();
        });

        $this->app->singleton(\App\Services\ExperienceService::class, function () {
            return new \App\Services\ExperienceService();
        });

        $this->app->singleton(\App\Services\EducationService::class, function () {
            return new \App\Services\EducationService();
        });

        $this->app->singleton(\App\Services\ContactService::class, function () {
            return new \App\Services\ContactService();
        });

        $this->app->singleton(\App\Services\WebsiteSettingService::class, function () {
            return new \App\Services\WebsiteSettingService();
        });

        $this->app->singleton(\App\Services\MailConfigurationService::class, function () {
            return new \App\Services\MailConfigurationService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Dynamically apply database-driven mail configuration if available
        try {
            $this->app->make(\App\Services\MailConfigurationService::class)->applyGlobalConfiguration();
        } catch (\Throwable) {
            // Silently fall back during early boot, migration steps, or CLI setup
        }
    }
}
