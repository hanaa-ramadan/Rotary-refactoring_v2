<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ToothDisplaySystem;
use App\Filament\Pages\ToothDisplayPreference;
use App\Filament\Resources\SystemSettings\SystemSettingResource;
use App\Models\SystemSetting;
use App\Models\Tooth;
use App\Models\User;
use App\Services\ToothNamingService;
use Database\Seeders\RoleSeeder;
use Database\Seeders\SystemSettingSeeder;
use Database\Seeders\TeethSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ToothNamingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_tooth_naming_service_maps_permanent_and_primary_teeth_for_both_systems(): void
    {
        $this->seed([
            SystemSettingSeeder::class,
            TeethSeeder::class,
        ]);

        $service = app(ToothNamingService::class);

        $this->assertCount(52, Tooth::all());
        $this->assertSame('11', $service->label(1));
        $this->assertSame('1', $service->secondaryLabel(1));
        $this->assertSame('21', $service->label(9));
        $this->assertSame('16', $service->secondaryLabel(16));
        $this->assertSame('32', $service->secondaryLabel(17));
        $this->assertSame('51', $service->label(33));
        $this->assertSame('A', $service->secondaryLabel(33));

        SystemSetting::current()->update([
            'tooth_display_system' => ToothDisplaySystem::Universal,
        ]);
        $this->app->forgetInstance(ToothNamingService::class);
        $service = app(ToothNamingService::class);

        $this->assertSame('1', $service->label(1));
        $this->assertSame('11', $service->secondaryLabel(1));
        $this->assertSame('16', $service->label(16));
        $this->assertSame('32', $service->label(17));
        $this->assertSame('A', $service->label(33));
        $this->assertSame('T', $service->label(43));
    }

    public function test_admin_override_precedence_and_navigation_visibility_are_enforced(): void
    {
        $this->seed([
            RoleSeeder::class,
            SystemSettingSeeder::class,
            TeethSeeder::class,
        ]);

        SystemSetting::current()->update([
            'tooth_display_system' => ToothDisplaySystem::Fdi,
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'tooth_display_system' => ToothDisplaySystem::Universal,
        ]);
        $admin->assignRole('super_admin');

        $receptionist = User::create([
            'name' => 'Reception',
            'email' => 'reception@example.test',
            'password' => 'password',
        ]);
        $receptionist->assignRole('receptionist');

        $service = app(ToothNamingService::class);

        $this->assertSame(ToothDisplaySystem::Universal, $service->system($admin));
        $this->assertSame(ToothDisplaySystem::Fdi, $service->system($receptionist));

        $this->actingAs($admin);
        $this->assertTrue(SystemSettingResource::canViewAny());
        $this->assertTrue(ToothDisplayPreference::shouldRegisterNavigation());

        $this->actingAs($receptionist);
        $this->assertFalse(SystemSettingResource::canViewAny());
        $this->assertFalse(ToothDisplayPreference::shouldRegisterNavigation());
    }
}
