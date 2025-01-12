<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    protected static ?string $password;
    public function run(): void
    {
        //User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@admin.de',
            'email_verified_at' => now(),
            'password' => Hash::make('adminPassword'),
            'remember_token' => Str::random(10),
        ]);

        User::factory()->create([
            'name' => 'lehrer',
            'email' => 'lehrer@lehrer.de',
            'email_verified_at' => now(),
            'password' => Hash::make('lehrerPassword'),
            'remember_token' => Str::random(10),
        ]);

        User::factory()->create([
            'name' => 'schueler',
            'email' => 'schueler@schueler.de',
            'email_verified_at' => now(),
            'password' => Hash::make('schuelerPassword'),
            'remember_token' => Str::random(10),
        ]);

        User::factory()->create([
            'name' => 'benutzer',
            'email' => 'benutzer@benutzer.de',
            'email_verified_at' => now(),
            'password' => Hash::make('benutzerPassword'),
            'remember_token' => Str::random(10),
        ]);
    }
}
