<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call([
            roles_table_seeder::class,
            categories_table_seeder::class,
            sizes_table_seeder::class,
            products_table_seeder::class,
            product_sizes_table_seeder::class,
        ]);
    }
}
