<?php

namespace Tests\Feature\Auth;

use App\Models\ActivityLog;
use App\Models\School;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * There is no self-service reset: only an administrator can set a new password
 * for a school or teacher who has forgotten theirs.
 */
class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private const NEW_PASSWORD = [
        'password' => 'brand-new-password',
        'password_confirmation' => 'brand-new-password',
    ];

    public function test_there_is_no_public_reset(): void
    {
        $user = User::factory()->create();

        $this->get('/forgot-password')->assertNotFound();
        $this->post('/forgot-password', ['email' => $user->email] + self::NEW_PASSWORD)->assertNotFound();
        $this->get('/reset-password/token')->assertNotFound();
        $this->post('/reset-password', ['email' => $user->email, 'token' => 'token'] + self::NEW_PASSWORD)->assertNotFound();

        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }

    public function test_login_page_says_who_to_contact(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Forgot your password? Please contact the administrator to set a new one.');
    }

    public function test_admin_can_set_a_school_password(): void
    {
        $school = $this->school();

        $this->actingAs($this->admin())
            ->put(route('admin.schools.update-password', $school), self::NEW_PASSWORD)
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('brand-new-password', $school->user->refresh()->password));
    }

    public function test_admin_can_set_a_teacher_password(): void
    {
        $teacher = $this->teacher();

        $this->actingAs($this->admin())
            ->put(route('admin.teachers.update-password', $teacher), self::NEW_PASSWORD)
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('brand-new-password', $teacher->user->refresh()->password));
    }

    public function test_nobody_else_can_set_passwords(): void
    {
        $school = $this->school();
        $teacher = $this->teacher();

        foreach ([$school->user, $teacher->user] as $user) {
            $this->actingAs($user)
                ->put(route('admin.schools.update-password', $school), self::NEW_PASSWORD)
                ->assertForbidden();
            $this->actingAs($user)
                ->put(route('admin.teachers.update-password', $teacher), self::NEW_PASSWORD)
                ->assertForbidden();
        }

        $this->assertTrue(Hash::check('password', $school->user->refresh()->password));
        $this->assertTrue(Hash::check('password', $teacher->user->refresh()->password));
    }

    public function test_old_reset_requests_still_show_in_the_activity_log(): void
    {
        ActivityLog::create([
            'action' => 'school.password_reset_requested',
            'description' => 'Old School requested a password reset',
            'metadata' => ['password_reset_request_id' => 1],
        ]);

        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.activity.index'))->assertOk()->assertSee('Old School requested');
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Old School requested');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function school(): School
    {
        return School::create([
            'user_id' => User::factory()->create(['role' => 'school'])->id,
            'name' => 'Test School',
            'school_type' => 'national',
            'slug' => 'test-school',
            'contact_person' => 'Head',
            'contact_email' => 'head@example.com',
        ]);
    }

    private function teacher(): Teacher
    {
        return Teacher::create([
            'user_id' => User::factory()->create(['role' => 'teacher'])->id,
            'phone' => '0123456789',
        ]);
    }
}
