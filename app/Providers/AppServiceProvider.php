<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\DispatchRequest;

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
        // Make the notification count and recent requests available to all views (*)
        View::composer('*', function ($view) {
            
            // Count the exact number of incoming pending requests
            $navNotifCount = DispatchRequest::where('status', 'Pending')->count();
            
            // Get the 5 most recent incoming requests for the dropdown list
            $navNotifications = DispatchRequest::with('user')
                ->where('status', 'Pending')
                ->latest()
                ->take(5)
                ->get();

            $view->with(compact('navNotifications', 'navNotifCount'));
        });
    }
}