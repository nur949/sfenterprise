<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Chairman, MD and GM messages in Bangla from the client (2026-10-26), written to the same settings
 * the admin Leadership Messages form edits. Re-running overwrites admin edits to these fields.
 *
 *   php artisan db:seed --class=LeadershipMessageSeeder
 */
class LeadershipMessageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (require database_path('seeders/data/leadership.php') as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
