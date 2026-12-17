<?php

namespace DirectoryTree\ImapEngine\Laravel;

use DirectoryTree\ImapEngine\Laravel\Support\Loop;
use DirectoryTree\ImapEngine\Laravel\Support\LoopInterface;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class ImapServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        $this->app->singleton(ImapManager::class, function () {
            return new ImapManager(config('imap', []));
        });

        $this->app->rebinding('app', function (Application $app) {
            if ($app !== $this->app && $app->resolved(ImapManager::class)) {
                $app->instance(ImapManager::class, clone $app->make(ImapManager::class));
            }
        });

        $this->app->bind(LoopInterface::class, Loop::class);
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                Commands\WatchMailbox::class,
            ]);
        }

        $this->publishes([
            __DIR__.'/../config/imap.php' => config_path('imap.php'),
        ]);
    }
}
