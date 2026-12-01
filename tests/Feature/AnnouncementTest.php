<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role, string $email, string $status = 'active'): User
    {
        return User::create([
            'name' => ucfirst($role) . ' User',
            'email' => $email,
            'password' => 'password',
            'role' => $role,
            'status' => $status,
        ]);
    }

    public function test_guests_cannot_view_announcements(): void
    {
        $this->get(route('announcements'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_read_announcements(): void
    {
        $admin = $this->makeUser('admin', 'announce-admin@example.com');
        $student = $this->makeUser('student', 'announce-student@example.com');

        Announcement::create([
            'admin_id' => $admin->id,
            'title' => 'Placement Deadline',
            'body' => 'Submit your logbook by Friday.',
        ]);

        $this->actingAs($student)
            ->get(route('announcements'))
            ->assertOk()
            ->assertSee('Placement Deadline')
            ->assertSee('Submit your logbook by Friday.');
    }

    public function test_admin_can_post_an_announcement_and_all_active_users_are_notified(): void
    {
        $admin = $this->makeUser('admin', 'posting-admin@example.com');
        $student = $this->makeUser('student', 'notified-student@example.com');
        $suspended = $this->makeUser('student', 'suspended-student@example.com', 'suspended');

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), [
                'title' => 'New Internship Drive',
                'body' => 'Applications open next week.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('announcements', ['title' => 'New Internship Drive']);
        $this->assertDatabaseHas('notifications', ['user_id' => $student->id]);
        $this->assertDatabaseMissing('notifications', ['user_id' => $suspended->id]);
    }

    public function test_only_admin_can_post_announcements(): void
    {
        $student = $this->makeUser('student', 'no-post-student@example.com');

        $this->actingAs($student)
            ->post(route('admin.announcements.store'), [
                'title' => 'Unauthorised',
                'body' => 'Should not work',
            ])
            ->assertForbidden();
    }
}
