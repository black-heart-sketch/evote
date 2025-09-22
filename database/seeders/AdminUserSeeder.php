<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure roles exist
        foreach (['Admin','ElectionOfficer','CandidateManager','Voter'] as $r) {
            Role::firstOrCreate(['name' => $r]);
        }

        $email = env('SEED_ADMIN_EMAIL', 'admin@example.com');
        $password = env('SEED_ADMIN_PASSWORD', 'password');

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Seed Admin',
                'password' => Hash::make($password),
                'status' => 'active',
            ]
        );

        $user->assignRole('Admin');

        $this->command->info("Admin user ready. Email: {$email}  Password: {$password}");
    }
}
