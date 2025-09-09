<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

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
        // Filament::serving(function () {
        //     Filament::registerRenderHook(
        //         'filament.topbar.actions',
        //         fn() => view('components.notification-icon')
        //     );
        // });

        if (Auth::check()) {
            DB::table('users')->where('id', Auth::id())->update(['last_seen' => now()]);
        }
    }

    // public const HOME = '/redirect-by-role';
}
