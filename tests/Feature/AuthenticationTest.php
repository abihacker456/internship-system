<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => 'password',
            'role' => 'student',
            'status' => 'active',
        ], $attributes));
    }

    public function test_login_page_loads(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_active_student_can_login_and_is_redirected_to_dashboard(): void
    {
        $user = $this->makeUser();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_each_role_is_redirected_to_its_own_dashboard(): void
    {
        $roles = [
            'admin' => 'admin.dashboard',
            'company' => 'company.dashboard',
            'supervisor' => 'supervisor.dashboard',
            'student' => 'student.dashboard',
        ];

        foreach ($roles as $role => $route) {
            $user = $this->makeUser([
                'email' => "$role@example.com",
                'role' => $role,
            ]);

            if ($role === 'company') {
                Company::create([
                    'user_id' => $user->id,
                    'company_name' => 'Test Company',
                    'location' => 'Test City',
                ]);
            }

            $this->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ])->assertRedirect(route($route));

            $this->post('/logout');
        }
    }

    public function test_suspended_user_cannot_login(): void
    {
        $user = $this->makeUser(['status' => 'suspended']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_pending_company_cannot_login(): void
    {
        $user = $this->makeUser(['role' => 'company', 'status' => 'pending']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_student_cannot_access_admin_dashboard(): void
    {
        $student = $this->makeUser();

        $this->actingAs($student)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = $this->makeUser(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_logout_ends_session_and_protected_pages_redirect_to_login(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('student.dashboard'))->assertRedirect(route('login'));
    }

    public function test_company_registration_creates_company_profile_and_requires_approval(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Company',
            'email' => 'newcompany@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'company',
        ]);

        $response->assertRedirect(route('login'));

        $user = User::where('email', 'newcompany@example.com')->firstOrFail();

        $this->assertSame('company', $user->role);
        $this->assertSame('pending', $user->status);
        $this->assertDatabaseHas('companies', ['user_id' => $user->id]);
        $this->assertGuest();
    }
}
