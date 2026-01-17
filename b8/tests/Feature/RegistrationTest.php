<?php

namespace Tests\Feature;

use App\Jobs\SendWelcomeEmailJob;
use App\Models\EmailLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: User registration dispatches welcome email job
     */
    public function test_user_registration_dispatches_welcome_email_job(): void
    {
        // Setup: Fake the queue
        Queue::fake();

        // Act: Register a new user
        $response = $this->post('/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        // Assert: User created
        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'name' => 'John Doe',
        ]);

        // Assert: Job dispatched
        Queue::assertPushed(SendWelcomeEmailJob::class);

        // Assert: Redirected to home
        $response->assertRedirect('/home');
    }

    /**
     * Test: SendWelcomeEmailJob creates email log
     */
    public function test_send_welcome_email_job_creates_email_log(): void
    {
        // Setup: Fake mail
        Mail::fake();

        // Create user
        $user = User::factory()->create([
            'email' => 'test@example.com',
        ]);

        // Act: Dispatch job
        SendWelcomeEmailJob::dispatch($user);

        // Assert: Email log created
        $this->assertDatabaseHas('email_logs', [
            'user_id' => $user->id,
            'recipient_email' => 'test@example.com',
            'status' => 'sent',
        ]);
    }

    /**
     * Test: Email log scopes work correctly
     */
    public function test_email_log_scopes(): void
    {
        // Create test logs
        EmailLog::factory()->create(['status' => 'sent']);
        EmailLog::factory()->create(['status' => 'sent']);
        EmailLog::factory()->create(['status' => 'failed']);
        EmailLog::factory()->create(['status' => 'pending']);

        // Test scopes
        $this->assertEquals(2, EmailLog::sent()->count());
        $this->assertEquals(1, EmailLog::failed()->count());
        $this->assertEquals(1, EmailLog::pending()->count());
    }

    /**
     * Test: User has email logs relationship
     */
    public function test_user_has_email_logs_relationship(): void
    {
        $user = User::factory()->create();
        EmailLog::factory(3)->create(['user_id' => $user->id]);

        $this->assertEquals(3, $user->emailLogs()->count());
        $this->assertCount(3, $user->emailLogs);
    }

    /**
     * Test: Registration form validation
     */
    public function test_registration_validation(): void
    {
        // Test: Missing fields
        $response = $this->post('/register', []);
        $response->assertSessionHasErrors(['name', 'email', 'password']);

        // Test: Invalid email
        $response = $this->post('/register', [
            'name' => 'John',
            'email' => 'not-an-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $response->assertSessionHasErrors('email');

        // Test: Password mismatch
        $response = $this->post('/register', [
            'name' => 'John',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different',
        ]);
        $response->assertSessionHasErrors('password');

        // Test: Duplicate email
        User::factory()->create(['email' => 'john@example.com']);
        $response = $this->post('/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $response->assertSessionHasErrors('email');
    }

    /**
     * Test: Registration redirects to home after success
     */
    public function test_successful_registration_redirects_to_home(): void
    {
        Queue::fake();

        $response = $this->post('/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/home');
        $this->assertAuthenticatedAs(User::where('email', 'john@example.com')->first());
    }
}
