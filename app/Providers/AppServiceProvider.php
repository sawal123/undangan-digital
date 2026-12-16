<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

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
        View::composer('*', function ($view) {
            $halaman = session('halaman', 'Default Title');
            $view->with('halaman', $halaman);
        });

        // Livewire Component Aliases
        Livewire::component('dashboard-demo.kelola.pay.pay', \App\Livewire\DashboardDemo\Kelola\Pay\Pay::class);
        Livewire::component('dashboard.kelola.pay.pay', \App\Livewire\DashboardDemo\Kelola\Pay\Pay::class);

        // Middleware proteksi route harus dijalankan ulang pada request Livewire
        // (POST /livewire/update) agar role, status suspend, dan akses admin
        // tidak bisa dilewati dari halaman yang sudah terbuka.
        Livewire::addPersistentMiddleware([
            \App\Http\Middleware\EnsureAccountIsNotSuspended::class,
            \App\Http\Middleware\EnsureSetupComplete::class,
            \App\Http\Middleware\LogAdminAccessDenied::class,
            \Spatie\Permission\Middleware\RoleMiddleware::class,
            \Spatie\Permission\Middleware\PermissionMiddleware::class,
            \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    }
}
