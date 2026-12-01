<?php

declare(strict_types=1);

use Pharaonic\DotArray\DotArray;

it('binds a reference fluently', function () {
    $array = [];
    $dot = new DotArray();

    expect($dot->setReference($array))->toBe($dot);
});

it('writes to the referenced array', function () {
    $array = ['user' => ['name' => 'Old']];
    (new DotArray())->setReference($array)->set('user.name', 'New')->set('user.role', 'admin');

    expect($array)->toBe(['user' => ['name' => 'New', 'role' => 'admin']]);
});

it('sees external changes', function () {
    $array = ['a' => 1];
    $dot = (new DotArray())->setReference($array);
    $array['b'] = 2;

    expect($dot->get('b'))->toBe(2);
});

it('deletes from the referenced array', function () {
    $array = ['user' => ['name' => 'Raggi', 'password' => 'secret']];
    (new DotArray())->setReference($array)->delete('user.password');

    expect($array)->toBe(['user' => ['name' => 'Raggi']]);
});

it('pulls from the referenced array', function () {
    $array = ['token' => 'abc', 'keep' => 1];
    $dot = (new DotArray())->setReference($array);

    expect($dot->pull('token'))->toBe('abc')
        ->and($array)->toBe(['keep' => 1]);
});

it('clears the referenced array', function () {
    $array = ['a' => 1];
    (new DotArray())->setReference($array)->clear();

    expect($array)->toBe([]);
});

it('replaces the referenced array with setArray()', function () {
    $array = ['a' => 1];
    (new DotArray())->setReference($array)->setArray(['b' => 2]);

    expect($array)->toBe(['b' => 2]);
});

it('writes wildcard set() and delete() to the referenced array', function () {
    $array = ['users' => [['name' => 'A', 'password' => 'x'], ['name' => 'B', 'password' => 'y']]];

    (new DotArray())->setReference($array)
        ->set('users.*.active', true)
        ->delete('users.*.password');

    expect($array)->toBe([
        'users' => [['name' => 'A', 'active' => true], ['name' => 'B', 'active' => true]],
    ]);
});

it('writes ArrayAccess changes to the referenced array', function () {
    $array = ['a' => ['b' => 1]];
    $dot = (new DotArray())->setReference($array);

    $dot['a.c'] = 2;
    $dot[] = 'appended';
    unset($dot['a.b']);

    expect($array)->toBe(['a' => ['c' => 2], 0 => 'appended']);
});

it('never modifies the referenced array on reads', function () {
    $array = ['users' => [['name' => 'A']]];
    $dot = (new DotArray())->setReference($array);

    $dot->get('users.*.missing.deep');
    $dot->has('users.*.missing');
    $dot->get('missing.path');

    expect($array)->toBe(['users' => [['name' => 'A']]]);
});

it('copies the array on construction', function () {
    $array = ['a' => 1];
    $dot = new DotArray($array);
    $dot->set('a', 2);

    expect($array)->toBe(['a' => 1]);
});
