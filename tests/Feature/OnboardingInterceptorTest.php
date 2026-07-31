<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Middleware\OnboardingInterceptor;
use App\Models\SystemSetting;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingInterceptorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_request_redirected_to_settings_when_license_token_missing(): void
    {
        SystemSetting::create([
            'id' => (string) \Str::uuid(),
            'tooth_display_system' => 'fdi',
        ]);

        $middleware = new OnboardingInterceptor();
        $request = request();

        $response = $middleware->handle($request, function () {
            return response('OK');
        });

        $this->assertTrue($response->isRedirect());
        $this->assertStringContainsString('/admin/settings', $response->headers->get('Location'));
    }

    public function test_request_passes_when_license_token_present(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('super_admin');

        SystemSetting::create([
            'id' => (string) \Str::uuid(),
            'tooth_display_system' => 'fdi',
            'license_token' => 'valid-license-token-123',
        ]);

        $response = $this->actingAs($user)->get('/admin/patients');

        $response->assertStatus(200);
    }
}