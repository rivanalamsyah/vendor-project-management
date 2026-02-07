<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Infrastructure\Persistence\Eloquent\Models\Contract;
use App\Infrastructure\Persistence\Eloquent\Models\Project;
use App\Infrastructure\Persistence\Eloquent\Models\Vendor;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Infrastructure\Persistence\Eloquent\Models\Contract>
 */
class ContractFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-1 month', '+1 month');
        $endDate = fake()->dateTimeBetween($startDate, '+12 months');

        return [
            'project_id' => Project::factory(),
            'vendor_id' => Vendor::factory(),
            'contract_number' => 'CON-' . fake()->unique()->numerify('########'),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'value' => fake()->randomFloat(2, 10000, 500000),
            'status' => fake()->randomElement(['draft', 'pending', 'active', 'completed', 'terminated']),
            'terms' => fake()->paragraphs(3, true),
            'conditions' => fake()->paragraphs(3, true),
            'payment_terms' => fake()->paragraph(),
            'delivery_terms' => fake()->paragraph(),
            'scope_of_work' => [
                'Objective' => fake()->sentence(),
                'Tasks' => fake()->sentences(3),
                'Deliverables' => fake()->sentences(2),
            ],
            'milestones' => [
                ['name' => 'Project Kickoff', 'target_date' => $startDate->format('Y-m-d'), 'status' => 'completed'],
                ['name' => 'Phase 1 Completion', 'target_date' => fake()->dateTimeBetween($startDate, $endDate)->format('Y-m-d'), 'status' => 'pending'],
            ],
            'documents' => [
                ['name' => 'Contract Agreement', 'type' => 'pdf', 'size' => 2048000, 'url' => '/documents/contract.pdf'],
            ],
            'notes' => fake()->optional()->paragraph(),
        ];
    }
}
