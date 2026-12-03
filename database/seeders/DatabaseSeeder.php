<?php

namespace Database\Seeders;

use App\Services\CmsBootstrapService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        CmsBootstrapService::seedIfEmpty();
    }
}
