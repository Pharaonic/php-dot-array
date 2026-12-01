<?php

declare(strict_types=1);

use Pharaonic\DotArray\DotArray;

it('reads a literal dot with an escaped dot', function () {
    $dot = new DotArray([
        'config' => [
            'app.name' => 'Pharaonic',
            'app' => ['name' => 'Nested'],
        ],
    ]);

    expect($dot->get('config.app\.name'))->toBe('Pharaonic')
        ->and($dot->get('config.app.name'))->toBe('Nested')
        ->and($dot->has('config.app\.name'))->toBeTrue();
});

it('writes and deletes a literal key with an escaped dot', function () {
    $dot = new DotArray();
    $dot->set('hosts.example\.com.port', 443);

    expect($dot->all())->toBe(['hosts' => ['example.com' => ['port' => 443]]])
        ->and($dot->delete('hosts.example\.com'))->toBeTrue()
        ->and($dot->all())->toBe(['hosts' => []]);
});

it('keeps an escaped trailing dot', function () {
    $dot = new DotArray(['a.' => 1, 'a' => 2]);

    expect($dot->get('a\.'))->toBe(1)
        ->and($dot->get('a.'))->toBe(2);
});

it('reads a literal star key with an escaped star', function () {
    $dot = new DotArray([
        'items' => [
            '*' => ['name' => 'Literal Star'],
            'other' => ['name' => 'Other'],
        ],
    ]);

    expect($dot->get('items.\*.name'))->toBe('Literal Star')
        ->and($dot->get('items.*.name'))->toBe(['Literal Star', 'Other']);
});

it('writes and deletes a literal star key with an escaped star', function () {
    $dot = new DotArray(['items' => ['a' => ['v' => 1]]]);
    $dot->set('items.\*.v', 2);

    expect($dot->all())->toBe(['items' => ['a' => ['v' => 1], '*' => ['v' => 2]]])
        ->and($dot->delete('items.\*'))->toBeTrue()
        ->and($dot->all())->toBe(['items' => ['a' => ['v' => 1]]]);
});

it('reads a literal backslash with an escaped backslash', function () {
    $dot = new DotArray(['a\\' => ['b' => 1], 'c\\.d' => 2]);

    // `\\` is one literal backslash, so the dot after it still separates keys.
    expect($dot->get('a\\\\.b'))->toBe(1)
        ->and($dot->get('c\\\\\\.d'))->toBe(2);
});

it('keeps other backslashes literal', function () {
    $dot = new DotArray(['App\\Models\\User' => ['table' => 'users'], 'end\\' => 1]);

    expect($dot->get('App\\Models\\User.table'))->toBe('users')
        ->and($dot->get('end\\'))->toBe(1);
});

it('escapes inside wildcard paths', function () {
    $dot = new DotArray([
        'sites' => [
            ['meta' => ['og.title' => 'One']],
            ['meta' => ['og.title' => 'Two']],
        ],
    ]);

    expect($dot->get('sites.*.meta.og\.title'))->toBe(['One', 'Two']);

    $dot->set('sites.*.meta.og\.title', 'Same');
    expect($dot->get('sites.*.meta.og\.title'))->toBe(['Same', 'Same']);
});

// Malformed paths

it('ignores leading and trailing dots and spaces', function () {
    $dot = new DotArray(['user' => ['name' => 'Raggi']]);

    expect($dot->get('.user.name'))->toBe('Raggi')
        ->and($dot->get('user.name.'))->toBe('Raggi')
        ->and($dot->get(' user.name '))->toBe('Raggi')
        ->and($dot->get('user.'))->toBe(['name' => 'Raggi']);
});

it('reads consecutive dots as an empty key', function () {
    $dot = new DotArray(['user' => ['' => ['name' => 'Empty key']]]);

    expect($dot->get('user..name'))->toBe('Empty key')
        ->and((new DotArray(['user' => ['name' => 1]]))->has('user..name'))->toBeFalse();
});
