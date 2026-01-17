<?php

namespace Database\Factories;

use App\Models\EmailLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EmailLog>
 */
class EmailLogFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = EmailLog::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'recipient_email' => $this->faker->email(),
            'subject' => 'Welcome to ' . config('app.name') . '!',
            'body' => '<h1>Welcome!</h1><p>Thank you for joining us.</p>',
            'status' => 'sent',
            'error_message' => null,
            'queue_job_id' => null,
            'retry_count' => 0,
            'sent_at' => now(),
        ];
    }

    /**
     * State: Email log is pending (not yet sent)
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'sent_at' => null,
            'retry_count' => 0,
        ]);
    }

    /**
     * State: Email log is failed
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'failed',
            'error_message' => 'SMTP connection timeout',
            'retry_count' => 3,
        ]);
    }

    /**
     * State: Email log is sent
     */
    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'sent',
            'sent_at' => now(),
            'error_message' => null,
        ]);
    }
}
