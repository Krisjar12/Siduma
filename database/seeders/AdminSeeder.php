<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@siduma.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        Admin::create([
            'name' => 'Admin SIDUMA',
            'username' => 'admin',
            'email' => 'admin@siduma.ac.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        Admin::create([
            'name' => 'Admin Akademik',
            'username' => 'adminakademik',
            'email' => 'akademik@siduma.ac.id',
            'password' => Hash::make('akademik123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }
}