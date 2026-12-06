<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Company;
use App\Models\Evaluation;
use App\Models\Internship;
use App\Models\LogbookEntry;
use App\Models\Placement;
use App\Models\Skill;
use App\Models\Student;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Fix the random seed so every fresh seed produces the same demo dataset.
        // This keeps the documented demo accounts, internships and counts stable.
        mt_srand(20261205);

        $skills = Skill::all();
        $skillIds = $skills->pluck('id')->all();

        // Create 20 students
        $departments = ['Computer Science', 'Software Engineering', 'Information Technology', 'Data Science', 'Cybersecurity', 'Web Development', 'Mobile Development'];
        $locations = ['New York, NY', 'San Francisco, CA', 'Los Angeles, CA', 'Seattle, WA', 'Austin, TX', 'Boston, MA', 'Chicago, IL', 'Denver, CO', 'Remote'];
        
        $students = [];
        for ($i = 1; $i <= 20; $i++) {
            $user = User::create([
                'name' => "Student $i",
                'email' => "student$i@test.com",
                'password' => Hash::make('password'),
                'role' => 'student',
                'status' => 'active',
            ]);

            $cvPath = 'cvs/demo-student-' . $i . '.pdf';
            $cvPdf = Pdf::loadHTML(
                '<h1 style="color:#0d9488;">Curriculum Vitae</h1>'
                . '<h2>' . e("Student $i") . '</h2>'
                . '<p><strong>Student No:</strong> ' . e(sprintf('STU%04d', 2024000 + $i)) . '</p>'
                . '<p><strong>Department:</strong> ' . e($departments[array_rand($departments)]) . '</p>'
                . '<p>Demo CV generated for the Internship Matching and Placement Management System.</p>'
            )->output();

            Storage::disk('private')->put($cvPath, $cvPdf);

            $student = Student::create([
                'user_id' => $user->id,
                'student_no' => sprintf('STU%04d', 2024000 + $i),
                'department' => $departments[array_rand($departments)],
                'gpa' => round(mt_rand(250, 400) / 100, 2),
                'preferred_location' => $locations[array_rand($locations)],
                'available_from' => now()->addDays(mt_rand(0, 60))->format('Y-m-d'),
                'cv_path' => $cvPath,
            ]);

            // Attach random skills (3-6 skills)
            $numSkills = min(mt_rand(3, 6), count($skillIds));
            $studentSkills = array_rand($skillIds, $numSkills);
            $student->skills()->attach(array_map(fn($k) => $skillIds[$k], (array)$studentSkills));

            $students[] = $student;
        }

        $this->command->info('Created ' . count($students) . ' students');

        // Create 10 companies
        $companyNames = [
            'TechCorp Solutions', 'InnovateLabs', 'DataFlow Inc', 'CloudNine Systems', 
            'DevHub Technologies', 'CodeCraft Studios', 'PixelPerfect Agency', 
            'Quantum Computing Co', 'Neural Networks Ltd', 'FutureTech Ventures'
        ];

        $companies = [];
        foreach ($companyNames as $index => $name) {
            $user = User::create([
                'name' => $name . ' HR',
                'email' => "company" . ($index + 1) . "@test.com",
                'password' => Hash::make('password'),
                'role' => 'company',
                'status' => 'active',
            ]);

            $company = Company::create([
                'user_id' => $user->id,
                'company_name' => $name,
                'location' => $locations[array_rand($locations)],
                'description' => "Leading technology company specializing in innovative solutions for modern businesses.",
            ]);

            $companies[] = $company;
        }

        // One pending company so the administrator approval flow can be demonstrated.
        $pendingUser = User::create([
            'name' => 'Blue Nile Software HR',
            'email' => 'pending.company@test.com',
            'password' => Hash::make('password'),
            'role' => 'company',
            'status' => 'pending',
        ]);

        Company::create([
            'user_id' => $pendingUser->id,
            'company_name' => 'Blue Nile Software',
            'location' => $locations[array_rand($locations)],
            'description' => 'A newly registered company awaiting administrator approval. Use this account to demonstrate the approval workflow.',
        ]);

        $this->command->info('Created ' . count($companies) . ' approved companies and 1 pending company');

        // Create 30 internships
        $internshipTitles = [
            'Frontend Developer Intern', 'Backend Developer Intern', 'Full Stack Intern',
            'Data Science Intern', 'Machine Learning Intern', 'DevOps Intern',
            'Mobile App Developer Intern', 'QA Engineer Intern', 'UI/UX Design Intern',
            'Cybersecurity Intern', 'Cloud Engineering Intern', 'Database Intern',
            'API Development Intern', 'Testing Automation Intern', 'Product Management Intern',
        ];

        $internships = [];
        for ($i = 1; $i <= 30; $i++) {
            $company = $companies[array_rand($companies)];
            $title = $internshipTitles[array_rand($internshipTitles)];
            $dept = $departments[array_rand($departments)];
            $startDate = now()->addDays(mt_rand(30, 120));
            
            $internship = Internship::create([
                'company_id' => $company->id,
                'title' => $title . ' ' . $i,
                'description' => "We are looking for a motivated $title to join our team. You will work on real projects and learn from experienced mentors.",
                'department' => $dept,
                'location' => $company->location,
                'slots' => mt_rand(1, 3),
                'start_date' => $startDate->format('Y-m-d'),
                'deadline' => $startDate->subDays(mt_rand(10, 30))->format('Y-m-d'),
                'status' => 'open',
            ]);

            // Attach random skills (2-5 skills)
            $numSkills = min(mt_rand(2, 5), count($skillIds));
            $internshipSkills = array_rand($skillIds, $numSkills);
            $internship->skills()->attach(array_map(fn($k) => $skillIds[$k], (array)$internshipSkills));

            $internships[] = $internship;
        }

        $this->command->info('Created ' . count($internships) . ' internships');

        // Create applications (each student applies to 2-5 internships)
        $applicationCount = 0;
        $internshipsCollection = collect($internships);
        foreach ($students as $student) {
            $numApplications = mt_rand(2, 5);
            $shuffledInternships = $internshipsCollection->shuffle()->take($numApplications);
            
            foreach ($shuffledInternships as $internship) {
                // Check if already applied
                if (Application::where('student_id', $student->id)->where('internship_id', $internship->id)->exists()) {
                    continue;
                }

                Application::create([
                    'student_id' => $student->id,
                    'internship_id' => $internship->id,
                    'match_score' => mt_rand(30, 95) / 100 * 100, // 30-95%
                    'status' => collect(['pending', 'shortlisted', 'accepted', 'rejected'])->random(),
                ]);
                $applicationCount++;
            }
        }

        $this->command->info('Created ' . $applicationCount . ' applications');

        // Create some placements (5-8)
        $acceptedApps = Application::where('status', 'accepted')->get();
        $placedCount = 0;
        
        foreach ($acceptedApps as $app) {
            if ($placedCount >= 8) break;
            
            // Check if student already has placement
            if (Placement::where('student_id', $app->student_id)->where('status', 'active')->exists()) {
                continue;
            }

            // Check internship slots
            $internship = Internship::find($app->internship_id);
            $acceptedCount = Application::where('internship_id', $internship->id)->where('status', 'accepted')->count();
            if ($acceptedCount > $internship->slots) {
                continue;
            }

            Placement::create([
                'student_id' => $app->student_id,
                'internship_id' => $app->internship_id,
                'supervisor_id' => null,
                'start_date' => $internship->start_date,
                'end_date' => $internship->start_date->copy()->addMonths(3),
                'status' => 'active',
            ]);
            $placedCount++;
        }

        $this->command->info('Created ' . $placedCount . ' placements');

        // Create supervisors
        $supervisorNames = ['Dr. Sarah Johnson', 'Prof. Michael Chen', 'Dr. Emily Davis', 'Prof. James Wilson'];
        $supervisors = [];
        foreach ($supervisorNames as $index => $name) {
            $supervisors[] = User::create([
                'name' => $name,
                'email' => "supervisor" . ($index + 1) . "@test.com",
                'password' => Hash::make('password'),
                'role' => 'supervisor',
                'status' => 'active',
            ]);
        }

        $this->command->info('Created ' . count($supervisorNames) . ' supervisors');

        // Assign supervisors to placements, add logbook entries, and create sample evaluations.
        $allPlacements = Placement::with('internship.company')->get();
        foreach ($allPlacements as $index => $placement) {
            $supervisor = $supervisors[$index % count($supervisors)];
            $placement->update(['supervisor_id' => $supervisor->id]);

            $activities = [
                'Orientation and environment setup; reviewed the team wiki, repository structure, and development workflow.',
                'Implemented the first assigned module and opened a pull request for review.',
                'Addressed review comments, added input validation, and wrote unit tests for the module.',
                'Joined sprint planning and paired with a senior developer on API integration.',
                'Documented the module and presented a short progress update at the team stand-up.',
            ];

            $entryCount = 2 + ($index % 3);

            for ($week = 1; $week <= $entryCount; $week++) {
                LogbookEntry::create([
                    'placement_id' => $placement->id,
                    'week_no' => $week,
                    'activities' => $activities[($week - 1) % count($activities)],
                    'supervisor_comment' => $week === 1
                        ? 'Good start — keep documenting what you learn each week.'
                        : null,
                ]);
            }

            if ($index % 2 === 0) {
                Evaluation::create([
                    'placement_id' => $placement->id,
                    'evaluator_id' => $supervisor->id,
                    'evaluator_role' => 'supervisor',
                    'score' => mt_rand(65, 98),
                    'comments' => 'Consistent progress and good professionalism throughout the placement.',
                ]);
            }

            if ($index % 3 === 0 && $placement->internship && $placement->internship->company) {
                Evaluation::create([
                    'placement_id' => $placement->id,
                    'evaluator_id' => $placement->internship->company->user_id,
                    'evaluator_role' => 'company',
                    'score' => mt_rand(60, 95),
                    'comments' => 'Delivered assigned tasks on time and worked well with the team.',
                ]);
            }
        }

        $this->command->info('Assigned supervisors, created logbook entries and sample evaluations');

        $this->command->info('=== DEMO DATA CREATED ===');
        $this->command->info('Demo Login Credentials:');
        $this->command->info('Admin: admin@test.com / password');
        $this->command->info('Students: student1@test.com to student20@test.com / password');
        $this->command->info('Companies: company1@test.com to company10@test.com / password');
        $this->command->info('Supervisors: supervisor1@test.com to supervisor4@test.com / password');
    }
}