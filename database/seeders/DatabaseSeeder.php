<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil ItemSeeder
        $this->call([
            ItemSeeder::class,
        ]);
    }
}