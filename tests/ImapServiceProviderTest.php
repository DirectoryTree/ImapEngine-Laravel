<?php

use DirectoryTree\ImapEngine\Laravel\ImapManager;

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
