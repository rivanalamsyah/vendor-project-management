<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Infrastructure\Persistence\Eloquent\Models\Invoice;
use App\Infrastructure\Persistence\Eloquent\Models\Contract;
use App\Infrastructure\Persistence\Eloquent\Models\Vendor;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Infrastructure\Persistence\Eloquent\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $dueDate = fake()->dateTimeBetween('-1 month', '+3 months');

        return [
            'project_id' => Contract::factory()->create()->project_id,
            'contract_id' => Contract::factory(),
            'vendor_id' => Vendor::factory(),
            'invoice_number' => 'INV-' . fake()->unique()->numerify('########'),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'amount' => fake()->randomFloat(2, 1000, 100000),
            'currency' => fake()->randomElement(['USD', 'EUR', 'GBP', 'CAD']),
            'due_date' => $dueDate,
            'status' => fake()->randomElement(['pending', 'approved', 'paid', 'overdue']),
            'payment_terms' => fake()->paragraph(),
            'notes' => fake()->optional()->paragraph(),
        ];
    }
}
