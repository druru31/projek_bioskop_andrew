<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat Role admin jika belum ada
        $role = Role::firstOrCreate(['name' => 'admin']);

        // 2. Buat User Admin
        $user = User::create([
            'name' => 'Administrator',
            'email' => 'admin@bioskop.com',
            'password' => bcrypt('password123'),
        ]);

        // 3. Beri Role ke User
        $user->assignRole($role);
        
    }
}