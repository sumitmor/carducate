<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Model::unguard();

        $this-> call([UserTableSeeder::class]);

        $this-> call([UserinfoTableSeeder::class]);

        $this-> call([RoleTableSeeder::class]);

        $this-> call([FaqTableSeeder::class]);

        $this-> call([TicketTableSeeder::class]);

        $this-> call([CourseTableSeeder::class]);

        $this-> call([StackTableSeeder::class]);

        $this-> call([CardTableSeeder::class]);

        $this-> call([GroupingTableSeeder::class]);

        $this-> call([CategoryTableSeeder::class]);

        //Pivot Tables
        $this-> call([GroupingCourseTableSeeder::class]);
        $this-> call([RoleUserinfoTableSeeder::class]);
        $this-> call([CourseUserinfoTableSeeder::class]);
        $this-> call([GroupingUserinfoTableSeeder::class]);
        $this-> call([CardCategoryTableSeeder::class]);
    }
}
