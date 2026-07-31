<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OnboardingInterceptor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('testing') || (! app()->runningInConsole() && app()->isProduction())) {
            try {
                $setting = \App\Models\SystemSetting::first();

                if (! $setting || ! $setting->license_token) {
                    return redirect()->route('filament.admin.pages.settings');
                }
            } catch (\Throwable) {
                return redirect()->route('filament.admin.pages.settings');
            }
        }

        return $next($request);
    }
}