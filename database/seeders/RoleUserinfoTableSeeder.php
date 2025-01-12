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
        /*
        $userinfos = Userinfo::all();
        $roles = Role::all()->except(1);

        foreach ($userinfos as $userinfo) {
            // Wähle zufällig 1 bis 3 Roles für userinfo
            $randomRole = $roles->random(rand(1, 2))->pluck('id');
            
            // roles zuweisen
            $userinfo->roles()->syncWithoutDetaching($randomRole);
        }
        */
        
        /*
            1: Admin
            2: Lehrer
            3: Schüler
            4: Benutzer
        */
        //Admin: alle rollen
        Userinfo::find(1)->roles()->sync([1, 2, 3, 4]);
        //Lehrer
        Userinfo::find(2)->roles()->sync([2, 3, 4]);
        //schüler
        Userinfo::find(3)->roles()->sync([3, 4]);
        //benutzer
        Userinfo::find(4)->roles()->sync([4]);
    }
}