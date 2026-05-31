<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\AssetLog;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        view()->composer('partials.navbar', function ($view) {
            $notifications = AssetLog::with('asset')
                ->latest()
                ->limit(5)
                ->get();

            $view->with('notifications', $notifications);
        });
    }
}
