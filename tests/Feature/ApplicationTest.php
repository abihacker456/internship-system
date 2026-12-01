<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\Internship;
use App\Models\Placement;
use App\Models\Skill;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(array $profile = []): Student
    {
        $user = User::create([
            'name' => 'Student One',
            'email' => 'student@example.com',
            'password' => 'password',
            'role' => 'student',
            'status' => 'active',
        ]);

        return Student::create(array_merge([
            'user_id' => $user->id,
            'student_no' => 'STU0001',
            'department' => 'Computer Science',
            'gpa' => 3.5,
            'preferred_location' => 'Test City',
            'available_from' => now()->subDay()->toDateString(),
            'cv_path' => 'cvs/test.pdf',
        ], $profile));
    }

    private function makeInternship(array $attributes = []): Internship
    {
        $companyUser = User::firstOrCreate(
            ['email' => 'company@example.com'],
            [
                'name' => 'Company HR',
                'password' => 'password',
                'role' => 'company',
                'status' => 'active',
            ]
        );

        $company = Company::firstOrCreate(
            ['user_id' => $companyUser->id],
            [
                'company_name' => 'Test Company',
                'location' => 'Test City',
            ]
        );

        return Internship::create(array_merge([
            'company_id' => $company->id,
            'title' => 'Developer Intern',
            'description' => 'Test internship',
            'department' => 'Computer Science',
            'location' => 'Test City',
            'slots' => 2,
            'start_date' => now()->addMonth()->toDateString(),
            'deadline' => now()->addWeek()->toDateString(),
            'status' => 'open',
        ], $attributes));
    }

    public function test_student_can_apply_to_an_open_internship(): void
    {
        $student = $this->makeStudent();
        $internship = $this->makeInternship();

        $this->actingAs($student->user)
            ->post(route('student.internship.apply', $internship))
            ->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'student_id' => $student->id,
            'internship_id' => $internship->id,
            'status' => 'pending',
        ]);
    }

    public function test_student_cannot_apply_twice_to_the_same_internship(): void
    {
        $student = $this->makeStudent();
        $internship = $this->makeInternship();

        $this->actingAs($student->user)
            ->post(route('student.internship.apply', $internship));

        $this->actingAs($student->user)
            ->post(route('student.internship.apply', $internship))
            ->assertSessionHas('error');

        $this->assertSame(1, Application::where('student_id', $student->id)->count());
    }

    public function test_student_cannot_apply_after_the_deadline(): void
    {
        $student = $this->makeStudent();
        $internship = $this->makeInternship([
            'deadline' => now()->subDay()->toDateString(),
        ]);

        $this->actingAs($student->user)
            ->post(route('student.internship.apply', $internship))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_student_cannot_apply_to_a_closed_internship(): void
    {
        $student = $this->makeStudent();
        $internship = $this->makeInternship(['status' => 'closed']);

        $this->actingAs($student->user)
            ->post(route('student.internship.apply', $internship))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_student_with_an_active_placement_cannot_apply_again(): void
    {
        $student = $this->makeStudent();
        $internship = $this->makeInternship();

        Placement::create([
            'student_id' => $student->id,
            'internship_id' => $internship->id,
            'start_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        $other = $this->makeInternship([
            'title' => 'Second Internship',
            'company_id' => $internship->company_id,
        ]);

        $this->actingAs($student->user)
            ->post(route('student.internship.apply', $other))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_student_can_withdraw_a_pending_application(): void
    {
        $student = $this->makeStudent();
        $internship = $this->makeInternship();

        $application = Application::create([
            'student_id' => $student->id,
            'internship_id' => $internship->id,
            'match_score' => 50,
            'status' => 'pending',
        ]);

        $this->actingAs($student->user)
            ->delete(route('student.application.withdraw', $application))
            ->assertRedirect();

        $this->assertSame('withdrawn', $application->fresh()->status);
    }

    public function test_student_cannot_withdraw_an_accepted_application(): void
    {
        $student = $this->makeStudent();
        $internship = $this->makeInternship();

        $application = Application::create([
            'student_id' => $student->id,
            'internship_id' => $internship->id,
            'match_score' => 90,
            'status' => 'accepted',
        ]);

        $this->actingAs($student->user)
            ->delete(route('student.application.withdraw', $application))
            ->assertSessionHas('error');

        $this->assertSame('accepted', $application->fresh()->status);
    }

    public function test_student_cannot_withdraw_another_students_application(): void
    {
        $student = $this->makeStudent();
        $internship = $this->makeInternship();

        $otherUser = User::create([
            'name' => 'Other Student',
            'email' => 'other@example.com',
            'password' => 'password',
            'role' => 'student',
            'status' => 'active',
        ]);

        $otherStudent = Student::create([
            'user_id' => $otherUser->id,
            'student_no' => 'STU0002',
            'department' => 'Computer Science',
        ]);

        $application = Application::create([
            'student_id' => $otherStudent->id,
            'internship_id' => $internship->id,
            'match_score' => 40,
            'status' => 'pending',
        ]);

        $this->actingAs($student->user)
            ->delete(route('student.application.withdraw', $application))
            ->assertForbidden();
    }

    public function test_student_without_a_profile_is_redirected_to_profile(): void
    {
        $user = User::create([
            'name' => 'No Profile',
            'email' => 'noprofile@example.com',
            'password' => 'password',
            'role' => 'student',
            'status' => 'active',
        ]);

        $internship = $this->makeInternship();

        $this->actingAs($user)
            ->get(route('student.internships'))
            ->assertRedirect(route('student.profile'));

        $this->actingAs($user)
            ->post(route('student.internship.apply', $internship))
            ->assertRedirect(route('student.profile'));
    }

    public function test_student_can_update_skills_through_profile_form(): void
    {
        $student = $this->makeStudent();
        $skillA = Skill::create(['name' => 'Laravel']);
        $skillB = Skill::create(['name' => 'Vue']);

        $this->actingAs($student->user)
            ->put(route('student.profile.update'), [
                'student_no' => $student->student_no,
                'department' => $student->department,
                'gpa' => $student->gpa,
                'preferred_location' => $student->preferred_location,
                'available_from' => $student->available_from->toDateString(),
                'skills' => [$skillA->id, $skillB->id],
            ])
            ->assertRedirect(route('student.profile'));

        $this->assertCount(2, $student->fresh()->skills);
    }

    public function test_student_without_a_profile_can_create_one(): void
    {
        $user = User::create([
            'name' => 'Fresh Student',
            'email' => 'fresh@example.com',
            'password' => 'password',
            'role' => 'student',
            'status' => 'active',
        ]);

        $skill = Skill::create(['name' => 'PHP']);

        $this->actingAs($user)
            ->put(route('student.profile.update'), [
                'student_no' => 'STU7777',
                'department' => 'Information Systems',
                'gpa' => 3.2,
                'preferred_location' => 'Test City',
                'available_from' => now()->toDateString(),
                'skills' => [$skill->id],
            ])
            ->assertRedirect(route('student.profile'));

        $this->assertDatabaseHas('students', [
            'user_id' => $user->id,
            'student_no' => 'STU7777',
            'department' => 'Information Systems',
        ]);
        $this->assertNotNull($user->fresh()->student);
    }
}
