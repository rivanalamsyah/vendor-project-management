<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Infrastructure\Persistence\Eloquent\Models\Project;
use App\Infrastructure\Persistence\Eloquent\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Infrastructure\Persistence\Eloquent\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-1 month', '+1 month');
        $endDate = fake()->dateTimeBetween($startDate, '+6 months');

        return [
            'name' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'project_manager_id' => function () {
                $u = User::factory()->create();
                // Ensure role exists (use firstOrCreate so tests don't depend on external seeders)
                \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'project_manager']);
                $u->assignRole('project_manager');
                return $u->id;
            },

            'budget' => fake()->randomFloat(2, 10000, 1000000),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => fake()->randomElement(['planning', 'active', 'completed', 'on_hold']),
            'priority' => fake()->randomElement(['low', 'medium', 'high', 'critical']),
            'category' => fake()->randomElement(['IT Development', 'Construction', 'Consulting', 'Marketing', 'Research']),
            'progress' => fake()->numberBetween(0, 100),
            'notes' => fake()->optional()->paragraph(),
        ];
    }
}
