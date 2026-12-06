<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReminderSetting;

class ReminderSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'name' => '3 Days Before Due Date',
                'days_offset' => 3,
                'timing' => 'before',
                'is_enabled' => true,
            ],
            [
                'name' => 'On Due Date',
                'days_offset' => 0,
                'timing' => 'on',
                'is_enabled' => true,
            ],
            [
                'name' => '3 Days After Due Date',
                'days_offset' => 3,
                'timing' => 'after',
                'is_enabled' => true,
            ],
            [
                'name' => '7 Days After Due Date',
                'days_offset' => 7,
                'timing' => 'after',
                'is_enabled' => true,
            ],
        ];

        foreach ($settings as $setting) {
            ReminderSetting::updateOrCreate(
                [
                    'name' => $setting['name'],
                ],
                $setting
            );
        }
    }
}
