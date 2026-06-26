<?php

namespace Database\Seeders;

use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $position = Position::where('slug', 'super-admin')->first();

        $user = User::updateOrCreate(
            ['email' => 'admin@shiloh.com'],
            [
                'name' => 'Super Admin',
                'phone' => '3000000000',
                'status' => 'active',
                'position_id' => optional($position)->id,
                'password' => Hash::make('Password123*'),
            ]
        );

        $user->assignRole('super_admin');
    }
}
