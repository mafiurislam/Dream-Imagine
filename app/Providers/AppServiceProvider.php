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
        // Guarantee required writable storage directories and SQLite database file exist (prevents Hostinger 500 errors)
        $dirs = [
            storage_path('framework/cache/data'),
            storage_path('framework/sessions'),
            storage_path('framework/views'),
            storage_path('logs'),
        ];

        foreach ($dirs as $dir) {
            if (! is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
        }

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
