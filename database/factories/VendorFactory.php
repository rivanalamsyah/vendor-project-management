<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Infrastructure\Persistence\Eloquent\Models\Vendor;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Infrastructure\Persistence\Eloquent\Models\Vendor>
 */
class VendorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'company_name' => fake()->company(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'website' => fake()->url(),
            'tax_id' => fake()->numerify('##-#######'),
            'business_license' => fake()->numerify('BL-########'),
            'category' => fake()->randomElement(['IT Services', 'Construction', 'Consulting', 'Manufacturing', 'Professional Services']),
            'specialization' => fake()->jobTitle(),
            'rating' => fake()->randomFloat(1, 1, 5),
            'status' => 'active',
            'notes' => fake()->optional()->paragraph(),
            'contact_person' => fake()->name(),
            'contact_position' => fake()->jobTitle(),
            'contact_email' => fake()->safeEmail(),
            'contact_phone' => fake()->phoneNumber(),
        ];
    }
}
