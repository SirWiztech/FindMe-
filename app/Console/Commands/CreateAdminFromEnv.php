<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdminFromEnv extends Command
{
    protected $signature = 'findme:admin';

    protected $description = 'Create or promote the FindMe admin user from the FINDME_ADMIN_* environment variables';

    public function handle(): int
    {
        $name = config('findme.admin_name') ?: 'FindMe Admin';
        $email = config('findme.admin_email');
        $password = config('findme.admin_password');

        if (! filled($email) || ! filled($password)) {
            $this->error('Set FINDME_ADMIN_EMAIL and FINDME_ADMIN_PASSWORD in your .env file first.');

            return self::FAILURE;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('FINDME_ADMIN_EMAIL must be a valid email address.');

            return self::FAILURE;
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->forceFill([
            'name' => $name,
            'password' => $password,
            'is_admin' => true,
            'email_verified_at' => now(),
        ])->save();

        $this->info("Admin user ready: {$email}");

        return self::SUCCESS;
    }
}
