<?php

namespace DirectoryTree\ImapEngine\Laravel;

use DirectoryTree\ImapEngine\Laravel\Support\Loop;
use DirectoryTree\ImapEngine\Laravel\Support\LoopInterface;
use Illuminate\Support\ServiceProvider;
use Laravel\Octane\Events\RequestReceived;
use Laravel\Octane\Events\TaskReceived;
use Laravel\Octane\Events\TickReceived;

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

        $this->app->bind(LoopInterface::class, Loop::class);
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        $this->registerOctaneListeners();

        if ($this->app->runningInConsole()) {
            $this->commands([
                Commands\WatchMailbox::class,
            ]);
        }

        $this->publishes([
            __DIR__.'/../config/imap.php' => config_path('imap.php'),
        ]);
    }

    /**
     * Give each Octane operation its own copy of the manager resolved during boot.
     */
    protected function registerOctaneListeners(): void
    {
        $this->app['events']->listen(
            [RequestReceived::class, TaskReceived::class, TickReceived::class],
            static function (RequestReceived|TaskReceived|TickReceived $event): void {
                if ($event->app->resolved(ImapManager::class)) {
                    $event->sandbox->instance(ImapManager::class, clone $event->app->make(ImapManager::class));
                }
            }
        );
    }
}
