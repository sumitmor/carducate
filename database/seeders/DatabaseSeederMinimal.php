<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class DatabaseSeederMinimal extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Model::unguard();

        $this->call([UserTableSeeder::class]);
        $this->call([UserinfoTableSeeder::class]);
        $this->call([RoleTableSeeder::class]);

        $this-> call([RoleUserinfoTableSeeder::class]);
    }
}
