<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\NativeAppServiceProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    NativeAppServiceProvider::class,
];
