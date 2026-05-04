<?php

namespace App\Providers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
      //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
  public function boot()
    {
        // dd('AppServiceProvider boot() jalan');
        if (app()->runningInConsole()) return; // skip artisan/queue
    
        DB::listen(function ($query) {
            static $logging = false;
    
            if ($logging) return;
            if (stripos($query->sql, 'query_logs') !== false) return;
            if ($query->time < 1) return;
    
            try {
                $logging = true;
    
                $user = null;
                if (Auth::check()) {
                    $user = Auth::user();
                }
    
                DB::table('query_logs')->insert([
                    'query'      => Str::limit($query->sql, 5000),
                    'bindings'   => json_encode($query->bindings, JSON_PARTIAL_OUTPUT_ON_ERROR),
                    'time'       => $query->time,
                    'connection' => $query->connectionName,
                    'user_id'    => $user?->id,
                    'user_name'  => $user?->name ?? 'Guest',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
    
            } catch (\Throwable $e) {
                Log::error('Query log error: ' . $e->getMessage());
            } finally {
                $logging = false;
            }
        });
    }
}
