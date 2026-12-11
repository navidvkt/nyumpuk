<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder = "saklar" utama saat menjalankan "php artisan db:seed".
 * Ia memanggil NyumpukSeeder yang berisi data demo.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(NyumpukSeeder::class);
    }
}
