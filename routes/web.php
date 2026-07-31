<?php

declare(strict_types=1);

use App\Http\Controllers\PatientExportController;
use App\Http\Controllers\PrescriptionPrintController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

Route::middleware('auth')
    ->get('/patients/{patient}/export', PatientExportController::class)
    ->name('patients.export');

Route::middleware('auth')
    ->get('/prescriptions/{prescription}/print', PrescriptionPrintController::class)
    ->name('prescriptions.print');

Route::get('/language/{locale}', function (string $locale) {
    if (! in_array($locale, ['en', 'ar'])) {
        abort(404);
    }
    session(['locale' => $locale]);
    app()->setLocale($locale);

    return redirect()->back();
})->name('language.switch');

// Temporary developer helper: auto-login admin user when running locally.
if (app()->environment('local')) {
    Route::get('/_dev/login-admin', function () {
        $user = \App\Models\User::where('email', env('ADMIN_EMAIL', 'admin@rotary.test'))->first();
        if ($user) {
            auth()->login($user);
        }

        return redirect('/admin');
    });
}
