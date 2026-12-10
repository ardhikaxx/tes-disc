<?php

namespace App\Providers;

use App\Models\AppSetting;
use App\Models\DiscAttempt;
use App\Policies\DiscAttemptPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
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
        Paginator::useBootstrapFive();

        Gate::policy(DiscAttempt::class, DiscAttemptPolicy::class);

        RateLimiter::for('admin-login', function (Request $request): Limit {
            $email = Str::lower($request->string('email')->toString());

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });

        RateLimiter::for('disc-start', function (Request $request): Limit {
            return Limit::perMinute(15)->by($request->ip());
        });

        RateLimiter::for('disc-save', function (Request $request): Limit {
            return Limit::perMinute(120)->by($request->session()->getId().'|'.$request->ip());
        });

        View::composer(['layouts.*', 'public.*', 'admin.*'], function ($view): void {
            try {
                $settings = Schema::hasTable('app_settings')
                    ? AppSetting::allKeyed()
                    : [];
            } catch (\Throwable) {
                $settings = [];
            }

            $view->with('appSettings', $settings);
        });
    }
}
