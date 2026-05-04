<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

class StaffFactory extends Factory
{
    protected $model = Staff::class;

    public function definition(): array
    {
        $firstName = $this->faker->firstName;
        $lastName = $this->faker->lastName;
        $randomNumber = $this->faker->numberBetween(1000, 9999);

        // Clean strings to remove spaces or apostrophes that break email formats
        $f = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $firstName));
        $l = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $lastName));

        return [
            'property_id' => Property::factory(),
            'first_name' => $firstName,
            'last_name' => $lastName,
            // Format: first_last1234@gmail.com
            'email' => "{$f}_{$l}{$randomNumber}@gmail.com",
            'phone' => $this->faker->phoneNumber,
            'role' => $this->faker->randomElement(['housekeeping', 'front_desk', 'manager', 'admin']),
            'status' => 'active',
            'hire_date' => $this->faker->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
        ];
    }
}
