<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Tests\TestCase;

class AppServiceProviderTest extends TestCase
{
    public function test_console_boot_does_not_abort_when_database_is_not_initialized(): void
    {
        $this->app['env'] = 'production';
        $this->app->detectEnvironment(fn () => 'production');
        $this->app['config']->set('database.default', 'sqlite');
        $this->app['config']->set('database.connections.sqlite.database', ':memory:');

        $provider = new AppServiceProvider($this->app);

        $provider->boot();

        $this->assertTrue(true);
    }
}
