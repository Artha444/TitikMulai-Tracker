<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Habit;
use App\Policies\HabitPolicy;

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
        //
    }

    protected $policies = [
        // ...
        Habit::class => HabitPolicy::class,
    ];
}
