<?php

namespace App\Providers;

use App\Models\Chamado;
use App\Policies\ChamadoPolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(Chamado::class, ChamadoPolicy::class);
    }
}
