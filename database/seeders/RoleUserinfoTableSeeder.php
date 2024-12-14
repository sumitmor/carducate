<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Userinfo;
use App\Models\Role;

class RoleUserinfoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userinfos = Userinfo::all();
        $roles = Role::all()->except(1);

        foreach ($userinfos as $userinfo) {
            // Wähle zufällig 1 bis 3 Roles für userinfo
            $randomRole = $roles->random(rand(1, 2))->pluck('id');
            
            // roles zuweisen
            $userinfo->roles()->syncWithoutDetaching($randomRole);
        }
        
        //assign admin role to dummy admin user
        Userinfo::find(11)->roles()->syncWithoutDetaching(Role::find(1));
    }
}
