<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'System Admin',
            'email' => 'admin@example.com',
            'employee_id' => 'EMP-0001',
        ]);

        User::factory()->hr()->create([
            'name' => 'HR Officer',
            'email' => 'hr@example.com',
            'employee_id' => 'EMP-0002',
        ]);

        $staff = User::factory()->staff()->create([
            'name' => 'Staff Member',
            'email' => 'staff@example.com',
            'employee_id' => 'EMP-0003',
        ]);

        $allStaff = User::factory()->staff()->count(4)->create()->push($staff);

        foreach ($allStaff as $user) {
            foreach (range(1, 10) as $daysAgo) {
                $day = today()->subDays($daysAgo);

                if ($day->isWeekend()) {
                    continue;
                }

                $factory = Attendance::factory()->for($user)->onDate($day);

                (fake()->boolean(20) ? $factory->late() : $factory)->create();
            }
        }
    }
}
