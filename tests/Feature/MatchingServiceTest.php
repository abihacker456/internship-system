<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Internship;
use App\Models\Skill;
use App\Models\Student;
use App\Models\User;
use App\Services\MatchingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MatchingServiceTest extends TestCase
{
    use RefreshDatabase;

    private MatchingService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new MatchingService();
    }

    private function makeStudent(array $attributes = [], array $skills = []): Student
    {
        $user = User::create([
            'name' => 'Match Student',
            'email' => 'match@example.com',
            'password' => 'password',
            'role' => 'student',
            'status' => 'active',
        ]);

        $student = Student::create(array_merge([
            'user_id' => $user->id,
            'student_no' => 'STU1000',
            'department' => 'Computer Science',
            'gpa' => 4.0,
            'preferred_location' => 'Test City',
            'available_from' => now()->subDay()->toDateString(),
        ], $attributes));

        if ($skills) {
            $student->skills()->attach($skills);
        }

        return $student;
    }

    private function makeInternship(array $attributes = [], array $skills = []): Internship
    {
        $companyUser = User::firstOrCreate(
            ['email' => 'match-company@example.com'],
            [
                'name' => 'Match Company',
                'password' => 'password',
                'role' => 'company',
                'status' => 'active',
            ]
        );

        $company = Company::firstOrCreate(
            ['user_id' => $companyUser->id],
            [
                'company_name' => 'Match Company',
                'location' => 'Test City',
            ]
        );

        $internship = Internship::create(array_merge([
            'company_id' => $company->id,
            'title' => 'Match Internship',
            'description' => 'Test',
            'department' => 'Computer Science',
            'location' => 'Test City',
            'slots' => 1,
            'start_date' => now()->addMonth()->toDateString(),
            'deadline' => now()->addWeek()->toDateString(),
            'status' => 'open',
        ], $attributes));

        if ($skills) {
            $internship->skills()->attach($skills);
        }

        return $internship;
    }

    public function test_perfect_match_scores_100(): void
    {
        $skillA = Skill::create(['name' => 'PHP']);
        $skillB = Skill::create(['name' => 'Laravel']);

        $student = $this->makeStudent([], [$skillA->id, $skillB->id]);
        $internship = $this->makeInternship([], [$skillA->id, $skillB->id]);

        $this->assertEqualsWithDelta(100.0, $this->service->calculateScore($student, $internship), 0.01);
    }

    public function test_partial_match_uses_documented_weights(): void
    {
        $skillA = Skill::create(['name' => 'PHP']);
        $skillB = Skill::create(['name' => 'Laravel']);

        // Skill 1/2 (0.25), department 0.20, GPA 2.0/4.0 (0.075), location 0, availability 0.05 = 57.5.
        $student = $this->makeStudent([
            'gpa' => 2.0,
            'preferred_location' => 'Elsewhere',
        ], [$skillA->id]);

        $internship = $this->makeInternship([], [$skillA->id, $skillB->id]);

        $this->assertEqualsWithDelta(57.5, $this->service->calculateScore($student, $internship), 0.01);
    }

    public function test_internship_without_required_skills_scores_full_skill_component(): void
    {
        $student = $this->makeStudent();
        $internship = $this->makeInternship();

        // Skill 1.0 (0.50), department 0.20, GPA 0.15, location 0.10, availability 0.05.
        $this->assertEqualsWithDelta(100.0, $this->service->calculateScore($student, $internship), 0.01);
    }

    public function test_department_and_location_comparison_is_case_insensitive(): void
    {
        $student = $this->makeStudent([
            'department' => 'computer science',
            'preferred_location' => 'test city',
        ]);
        $internship = $this->makeInternship([
            'department' => 'Computer Science',
            'location' => 'Test City',
        ]);

        // Skill 0.50, dept 0.20, GPA 0.15, location 0.10, availability 0.05.
        $this->assertEqualsWithDelta(100.0, $this->service->calculateScore($student, $internship), 0.01);
    }

    public function test_missing_gpa_scores_zero_for_gpa_component(): void
    {
        $student = $this->makeStudent(['gpa' => null]);
        $internship = $this->makeInternship();

        // Skill 0.50, dept 0.20, GPA 0, location 0.10, availability 0.05 = 85.
        $this->assertEqualsWithDelta(85.0, $this->service->calculateScore($student, $internship), 0.01);
    }

    public function test_student_unavailable_before_internship_start_loses_availability_points(): void
    {
        $student = $this->makeStudent([
            'available_from' => now()->addMonths(2)->toDateString(),
        ]);
        $internship = $this->makeInternship([
            'start_date' => now()->addMonth()->toDateString(),
        ]);

        // Skill 0.50, dept 0.20, GPA 0.15, location 0.10, availability 0 = 95.
        $this->assertEqualsWithDelta(95.0, $this->service->calculateScore($student, $internship), 0.01);
    }

    public function test_recommendations_are_sorted_by_score_descending(): void
    {
        $skill = Skill::create(['name' => 'PHP']);

        $student = $this->makeStudent([], [$skill->id]);

        $weak = $this->makeInternship([
            'title' => 'Weak Match',
            'department' => 'Business',
            'location' => 'Elsewhere',
            'start_date' => now()->addMonths(3)->toDateString(),
        ]);

        $strong = $this->makeInternship([
            'title' => 'Strong Match',
            'department' => 'Computer Science',
            'location' => 'Test City',
        ], [$skill->id]);

        $recommended = $this->service->getRecommendedInternships($student, 5);

        $this->assertSame($strong->id, $recommended->first()->id);
        $this->assertGreaterThanOrEqual($recommended->last()->match_score, $recommended->first()->match_score);
    }
}
