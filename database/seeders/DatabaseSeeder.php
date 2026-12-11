<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Intentionally idempotent so it can be re-run on every container start
     * without creating duplicate records.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@skilleduni.test'],
            [
                'name' => 'School Admin',
                'password' => 'password',
                'role' => 'admin',
            ],
        );

        // Only insert the demo events on the very first run.
        if (Event::query()->exists()) {
            return;
        }

        $events = [
            ['title' => 'Annual Sports Day', 'type' => 'event', 'start' => 10, 'end' => 10],
            ['title' => 'Mid-Term Examinations', 'type' => 'exam', 'start' => 20, 'end' => 25],
            ['title' => 'Diwali Holiday', 'type' => 'holiday', 'start' => 30, 'end' => 31],
            ['title' => 'Parent-Teacher Meeting', 'type' => 'meeting', 'start' => 5, 'end' => 5],
        ];

        foreach ($events as $data) {
            Event::factory()->create([
                'title' => $data['title'],
                'type' => $data['type'],
                'start_date' => now()->addDays($data['start'])->toDateString(),
                'end_date' => now()->addDays($data['end'])->toDateString(),
                'created_by' => $admin->id,
            ]);
        }
    }
}
