<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\Internship;
use App\Models\Placement;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlacementTest extends TestCase
{
    use RefreshDatabase;

    private int $studentCounter = 0;

    private function makeCompanyUser(string $email = 'company@example.com'): array
    {
        $user = User::create([
            'name' => 'Company HR',
            'email' => $email,
            'password' => 'password',
            'role' => 'company',
            'status' => 'active',
        ]);

        $company = Company::create([
            'user_id' => $user->id,
            'company_name' => 'Test Company',
            'location' => 'Test City',
        ]);

        return [$user, $company];
    }

    private function makeStudent(): Student
    {
        $this->studentCounter++;

        $user = User::create([
            'name' => 'Student ' . $this->studentCounter,
            'email' => 'student' . $this->studentCounter . '@example.com',
            'password' => 'password',
            'role' => 'student',
            'status' => 'active',
        ]);

        return Student::create([
            'user_id' => $user->id,
            'student_no' => 'STU' . str_pad((string) $this->studentCounter, 4, '0', STR_PAD_LEFT),
            'department' => 'Computer Science',
            'gpa' => 3.5,
            'preferred_location' => 'Test City',
            'available_from' => now()->subDay()->toDateString(),
        ]);
    }

    private function makeInternship(Company $company, int $slots = 1): Internship
    {
        return Internship::create([
            'company_id' => $company->id,
            'title' => 'Developer Intern',
            'description' => 'Test internship',
            'department' => 'Computer Science',
            'location' => 'Test City',
            'slots' => $slots,
            'start_date' => now()->addMonth()->toDateString(),
            'deadline' => now()->addWeek()->toDateString(),
            'status' => 'open',
        ]);
    }

    private function makeApplication(Student $student, Internship $internship, string $status = 'pending'): Application
    {
        return Application::create([
            'student_id' => $student->id,
            'internship_id' => $internship->id,
            'match_score' => 75,
            'status' => $status,
        ]);
    }

    public function test_company_can_accept_an_applicant_and_a_placement_is_created(): void
    {
        [$companyUser, $company] = $this->makeCompanyUser();
        $internship = $this->makeInternship($company);
        $student = $this->makeStudent();
        $application = $this->makeApplication($student, $internship);

        $this->actingAs($companyUser)
            ->post(route('company.applications.status', $application), ['status' => 'accepted'])
            ->assertRedirect();

        $this->assertSame('accepted', $application->fresh()->status);
        $this->assertDatabaseHas('placements', [
            'student_id' => $student->id,
            'internship_id' => $internship->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('notifications', ['user_id' => $student->user_id]);
    }

    public function test_company_can_shortlist_and_reject_applicants(): void
    {
        [$companyUser, $company] = $this->makeCompanyUser();
        $internship = $this->makeInternship($company, 2);
        $shortlisted = $this->makeApplication($this->makeStudent(), $internship);
        $rejected = $this->makeApplication($this->makeStudent(), $internship);

        $this->actingAs($companyUser)
            ->post(route('company.applications.status', $shortlisted), ['status' => 'shortlisted']);
        $this->actingAs($companyUser)
            ->post(route('company.applications.status', $rejected), ['status' => 'rejected']);

        $this->assertSame('shortlisted', $shortlisted->fresh()->status);
        $this->assertSame('rejected', $rejected->fresh()->status);
    }

    public function test_company_cannot_accept_more_students_than_available_slots(): void
    {
        [$companyUser, $company] = $this->makeCompanyUser();
        $internship = $this->makeInternship($company, 1);

        $first = $this->makeApplication($this->makeStudent(), $internship);
        $second = $this->makeApplication($this->makeStudent(), $internship);

        $this->actingAs($companyUser)
            ->post(route('company.applications.status', $first), ['status' => 'accepted']);

        $this->actingAs($companyUser)
            ->post(route('company.applications.status', $second), ['status' => 'accepted'])
            ->assertSessionHas('error');

        $this->assertSame('pending', $second->fresh()->status);
        $this->assertSame(1, Placement::where('internship_id', $internship->id)->count());
    }

    public function test_company_cannot_accept_a_student_who_already_has_an_active_placement(): void
    {
        [$companyUser, $company] = $this->makeCompanyUser();
        $firstInternship = $this->makeInternship($company);
        $secondInternship = $this->makeInternship($company);

        $student = $this->makeStudent();

        Placement::create([
            'student_id' => $student->id,
            'internship_id' => $firstInternship->id,
            'start_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        $application = $this->makeApplication($student, $secondInternship);

        $this->actingAs($companyUser)
            ->post(route('company.applications.status', $application), ['status' => 'accepted'])
            ->assertSessionHas('error');

        $this->assertSame('pending', $application->fresh()->status);
    }

    public function test_company_cannot_manage_another_companys_application(): void
    {
        [, $company] = $this->makeCompanyUser('owner@example.com');
        [$intruder] = $this->makeCompanyUser('intruder@example.com');

        $internship = $this->makeInternship($company);
        $application = $this->makeApplication($this->makeStudent(), $internship);

        $this->actingAs($intruder)
            ->post(route('company.applications.status', $application), ['status' => 'accepted'])
            ->assertForbidden();
    }

    public function test_admin_cannot_create_a_second_active_placement_for_a_student(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
            'status' => 'active',
        ]);

        [, $company] = $this->makeCompanyUser();
        $firstInternship = $this->makeInternship($company);
        $secondInternship = $this->makeInternship($company);
        $student = $this->makeStudent();

        Placement::create([
            'student_id' => $student->id,
            'internship_id' => $firstInternship->id,
            'start_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.placements.store'), [
                'student_id' => $student->id,
                'internship_id' => $secondInternship->id,
                'start_date' => now()->toDateString(),
            ])
            ->assertSessionHas('error');

        $this->assertSame(1, Placement::where('student_id', $student->id)->count());
    }

    public function test_only_admin_can_create_placements(): void
    {
        [$companyUser, $company] = $this->makeCompanyUser();
        $internship = $this->makeInternship($company);
        $student = $this->makeStudent();

        $this->actingAs($companyUser)
            ->post(route('admin.placements.store'), [
                'student_id' => $student->id,
                'internship_id' => $internship->id,
                'start_date' => now()->toDateString(),
            ])
            ->assertForbidden();
    }
}
