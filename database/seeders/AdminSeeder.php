<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
       User::create([
    'name'     => 'Administrator',
    'email'    => 'admin@gmail.com',
    'password' => bcrypt('admin123'),
    'address'  => 'Bandar Lampung',
    'phone'    => '08123456789',
    'ROLE'     => 'admin',
]);
    }
}