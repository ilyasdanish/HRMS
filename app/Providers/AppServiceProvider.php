<?php

namespace App\Providers;

use App\Models\AttendanceClockHistory;
use App\Observers\AttendanceClockHistoryObserver;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use App\Http\Services\MenuService;
use Laravel\Telescope\Telescope;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        // Register the MenuService
        $this->app->singleton(MenuService::class, function ($app) {
            return new MenuService();
        });

        if (env('TELESCOPE_KEY', false) | $this->app->isLocal()) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(MenuService $menuService): void
    {
        //
        Vite::macro('image', fn ($asset) => $this->asset("resources/images/{$asset}"));

        // Share menu data with all views
        View::composer('*', function ($view) use ($menuService) {
            $view->with('menuItems', $menuService->getMenuItems());
        });

        AttendanceClockHistory::observe(AttendanceClockHistoryObserver::class);
    }
}
