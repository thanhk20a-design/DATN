<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Tuition;
use App\Models\Student;
use App\Observers\TuitionObserver;
use App\Observers\StudentObserver;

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
        // Register Observers to track model changes
        Tuition::observe(TuitionObserver::class);
        Student::observe(StudentObserver::class);
    }
}
