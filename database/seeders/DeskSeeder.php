<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\FaithClass::query()->updateOrCreate(
            ['class_name' => 'Class 1'],
            [
                'class_name' => 'Class 1',
                'tradition' => 'Tradition 1',
                'teacher_name' => 'Teacher 1',
                'taught_on' => '2026-12-02',
                'text_name' => 'Text 1',
                'guest_ok' => true,
                'plan' => 'Notes for plan on record 1.'
            ]
        );
        \App\Models\FaithClass::query()->updateOrCreate(
            ['class_name' => 'Class 2'],
            [
                'class_name' => 'Class 2',
                'tradition' => 'Tradition 2',
                'teacher_name' => 'Teacher 2',
                'taught_on' => '2026-12-03',
                'text_name' => 'Text 2',
                'guest_ok' => false,
                'plan' => 'Notes for plan on record 2.'
            ]
        );
        \App\Models\FaithClass::query()->updateOrCreate(
            ['class_name' => 'Class 3'],
            [
                'class_name' => 'Class 3',
                'tradition' => 'Tradition 3',
                'teacher_name' => 'Teacher 3',
                'taught_on' => '2026-12-04',
                'text_name' => 'Text 3',
                'guest_ok' => true,
                'plan' => 'Notes for plan on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Faithlesson Community',
                'reach' => 'desk1@faith-education-lessons.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'guide',
                'place_name' => 'Faithlesson Community',
                'reach' => 'desk2@faith-education-lessons.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'host',
                'place_name' => 'Faithlesson Community',
                'reach' => 'desk3@faith-education-lessons.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
    }
}
