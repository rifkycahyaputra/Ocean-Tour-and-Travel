<?php

namespace Database\Factories;

use App\Models\ITAccountAuditLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ITAccountAuditLog>
 */
class ITAccountAuditLogFactory extends Factory
{
    protected $model = ITAccountAuditLog::class;

    public function definition(): array
    {
        return [
            'actor_user_id' => fake()->randomNumber(5),
            'actor_name' => fake()->name(),
            'actor_email' => fake()->safeEmail(),
            'target_user_id' => fake()->randomNumber(5),
            'target_name' => fake()->name(),
            'target_email' => fake()->safeEmail(),
            'action' => fake()->randomElement(['account.created', 'account.updated', 'role.changed', 'account.deleted']),
            'old_values' => ['name' => fake()->name()],
            'new_values' => ['name' => fake()->name()],
        ];
    }
}
