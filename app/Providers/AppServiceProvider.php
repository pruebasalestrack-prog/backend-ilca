<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        // Registrar consultas durante debugging local para identificar consultas lentas
        if (app()->environment(['local', 'development', 'dev'])) {
            DB::listen(function ($query) {
                // Registrar solo consultas lentas para reducir ruido
                $threshold = (int) env('SLOW_QUERY_MS', 200); // ms
                if ($query->time > $threshold) {
                    Log::warning('SQL_SLOW', [
                        'sql' => $query->sql,
                        'bindings' => $query->bindings,
                        'time_ms' => $query->time,
                    ]);
                }
            });
        }
    }
}
