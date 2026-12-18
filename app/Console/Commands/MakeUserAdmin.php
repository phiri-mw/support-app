<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;

#[Signature('app:make-user-admin')]
#[Description('Command description')]
class MakeUserAdmin extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
         $adminRole = Role::where('name', 'admin')->first();

        if (! $adminRole) {
            $this->error('Admin role not found. Run: php artisan db:seed --class=RoleSeeder');
            return self::FAILURE;
        }

        $email = $this->argument('email');
        $user = $email ? User::where('email', $email)->first() : User::first();

        if (! $user) {
            $this->error('No matching user found.');
            return self::FAILURE;
        }

        $user->update(['role_id' => $adminRole->id]);

        $this->info("Success! {$user->name} ({$user->email}) is now an admin.");
        return self::SUCCESS;
    }

}
