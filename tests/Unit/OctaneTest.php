<?php

use Opcodes\LogViewer\Facades\LogViewer;

test('configuration set once still applies on the next request of an Octane worker', function () {
    LogViewer::resolveHostsUsing(fn () => [
        'remote' => ['name' => 'Remote', 'host' => 'https://example.com/log-viewer'],
    ]);
    LogViewer::setMaxLogSize(1024);
    LogViewer::setViewLayout('custom::layout');

    endOctaneRequest();

    expect(LogViewer::getHosts()->pluck('identifier')->all())->toBe(['remote'])
        ->and(LogViewer::maxLogSize())->toBe(1024)
        ->and(LogViewer::getViewLayout())->toBe('custom::layout');
});

test('the files found are not kept for the next request of an Octane worker', function () {
    generateLogFile('first.log', randomContent: true);
    expect(LogViewer::getFiles())->toHaveCount(1);

    generateLogFile('second.log', randomContent: true);
    endOctaneRequest();

    expect(LogViewer::getFiles())->toHaveCount(2);
});
