<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use App\View\Composers\SidebarComposer;
use App\View\Composers\SuperadminSidebarComposer;
use App\Listeners\LogUserActivity;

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
        // Register view composer untuk sidebar dinamis admin
        View::composer('layouts.sidebar-menu', SidebarComposer::class);
        
        // Register view composer untuk sidebar dinamis superadmin  
        View::composer('layouts.sidebar-menu', SuperadminSidebarComposer::class);
        
        // Register event listeners untuk activity logging
        Event::listen(Login::class, LogUserActivity::class);
        Event::listen(Logout::class, LogUserActivity::class);
        Event::listen(Registered::class, LogUserActivity::class);
    }
}
