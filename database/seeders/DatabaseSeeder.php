<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = substr(now()->utc()->format('Y-m-d H:i:s.u'), 0, -3);

        // ----------------------------
        // Seed Roles
        // ----------------------------
        $roles = [
            ['id' => 1, 'name' => 'Administrator', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Admin', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Staff', 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($roles as $roleData) {
            $role = Role::withTrashed()->where('id', $roleData['id'])->first();

            if ($role) {
                if ($role->trashed()) {
                    $role->restore();
                }
            } else {
                Role::create($roleData);
            }
        }

        // Ambil role Administrator
        $adminRole = Role::find(1);

        // ----------------------------
        // Seed Admin User
        // ----------------------------
        $user = User::withTrashed()->where('email', 'surya@gmail.com')->first();

        if ($user) {
            if ($user->trashed()) {
                $user->restore();
            }
        } else {
            $user = User::create([
                'full_name' => 'Surya Mohamad',
                'email' => 'surya@gmail.com',
                'password' => Hash::make('password123'),
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // ----------------------------
        // Assign Administrator Role (via UserRole)
        // ----------------------------
        if ($adminRole) {
            $exists = UserRole::where('user_id', $user->id)
                ->where('role_id', $adminRole->id)
                ->exists();

            if (! $exists) {
                UserRole::create([
                    'user_id' => $user->id,
                    'role_id' => $adminRole->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
