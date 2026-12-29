<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Member;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        if (! Member::exists()) {
            return;
        }

        $events = [
            ['General Assembly', '2026-09-05'],
            ['Orientation Day', '2026-09-12'],
            ['Leadership Seminar', '2026-09-26'],
            ['Foundation Week Opening', '2026-10-10'],
            ['Community Outreach', '2026-10-24'],
            ['Year-End Party', '2026-12-12'],
        ];
        $statuses = ['Present', 'Present', 'Present', 'Late', 'Absent', 'Excused'];

        foreach ($events as [$eventName, $eventDate]) {
            $members = Member::query()->inRandomOrder()->limit(4)->get();

            foreach ($members as $member) {
                Attendance::create([
                    'member_id' => $member->id,
                    'event_name' => $eventName,
                    'event_date' => $eventDate,
                    'status' => $statuses[array_rand($statuses)],
                    'remarks' => null,
                ]);
            }
        }
    }
}
