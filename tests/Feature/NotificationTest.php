<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $email): User
    {
        return User::create([
            'name' => 'Notification User',
            'email' => $email,
            'password' => 'password',
            'role' => 'student',
            'status' => 'active',
        ]);
    }

    public function test_user_only_sees_their_own_notifications(): void
    {
        $user = $this->makeUser('one@example.com');
        $other = $this->makeUser('two@example.com');

        Notification::create(['user_id' => $user->id, 'message' => 'My private notification']);
        Notification::create(['user_id' => $other->id, 'message' => 'Another user notification']);

        $this->actingAs($user)
            ->get(route('notifications'))
            ->assertOk()
            ->assertSee('My private notification')
            ->assertDontSee('Another user notification');
    }

    public function test_user_can_mark_their_notification_as_read(): void
    {
        $user = $this->makeUser('mark@example.com');
        $notification = Notification::create([
            'user_id' => $user->id,
            'message' => 'Read me',
            'is_read' => false,
        ]);

        $this->actingAs($user)
            ->post(route('notifications.read', $notification))
            ->assertRedirect();

        $this->assertTrue($notification->fresh()->is_read);
    }

    public function test_user_cannot_mark_another_users_notification_as_read(): void
    {
        $user = $this->makeUser('secure@example.com');
        $other = $this->makeUser('other-secure@example.com');

        $notification = Notification::create([
            'user_id' => $other->id,
            'message' => 'Not yours',
            'is_read' => false,
        ]);

        $this->actingAs($user)
            ->post(route('notifications.read', $notification))
            ->assertForbidden();

        $this->assertFalse($notification->fresh()->is_read);
    }

    public function test_user_can_mark_all_notifications_as_read(): void
    {
        $user = $this->makeUser('all@example.com');

        Notification::create(['user_id' => $user->id, 'message' => 'One', 'is_read' => false]);
        Notification::create(['user_id' => $user->id, 'message' => 'Two', 'is_read' => false]);

        $this->actingAs($user)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, Notification::where('user_id', $user->id)->where('is_read', false)->count());
    }
}
