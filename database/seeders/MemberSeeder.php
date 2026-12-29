<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['Juan Dela Cruz', 4, 'President', 'Active'],
            ['Maria Santos', 3, 'Vice President', 'Active'],
            ['Jose Reyes', 3, 'Secretary', 'Active'],
            ['Ana Garcia', 2, 'Treasurer', 'Active'],
            ['Mark Bautista', 2, 'Officer', 'Active'],
            ['Angel Ramos', 1, 'Officer', 'Active'],
            ['Carlo Mendoza', 1, 'Member', 'Active'],
            ['Jasmine Flores', 2, 'Member', 'Inactive'],
            ['Paolo Aquino', 4, 'Member', 'Active'],
            ['Kristine Navarro', 3, 'Member', 'Inactive'],
            ['Ryan Villanueva', 1, 'Member', 'Active'],
            ['Bea Castillo', 4, 'Member', 'Inactive'],
        ];

        foreach ($members as $i => [$name, $year, $position, $status]) {
            $number = str_pad($i + 1, 4, '0', STR_PAD_LEFT);

            Member::create([
                'student_id' => "2024-{$number}",
                'full_name' => $name,
                'email' => "member{$number}@example.com",
                'course' => 'BSIT',
                'year_level' => $year,
                'position' => $position,
                'status' => $status,
            ]);
        }
    }
}