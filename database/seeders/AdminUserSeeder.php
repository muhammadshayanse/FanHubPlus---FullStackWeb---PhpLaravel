<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('FANHUB_ADMIN_EMAIL', 'shayandeveloper01@gmail.com');
        $admin = User::withTrashed()->where('email', $email)->first();

        if (! $admin) {
            $password = env('FANHUB_ADMIN_PASSWORD');

            if (! is_string($password) || strlen($password) < 12) {
                throw new \RuntimeException('Set FANHUB_ADMIN_PASSWORD to a unique password of at least 12 characters before seeding the admin account.');
            }

            $admin = new User;
            $admin->fill([
                'name' => 'Admin',
                'email' => $email,
                'password' => Hash::make($password),
            ]);
            $admin->forceFill([
                'password_changed_at' => now(),
                'is_admin' => true,
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ])->save();
        }

        // Keep legacy installations aligned with the admin flag used by the
        // authorization middleware without resetting an existing password.
        if (! $admin->is_admin || ($admin->role !== 'super_admin' && (int) $admin->id === (int) config('fanhub.super_admin_id', 1))) {
            $admin->forceFill(['is_admin' => true, 'role' => 'super_admin'])->save();
        }
    }
}
