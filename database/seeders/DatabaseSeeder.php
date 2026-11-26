<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::factory()->create([
            'name' => 'PSA Super Administrator',
            'email' => 'admin@psa.gov.ph',
            'password' => bcrypt('password123'),
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        // Create project admin
        User::factory()->create([
            'name' => 'PSA Project Administrator',
            'email' => 'project@psa.gov.ph',
            'password' => bcrypt('password123'),
            'role' => User::ROLE_PROJECT_ADMIN,
        ]);

        // Seed in order
        $this->call([
            RegionSeeder::class,
            ProvinceSeeder::class,
            LguSeeder::class,
            SubmissionProgramSeeder::class,
            AnnouncementSeeder::class,
            ProjectSeeder::class,
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Super Admin login: admin@psa.gov.ph / password123');
        $this->command->info('Project Admin login: project@psa.gov.ph / password123');
    }
}