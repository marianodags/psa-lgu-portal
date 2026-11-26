<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        if (!$admin) {
            return;
        }

        Announcement::create([
            'title' => 'Annual LGU Data Submission 2024 Now Open',
            'content' => 'The annual LGU data submission for 2024 is now open. All LGUs are required to submit their complete data sets by March 31, 2024. Please access your assigned Google Drive folder for templates and submission guidelines.',
            'type' => 'Submission',
            'is_published' => true,
            'published_at' => now()->subDays(30),
            'expires_at' => now()->addDays(60),
            'created_by' => $admin->id,
        ]);

        Announcement::create([
            'title' => 'Reminder: Monthly Statistical Reports Due',
            'content' => 'This is a reminder that monthly statistical reports are due on the 15th of each month. Please ensure timely submission through your assigned Google Forms link. Late submissions may affect compliance ratings.',
            'type' => 'Deadline',
            'is_published' => true,
            'published_at' => now()->subDays(5),
            'expires_at' => now()->addDays(25),
            'created_by' => $admin->id,
        ]);

        Announcement::create([
            'title' => 'New Submission Portal Features',
            'content' => 'We have updated the submission portal with new features including improved search functionality, status tracking, and automated deadline notifications. Please explore the new interface and provide feedback.',
            'type' => 'System',
            'is_published' => true,
            'published_at' => now()->subDays(2),
            'expires_at' => now()->addDays(30),
            'created_by' => $admin->id,
        ]);

        Announcement::create([
            'title' => 'Quarterly Compliance Report Q1 2024',
            'content' => 'The first quarterly compliance report for 2024 is now due. All LGUs must submit their Q1 compliance reports by April 30, 2024. The template is available in your assigned Google Drive folder.',
            'type' => 'Submission',
            'is_published' => true,
            'published_at' => now()->subDays(10),
            'expires_at' => now()->addDays(20),
            'created_by' => $admin->id,
        ]);

        Announcement::create([
            'title' => 'Special Data Collection: Disaster Preparedness',
            'content' => 'A special data collection on LGU disaster preparedness and response capabilities has been launched. This is a one-time collection with a deadline of September 30, 2024. Please refer to the submission guidelines for required documents.',
            'type' => 'Submission',
            'is_published' => true,
            'published_at' => now()->subDays(15),
            'expires_at' => now()->addDays(90),
            'created_by' => $admin->id,
        ]);
    }
}