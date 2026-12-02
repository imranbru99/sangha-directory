<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SanghaRow::query()->updateOrCreate(
            ['center_name' => 'Center 1'],
            [
                'center_name' => 'Center 1',
                'tradition' => 'theravada',
                'teacher_name' => 'Teacher 1',
                'phone_no' => 'Phone 1',
                'city_name' => 'City 1',
                'active' => true,
                'updated_on' => '2026-12-02',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SanghaRow::query()->updateOrCreate(
            ['center_name' => 'Center 2'],
            [
                'center_name' => 'Center 2',
                'tradition' => 'zen',
                'teacher_name' => 'Teacher 2',
                'phone_no' => 'Phone 2',
                'city_name' => 'City 2',
                'active' => false,
                'updated_on' => '2026-12-03',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SanghaRow::query()->updateOrCreate(
            ['center_name' => 'Center 3'],
            [
                'center_name' => 'Center 3',
                'tradition' => 'tibetan',
                'teacher_name' => 'Teacher 3',
                'phone_no' => 'Phone 3',
                'city_name' => 'City 3',
                'active' => true,
                'updated_on' => '2026-12-04',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Sangharoll Center',
                'reach' => 'desk1@sangha-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Sangharoll Center',
                'reach' => 'desk2@sangha-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Sangharoll Center',
                'reach' => 'desk3@sangha-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
