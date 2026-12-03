<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;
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
        if (App::runningInConsole()) {
            try {
                DB::connection()->getPdo();
                $dbName = DB::connection()->getDatabaseName();
                echo "koneksi berhasil: " . $dbName;
            } catch (\Throwable $th) {
                echo "koneksi gagal: " . $th->getMessage() . "\n";
                Log::error("koneksi gagal: " . $th->getMessage());
                exit(1);
            }
        }
    }
}
