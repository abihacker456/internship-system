<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Evaluation;
use App\Models\Internship;
use App\Models\Placement;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluationTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role, string $email): User
    {
        return User::create([
            'name' => ucfirst($role) . ' User',
            'email' => $email,
            'password' => 'password',
            'role' => $role,
            'status' => 'active',
        ]);
    }

    private function makePlacement(?User $supervisor = null, ?User $companyUser = null): Placement
    {
        $studentUser = $this->makeUser('student', 'eval-student@example.com');

        $student = Student::create([
            'user_id' => $studentUser->id,
            'student_no' => 'STU9000',
            'department' => 'Computer Science',
            'gpa' => 3.5,
        ]);

        $companyUser ??= $this->makeUser('company', 'eval-company@example.com');

        $company = Company::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Eval Company',
            'location' => 'Test City',
        ]);

        $internship = Internship::create([
            'company_id' => $company->id,
            'title' => 'Developer Intern',
            'description' => 'Test',
            'department' => 'Computer Science',
            'location' => 'Test City',
            'slots' => 1,
            'start_date' => now()->addMonth()->toDateString(),
            'deadline' => now()->addWeek()->toDateString(),
            'status' => 'open',
        ]);

        return Placement::create([
            'student_id' => $student->id,
            'internship_id' => $internship->id,
            'supervisor_id' => $supervisor?->id,
            'start_date' => now()->toDateString(),
            'status' => 'active',
        ]);
    }

    public function test_supervisor_can_submit_an_evaluation_for_their_placement(): void
    {
        $supervisor = $this->makeUser('supervisor', 'supervisor-eval@example.com');
        $placement = $this->makePlacement($supervisor);

        $this->actingAs($supervisor)
            ->post(route('supervisor.placements.evaluate.store', $placement), [
                'score' => 88,
                'comments' => 'Strong performance.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('evaluations', [
            'placement_id' => $placement->id,
            'evaluator_id' => $supervisor->id,
            'evaluator_role' => 'supervisor',
            'score' => 88,
        ]);
    }

    public function test_supervisor_cannot_evaluate_another_supervisors_placement(): void
    {
        $owner = $this->makeUser('supervisor', 'owner@example.com');
        $intruder = $this->makeUser('supervisor', 'intruder@example.com');
        $placement = $this->makePlacement($owner);

        $this->actingAs($intruder)
            ->post(route('supervisor.placements.evaluate.store', $placement), ['score' => 70])
            ->assertForbidden();
    }

    public function test_company_can_submit_an_evaluation_for_its_placement(): void
    {
        $companyUser = $this->makeUser('company', 'company-eval@example.com');
        $placement = $this->makePlacement(null, $companyUser);

        $this->actingAs($companyUser)
            ->post(route('company.placements.evaluate.store', $placement), [
                'score' => 92,
                'comments' => 'Excellent work.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('evaluations', [
            'placement_id' => $placement->id,
            'evaluator_id' => $companyUser->id,
            'evaluator_role' => 'company',
            'score' => 92,
        ]);
    }

    public function test_company_cannot_evaluate_another_companys_placement(): void
    {
        $placement = $this->makePlacement();
        $intruder = $this->makeUser('company', 'intruder-company@example.com');
        Company::create([
            'user_id' => $intruder->id,
            'company_name' => 'Intruder Company',
            'location' => 'Elsewhere',
        ]);

        $this->actingAs($intruder)
            ->post(route('company.placements.evaluate.store', $placement), ['score' => 70])
            ->assertForbidden();
    }

    public function test_evaluation_score_must_be_between_0_and_100(): void
    {
        $supervisor = $this->makeUser('supervisor', 'score-check@example.com');
        $placement = $this->makePlacement($supervisor);

        $this->actingAs($supervisor)
            ->post(route('supervisor.placements.evaluate.store', $placement), ['score' => 101])
            ->assertSessionHasErrors('score');

        $this->assertDatabaseCount('evaluations', 0);
    }

    public function test_submitting_an_evaluation_again_updates_the_existing_score(): void
    {
        $supervisor = $this->makeUser('supervisor', 'update-eval@example.com');
        $placement = $this->makePlacement($supervisor);

        $this->actingAs($supervisor)
            ->post(route('supervisor.placements.evaluate.store', $placement), ['score' => 60]);

        $this->actingAs($supervisor)
            ->post(route('supervisor.placements.evaluate.store', $placement), ['score' => 85]);

        $this->assertSame(1, Evaluation::where('placement_id', $placement->id)->count());
        $this->assertSame(85, Evaluation::where('placement_id', $placement->id)->first()->score);
    }

    public function test_evaluation_notifies_the_student(): void
    {
        $supervisor = $this->makeUser('supervisor', 'notify-supervisor@example.com');
        $placement = $this->makePlacement($supervisor);

        $this->actingAs($supervisor)
            ->post(route('supervisor.placements.evaluate.store', $placement), ['score' => 77]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $placement->student->user_id,
        ]);
    }
}
