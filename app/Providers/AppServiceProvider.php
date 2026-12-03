<?php

namespace App\Providers;

use App\Models\Consultation;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Guarantee SQLite database file exists before migrations or queries run (prevents Hostinger Step 6 errors)
        $sqlitePath = database_path('database.sqlite');
        if (! is_file($sqlitePath) && is_dir(dirname($sqlitePath)) && is_writable(dirname($sqlitePath))) {
            @touch($sqlitePath);
        }
    }

    public function boot(): void
    {
        View::composer('admin.*', function ($view): void {
            $newLeadsCount = 0;
            try {
                if (Schema::hasTable('consultations')) {
                    $newLeadsCount = Consultation::where('status', 'new')->count();
                }
            } catch (\Throwable) {
                $newLeadsCount = 0;
            }
            $view->with('newLeadsCount', $newLeadsCount);
        });
    }
}
