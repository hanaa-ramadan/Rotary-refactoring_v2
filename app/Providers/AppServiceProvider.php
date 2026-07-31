<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\User;
use App\Services\AppointmentBookingService;
use App\Services\CompleteSessionService;
use App\Services\ConsumeInventoryService;
use App\Services\ExportPatientRecordService;
use App\Services\PostLedgerEntriesService;
use App\Services\ToothNamingService;
use App\Support\FeatureFlags;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(FeatureFlags::class, fn (): FeatureFlags => new FeatureFlags(
            inventoryEnabled: (bool) config('app.features.inventory', false),
        ));

        $this->app->singleton(AppointmentBookingService::class);
        $this->app->singleton(PostLedgerEntriesService::class);
        $this->app->singleton(ConsumeInventoryService::class);
        $this->app->singleton(CompleteSessionService::class);
        $this->app->singleton(ExportPatientRecordService::class);
        $this->app->singleton(ToothNamingService::class);
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        if ($this->app->isProduction() && config('database.default') === 'sqlite' && ! $this->app->runningInConsole()) {
            try {
                $setting = \App\Models\SystemSetting::first();
                abort_unless($setting && $setting->license_token, 403, 'License token not configured.');
            } catch (\Throwable $e) {
                abort(403, 'Database not initialized. Run migrations first.');
            }
        }

        Gate::before(static function (User $user, string $ability): ?bool {
            return $user->hasRole('super_admin') ? true : null;
        });
    }
}
