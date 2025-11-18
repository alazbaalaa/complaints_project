<?php

namespace App\Providers;

use App\Models\Complaint;
use App\Models\Media;
use App\Models\Notification;
use App\Models\User;
use App\Models\Report;
use App\Policies\ComplaintPolicy;
use App\Policies\MediaPolicy;
use App\Policies\NotificationPolicy;
use App\Policies\UserPolicy;
use App\Policies\ReportPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Complaint::class => ComplaintPolicy::class,
        Media::class => MediaPolicy::class,
        Notification::class => NotificationPolicy::class,
        User::class => UserPolicy::class,
        Report::class => ReportPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
