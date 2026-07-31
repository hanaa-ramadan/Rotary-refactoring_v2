<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ToothDisplaySystem;
use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $setting = SystemSetting::query()->first();
        if (! $setting) {
            $setting = new SystemSetting;
            $setting->id = (string) \Str::uuid();
            $setting->tooth_display_system = ToothDisplaySystem::Fdi;
            $setting->save();
        }
    }
}
