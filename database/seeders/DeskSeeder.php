<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\MasjidRow::query()->updateOrCreate(
            ['masjid_name' => 'Masjid 1'],
            [
                'masjid_name' => 'Masjid 1',
                'imam_name' => 'Imam 1',
                'jumuah_time' => 'Jumuah 1',
                'phone_no' => 'Phone 1',
                'city_name' => 'City 1',
                'active' => true,
                'updated_on' => '2026-12-02',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\MasjidRow::query()->updateOrCreate(
            ['masjid_name' => 'Masjid 2'],
            [
                'masjid_name' => 'Masjid 2',
                'imam_name' => 'Imam 2',
                'jumuah_time' => 'Jumuah 2',
                'phone_no' => 'Phone 2',
                'city_name' => 'City 2',
                'active' => false,
                'updated_on' => '2026-12-03',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\MasjidRow::query()->updateOrCreate(
            ['masjid_name' => 'Masjid 3'],
            [
                'masjid_name' => 'Masjid 3',
                'imam_name' => 'Imam 3',
                'jumuah_time' => 'Jumuah 3',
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
                'role' => 'household',
                'place_name' => 'Masjidroll Masjid',
                'reach' => 'desk1@mosque-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Masjidroll Masjid',
                'reach' => 'desk2@mosque-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Masjidroll Masjid',
                'reach' => 'desk3@mosque-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
