<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Bmn;
use App\Models\User;
use App\Policies\BmnPolicy;
use App\Policies\UserPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Bmn::class => BmnPolicy::class,
        User::class => UserPolicy::class,
    ];

    public function register()
    {
        //
    }

    public function boot()
    {
        $this->registerPolicies();

        // Additional authorization rules can be defined here
    }
}