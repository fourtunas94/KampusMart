<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Notification;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $count = 0;
            if (Auth::guard('web')->check()) {
                $count = Notification::where('user_id', Auth::guard('web')->id())
                    ->where('is_read', false)
                    ->count();
            }
            $view->with('notifCount', $count);
        });
    }
}