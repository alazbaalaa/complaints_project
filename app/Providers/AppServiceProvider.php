<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// app/Providers/AppServiceProvider.php 
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Eloquent\UserRepository;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        
    // ... other interfaces and implementations
    $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    $this->app->bind(\App\Repositories\Interfaces\OtpRepositoryInterface::class, \App\Repositories\Eloquent\OtpRepository::class);
    $this->app->bind(\App\Repositories\Interfaces\ComplaintRepositoryInterface::class, \App\Repositories\Eloquent\ComplaintRepository::class);
    $this->app->bind(\App\Repositories\Interfaces\ComplaintHistoryRepositoryInterface::class, \App\Repositories\Eloquent\ComplaintHistoryRepository::class);
    $this->app->bind(\App\Repositories\Interfaces\MediaRepositoryInterface::class, \App\Repositories\Eloquent\MediaRepository::class);
    $this->app->bind(\App\Repositories\Interfaces\AgencyRepositoryInterface::class, \App\Repositories\Eloquent\AgencyRepository::class);
    $this->app->bind(\App\Repositories\Interfaces\AddressRepositoryInterface::class, \App\Repositories\Eloquent\AddressRepository::class);
    $this->app->bind(\App\Repositories\Interfaces\ComplaintTypeRepositoryInterface::class, \App\Repositories\Eloquent\ComplaintTypeRepository::class);
    $this->app->bind(\App\Repositories\Interfaces\ReportRepositoryInterface::class, \App\Repositories\Eloquent\ReportRepository::class);
    $this->app->bind(\App\Repositories\Interfaces\NotificationRepositoryInterface::class, \App\Repositories\Eloquent\NotificationRepository::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

}



