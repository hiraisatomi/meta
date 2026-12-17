<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * `php artisan migrate --seed` / `php artisan db:seed` の入口。
     * 離乳食データ（4時期＋サンプルレシピ）は BabyFoodSeeder が投入する。
     */
    public function run(): void
    {
        $this->call(BabyFoodSeeder::class);
    }
}
