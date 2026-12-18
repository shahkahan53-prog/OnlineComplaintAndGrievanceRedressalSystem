<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@complaint.com'],
            [
                'name' => 'System Admin',
                'role' => 'admin',
                'password' => Hash::make('Admin@2026#Secure'),
            ]
        );

        $kahanAdmin = User::updateOrCreate(
            ['email' => 'shahkahan245@gmail.com'],
            [
                'name' => 'Kahan Shah',
                'role' => 'admin',
                'password' => Hash::make('Admin@2026#Secure'),
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'user@complaint.com'],
            [
                'name' => 'General User',
                'role' => 'user',
                'password' => Hash::make('Admin@2026#Secure'),
            ]
        );

        if ($user->complaints()->count() === 0) {
            $user->complaints()->createMany([
                [
                    'title' => 'Lab systems are not booting',
                    'description' => 'Most computers in Lab-2 are stuck on the startup screen during first lecture.',
                    'category' => 'Technical',
                    'status' => 'Pending',
                    'priority' => 'High',
                ],
                [
                    'title' => 'Exam timetable conflict',
                    'description' => 'Two core subjects appear to overlap in the timetable for semester 6 students.',
                    'category' => 'Academic',
                    'status' => 'In Progress',
                    'priority' => 'Medium',
                    'admin_remark' => 'Academic office has been informed and draft correction is under review.',
                ],
                [
                    'title' => 'Scholarship document delay',
                    'description' => 'Uploaded scholarship supporting documents are still pending verification after 2 weeks.',
                    'category' => 'Administration',
                    'status' => 'Resolved',
                    'priority' => 'Low',
                    'admin_remark' => 'Documents verified and confirmation email has been sent.',
                ],
            ]);
        }
    }
}
