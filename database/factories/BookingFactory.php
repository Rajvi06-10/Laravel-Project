<?php

namespace Database\Factories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $labs = Booking::labNames();
        $statuses = array_keys(Booking::statusOptions());

        return [
            'student_name' => fake()->name(),
            'student_id' => fake()->bothify('STU-####??'),
            'lab_name' => fake()->randomElement($labs),
            'computer_number' => 'PC-' . fake()->numberBetween(1, 30),
            'booking_date' => fake()->dateTimeBetween('-5 days', '+10 days')->format('Y-m-d'),
            'start_time' => fake()->time('H:i:s'),
            'end_time' => fake()->time('H:i:s'),
            'purpose' => fake()->randomElement([
                'Programming assignment practice',
                'Online research for final year project',
                'Database lab exercises',
                'Web development project work',
                'Networking practical session',
                'Graphic design coursework',
                'Data structure implementation practice',
                'Software testing and debugging',
            ]),
            'status' => fake()->randomElement($statuses),
            'notes' => fake()->optional(0.4)->sentence(),
        ];
    }
}
