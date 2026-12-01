<?php

namespace Database\Seeders;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->command->info('Admin created: admin@test.com / password');

        // Create skills
        $skills = [
            'Laravel', 'PHP', 'JavaScript', 'React', 'Vue.js', 
            'Python', 'Django', 'Node.js', 'Express.js',
            'MySQL', 'PostgreSQL', 'MongoDB', 'Redis',
            'Docker', 'AWS', 'Azure', 'Google Cloud',
            'Git', 'CI/CD', 'REST API', 'GraphQL',
            'HTML/CSS', 'Tailwind CSS', 'Bootstrap',
            'TypeScript', 'Java', 'Spring Boot',
            'C#', '.NET Core', 'Go', 'Rust',
            'Machine Learning', 'Data Analysis', 'Pandas',
            'TensorFlow', 'PyTorch', 'NLP',
            'UI/UX Design', 'Figma', 'Adobe XD',
            'Project Management', 'Agile', 'Scrum',
            'Testing', 'Jest', 'PHPUnit', 'Cypress'
        ];

        foreach ($skills as $skill) {
            Skill::firstOrCreate(['name' => $skill]);
        }

        $this->command->info('Skills created: ' . Skill::count());
    }
}