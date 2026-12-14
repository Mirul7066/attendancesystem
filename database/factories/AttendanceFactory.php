<?php

namespace Database\Factories;

use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use App\Models\User;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = today();

        return [
            'user_id' => User::factory(),
            'date' => $date,
            'clock_in' => $date->copy()->setTime(8, fake()->numberBetween(0, 59)),
            'clock_out' => $date->copy()->setTime(17, fake()->numberBetween(0, 59)),
            'status' => AttendanceStatus::Present,
        ];
    }

    /**
     * Set the attendance to a specific date.
     */
    public function onDate(DateTimeInterface $date): static
    {
        $day = Carbon::instance($date)->startOfDay();

        return $this->state(fn (array $attributes) => [
            'date' => $day,
            'clock_in' => $day->copy()->setTime(8, fake()->numberBetween(0, 59)),
            'clock_out' => $day->copy()->setTime(17, fake()->numberBetween(0, 59)),
        ]);
    }

    /**
     * Indicate that the user clocked in late.
     */
    public function late(): static
    {
        return $this->state(fn (array $attributes) => [
            'clock_in' => Carbon::parse($attributes['date'])->setTime(9, fake()->numberBetween(15, 59)),
            'status' => AttendanceStatus::Late,
        ]);
    }

    /**
     * Indicate that the user has not clocked out yet.
     */
    public function notClockedOut(): static
    {
        return $this->state(fn (array $attributes) => ['clock_out' => null]);
    }
}
