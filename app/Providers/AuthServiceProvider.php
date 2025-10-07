<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

class AuthServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // $this->registerPolicies();
        // Passport::routes();

        // // Optional: atur token expiry
        // Passport::tokensExpireIn(now()->addHours(2));
        // Passport::refreshTokensExpireIn(now()->addDays(30));
    }
}
