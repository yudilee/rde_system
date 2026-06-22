<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'rde:create-admin {--email=admin@rde.local} {--password=admin}';
    protected $description = 'Create an admin user for the application';

    public function handle()
    {
        $email = $this->option('email');
        $password = $this->option('password');

        if (User::where('email', $email)->exists()) {
            $this->info("User {$email} already exists. Resetting password.");
            User::where('email', $email)->update(['password' => Hash::make($password)]);
        } else {
            User::create([
                'name' => 'Admin',
                'email' => $email,
                'password' => Hash::make($password),
            ]);
        }

        $this->info("Admin user created: {$email} / {$password}");
        return 0;
    }
}
