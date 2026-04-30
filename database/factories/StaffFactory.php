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
    // Generate names first so we can reuse them for the email
    $firstName = $this->faker->firstName;
    $lastName = $this->faker->lastName;

    // Clean names to ensure valid email characters and add random digits
    $cleanFirst = strtolower(preg_replace('/[^a-z0-9]/i', '', $firstName));
    $cleanLast = strtolower(preg_replace('/[^a-z0-9]/i', '', $lastName));
    $randomDigits = $this->faker->numberBetween(10, 999);

    return [
        'property_id' => Property::factory(),
        'first_name' => $firstName,
        'last_name' => $lastName,
        // Now the email matches the name + random numbers
        'email' => "{$cleanFirst}.{$cleanLast}{$randomDigits}@example.com",
        'phone' => $this->faker->phoneNumber,
        'role' => $this->faker->randomElement(['housekeeping', 'front_desk', 'manager', 'admin']),
        'status' => 'active',
        'hire_date' => $this->faker->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
    ];
}

}
