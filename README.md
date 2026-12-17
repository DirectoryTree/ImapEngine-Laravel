<p align="center">
    <img src="https://github.com/DirectoryTree/ImapEngine/blob/master/art/logo.svg" width="300" alt="ImapEngine for Laravel">
</p>

<p align="center">Integrate ImapEngine mailbox connections into your Laravel application.</p>

<p align="center">
    <a href="https://github.com/DirectoryTree/ImapEngine-Laravel/actions/workflows/run-tests.yml"><img src="https://img.shields.io/github/actions/workflow/status/DirectoryTree/ImapEngine-Laravel/run-tests.yml?branch=master&amp;style=flat-square" alt="Tests"></a>
    <a href="https://packagist.org/packages/directorytree/imapengine-laravel"><img src="https://img.shields.io/packagist/dt/directorytree/imapengine-laravel.svg?style=flat-square" alt="Total Downloads"></a>
    <a href="https://packagist.org/packages/directorytree/imapengine-laravel"><img src="https://img.shields.io/packagist/v/directorytree/imapengine-laravel.svg?style=flat-square" alt="Latest Version"></a>
    <a href="https://github.com/DirectoryTree/ImapEngine-Laravel/blob/master/LICENSE.md"><img src="https://img.shields.io/github/license/DirectoryTree/ImapEngine-Laravel?style=flat-square" alt="License"></a>
</p>

<p align="center">
    <a href="#installation">Installation</a>
    <span> · </span>
    <a href="https://imapengine.com/docs/laravel/introduction">Documentation</a>
    <span> · </span>
    <a href="https://github.com/DirectoryTree/ImapEngine">ImapEngine</a>
</p>

---

## Requirements

- Laravel 12 with PHP 8.2 or later
- Laravel 13 with PHP 8.3 or later

## Installation

Install the package with Composer:

```bash
composer require directorytree/imapengine-laravel
```

## Registering Mailboxes

Mailboxes defined in `config/imap.php` are available in every request and queued job. A mailbox you register with `Imap::register()` is only available for the current request or job.

If you need to register a mailbox programmatically for every request or job, add a `resolving()` callback in `AppServiceProvider::register()`. This example reads the support account's credentials from `config/services.php`.

```php
use DirectoryTree\ImapEngine\Laravel\ImapManager;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->resolving(ImapManager::class, function (ImapManager $manager) {
            $manager->register('support', [
                'host' => 'imap.example.com',
                'username' => config('services.support.username'),
                'password' => config('services.support.password'),
            ]);
        });
    }
}
```

Laravel runs the callback each time it creates an `ImapManager`. If you currently call `Imap::register()` in `boot()`, move that registration into the callback so `Imap::mailbox('support')` remains available across requests and jobs.

## Documentation

See the [installation guide](https://imapengine.com/docs/laravel/installation) to configure your mailboxes, then follow the [Laravel documentation](https://imapengine.com/docs/laravel/introduction) to use them in your application.

For the underlying IMAP API, see [ImapEngine](https://github.com/DirectoryTree/ImapEngine).
