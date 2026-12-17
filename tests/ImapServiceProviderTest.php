<?php

use DirectoryTree\ImapEngine\Laravel\ImapManager;
use DirectoryTree\ImapEngine\Laravel\ImapServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;

it('loads the package configuration without publishing it', function () {
    $defaults = require __DIR__.'/../config/imap.php';

    expect(Config::get('imap'))->toBe($defaults);

    $manager = App::make(ImapManager::class);

    expect($manager->mailbox('default')->config('authentication'))
        ->toBe($defaults['mailboxes']['default']['authentication']);
});

it('preserves the application mailbox configuration', function () {
    $mailboxes = ['custom' => ['host' => 'imap.example.com']];

    Config::set('imap', ['mailboxes' => $mailboxes]);

    (new ImapServiceProvider(App::getFacadeRoot()))->register();

    expect(Config::get('imap.mailboxes'))->toBe($mailboxes);
    expect(App::make(ImapManager::class)->mailbox('custom')->config('host'))
        ->toBe('imap.example.com');
});

it('preserves an explicitly empty mailbox configuration', function () {
    Config::set('imap', ['mailboxes' => []]);

    (new ImapServiceProvider(App::getFacadeRoot()))->register();

    expect(Config::get('imap.mailboxes'))->toBe([]);
});

it('limits dynamic mailboxes to the current scope', function () {
    app(ImapManager::class)->register('temporary', ['host' => 'imap.example.com']);

    expect(app(ImapManager::class)->mailbox('temporary')->config('host'))->toBe('imap.example.com');

    app()->forgetScopedInstances();

    expect(fn () => app(ImapManager::class)->mailbox('temporary'))
        ->toThrow(InvalidArgumentException::class, 'Mailbox [temporary] is not defined.');
});

it('registers default mailboxes in each scope', function () {
    app()->resolving(ImapManager::class, function (ImapManager $manager) {
        $manager->register('support', ['host' => 'imap.example.com']);
    });

    $mailbox = app(ImapManager::class)->mailbox('support');

    app(ImapManager::class)->register('support', ['host' => 'temporary.example.com']);

    expect(app(ImapManager::class)->mailbox('support')->config('host'))->toBe('temporary.example.com');

    app()->forgetScopedInstances();

    expect(app(ImapManager::class)->mailbox('support'))->not->toBe($mailbox)
        ->config('host')->toBe('imap.example.com');
});
