<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'admin@admin.com';
        $password = 'Hello@1985';

        // Use withTrashed in case a soft deleted admin exists
        $user = User::withTrashed()->where('email', $email)->first();

        if (!$user) {
            $user = new User();
            $user->name = 'Admin';
            $user->email = $email;
            $user->password = Hash::make($password);
            $user->status = 1;
            $user->role = 1; // Admin role
            $user->email_verified_at = now();
            $user->save();
        } else {
            // If user exists, update credentials/status
            $user->password = Hash::make($password);
            $user->status = 1;
            $user->role = 1;
            $user->email_verified_at = $user->email_verified_at ?? now();
            $user->save();
        }
    }
}
