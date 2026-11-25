<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Create the admin account from ADMIN_EMAIL / ADMIN_PASSWORD, or promote
     * an existing account with that email to admin.
     */
    public function run(): void
    {
        $email = config('uarchive.admin.email');
        $password = config('uarchive.admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('ADMIN_EMAIL or ADMIN_PASSWORD is not set in .env; skipping admin account.');

            return;
        }

        $existingName = User::where('email', $email)->value('name');

        // role and email_verified_at are not fillable, so lift the guard for this trusted seeder.
        Model::unguarded(fn () => User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $existingName ?? 'uArchive Admin',
                'password' => $password,
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ],
        ));

        $this->command?->info("Admin account ready: {$email}");
    }
}
