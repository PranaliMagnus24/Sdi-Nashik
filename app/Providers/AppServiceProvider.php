<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\NavigationMenu;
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
        Paginator::useBootstrap();
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $userRoles = Auth::user()->roles->pluck('name')->toArray();
                $menus = NavigationMenu::where('is_active', true)
                ->get()
                ->filter(function ($menu) use ($userRoles) {
                    if (!$menu->roles) return true;
                    $allowedRoles = json_decode($menu->roles, true) ?? [];
                    return count(array_intersect($allowedRoles, $userRoles)) > 0;
                })
                ->sortBy('order')
                ->groupBy('parent_id');
                $view->with('navigationMenus', $menus);
            }
        });
    }
}
