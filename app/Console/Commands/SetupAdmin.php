<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Database\Seeders\PermissionsSeeder;

class SetupAdmin extends Command
{
    protected $signature = 'app:setup-admin {email} {--name=Administrator} {--password=}';
    protected $description = 'Create or update an admin user and assign admin role/permissions';

    public function handle(): int
    {
        $email = (string)$this->argument('email');
        $name = (string)$this->option('name');
        $password = (string)($this->option('password') ?? 'admin12345');

        $this->call(PermissionsSeeder::class);

        $user = User::firstOrCreate(['email' => $email], [
            'name' => $name,
            'password' => $password, // hashed by cast
        ]);

        $role = Role::firstOrCreate(['name' => 'admin']);
        $user->assignRole($role);

        $this->info("Admin ready: {$user->email}");
        return self::SUCCESS;
    }
}

