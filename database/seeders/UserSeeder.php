<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'        => 'System Admin',
            'church_name' => 'St. Paul Church',
            'location'    => 'Dar es Salaam',
            'username'    => 'admin',
            'email'       => 'admin@example.com',
            'phone'       => '0712345678',
            'password'    => Hash::make('password'),
            'role'        => 'admin',
            'profile'     => 'default_profile.png',
        ]);

        // Chairperson
        User::create([
            'name'        => 'John Chair',
            'church_name' => 'Wagalatia Church',
            'location'    => 'Dar es Salaam',
            'username'    => 'chair',
            'email'       => 'chair@example.com',
            'phone'       => '0712345679',
            'password'    => Hash::make('password'),
            'role'        => 'chairperson',
            'profile'     => 'default_profile.png',
        ]);

        // Secretary
        User::create([
            'name'        => 'Mary Secretary',
            'church_name' => 'St. Paul Church',
            'location'    => 'Dar es Salaam',
            'username'    => 'secretary',
            'email'       => 'secretary@example.com',
            'phone'       => '0712345680',
            'password'    => Hash::make('password'),
            'role'        => 'secretary',
            'profile'     => 'default_profile.png',
        ]);

        // Member
        User::create([
            'name'        => 'Peter Member',
            'church_name' => 'St. Augustino',
            'location'    => 'Dar es Salaam',
            'username'    => 'member1',
            'email'       => 'member@example.com',
            'phone'       => '0712345581',
            'password'    => Hash::make('password'),
            'role'        => 'member',
            'profile'     => 'default_profile.png',
        ]);
        // Member
        User::create([
            'name'        => 'Daniel Member',
            'church_name' => 'St. Paul Church',
            'location'    => 'Dar es Salaam',
            'username'    => 'member2',
            'email'       => 'member2@example.com',
            'phone'       => '0712345689',
            'password'    => Hash::make('password'),
            'role'        => 'member',
            'profile'     => 'default_profile.png',
        ]);
        // Member
        User::create([
            'name'        => 'Pius Member',
            'church_name' => 'St. Mathew',
            'location'    => 'Dodoma',
            'username'    => 'member3',
            'email'       => 'member3@example.com',
            'phone'       => '0712345681',
            'password'    => Hash::make('password'),
            'role'        => 'member',
            'profile'     => 'default_profile.png',
        ]);
    }
}
