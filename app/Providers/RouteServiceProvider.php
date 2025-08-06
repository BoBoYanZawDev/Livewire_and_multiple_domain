<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        parent::boot();
    }

    public function map(): void
    {
        $host = request()->getHost();

        if ($host === 'site1.com') {
            $this->mapSite1Routes();
        } elseif ($host === 'site2.com') {
            $this->mapSite2Routes();
        } else {
            $this->mapDefaultRoutes();
        }
    }

    protected function mapSite1Routes(): void
    {
        Route::middleware('web')
            ->group(base_path('routes/site1.php'));
    }

    protected function mapSite2Routes(): void
    {
        Route::middleware('web')
            ->group(base_path('routes/site2.php'));
    }

    protected function mapDefaultRoutes(): void
    {
        Route::middleware('web')
            ->group(base_path('routes/web.php'));
    }
}
