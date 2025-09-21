<?php

namespace php\panel\database\Seeders;

use Illuminate\Database\Seeder;
use php\panel\database\Seeders\EggSeeder;
use php\panel\database\Seeders\NestSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $this->call(NestSeeder::class);
        $this->call(EggSeeder::class);
    }
}
