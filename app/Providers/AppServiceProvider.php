<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        \Illuminate\Support\Facades\View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            if (! $user) {
                return;
            }

            app(\App\Services\NotificationFeed::class)->sync($user);
            $query = \App\Models\NotificationHistory::where('id_akun', $user->id_akun)->whereNull('read_at');
            $view->with('unreadCount', (clone $query)->count());
            $view->with('unreadNotifications', $query->latest('id')->limit(5)->get());
        });
    }
}
