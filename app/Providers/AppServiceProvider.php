<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Appointment;
use Illuminate\Support\Facades\View;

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
            // Admin layout ko har page par pending appointments ka data dena
        View::composer('layouts.admin', function ($view) {
            $view->with('pendingCount', Appointment::where('status', 'pending')->count())
                 ->with('latestPending', Appointment::with(['patient.user', 'doctor.user'])
                        ->where('status', 'pending')->latest()->take(3)->get());
        });
}
}
