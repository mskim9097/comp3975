<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pwd = 'P@$$w0rd';
        // Seed user 1
        $email = 'aa@aa.aa';
        $user = User::where('email', '=',$email)->first();
        if ($user === null) {
            $user = User::create([
                'name' => 'Adam Anderson',
                'email' => $email,
                'password' => Hash::make($pwd),
            ]);
        }

        // Seed user 2
        $email = 'bb@bb.bb';
        $user = User::where('email', '=', $email)->first();
        if ($user === null) {
            $user = User::create([
                'name' => 'Beth Brown',
                'email' => $email,
                'password' => Hash::make($pwd),
            ]);
        }
    }
}
