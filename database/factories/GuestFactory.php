<?php

namespace Database\Factories;

use App\Models\Guest;
use Illuminate\Database\Eloquent\Factories\Factory;

class GuestFactory extends Factory
{
    protected $model = Guest::class;

    public function definition(): array
    {
        $firstName = $this->faker->firstName;
        $lastName = $this->faker->lastName;
        $randomNumber = $this->faker->numberBetween(1000, 9999);

        // Clean names to ensure no spaces or special characters break the email
        $f = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $firstName));
        $l = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $lastName));

        return [
            'first_name' => $firstName,
            'last_name' => $lastName,
            // Format: first_last1234@gmail.com
            'email' => "{$f}_{$l}{$randomNumber}@gmail.com",
            'phone' => $this->faker->phoneNumber,
            'date_of_birth' => $this->faker->date(),
            'id_number' => $this->faker->bothify('??######'),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
