<?php

use Beebmx\Blade\Blade;
use Beebmx\Blade\Container;

test('terminating returns the container instance', function () {
    $container = new Container;

    expect($container->terminating(fn () => null))
        ->toBe($container);
});

test('terminate runs callbacks in registration order', function () {
    $container = new Container;
    $calls = [];

    $container->terminating(function () use (&$calls) {
        $calls[] = 'first';
    });

    $container->terminating(function () use (&$calls) {
        $calls[] = 'second';
    });

    $container->terminate();

    expect($calls)->toBe(['first', 'second']);
});

test('terminate without callbacks does nothing', function () {
    $container = new Container;

    $container->terminate();
})->throwsNoExceptions();

test('blade keeps rendering after the container terminates', function () {
    $container = new Container;
    $blade = new Blade('tests/fixtures/views', 'tests/fixtures/cache', $container);

    expect(trim($blade->render('basic')))->toEqual('hello world');

    $container->terminate();

    expect(trim($blade->render('variables', ['name' => 'John Doe'])))
        ->toEqual('hello John Doe');
});
