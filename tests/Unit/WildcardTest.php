<?php

declare(strict_types=1);

use Pharaonic\DotArray\DotArray;

// get()

it('returns one entry per matched element', function () {
    $dot = new DotArray(wildcardUsers());

    expect($dot->get('users.*.name'))->toBe(['Ahmed', 'Sara'])
        ->and($dot->get('users.*.profile.age'))->toBe([30, 25])
        ->and($dot->get('users.*.profile'))->toBe([['age' => 30], ['age' => 25]]);
});

it('fills missing values with the default', function () {
    $dot = new DotArray(wildcardUsers());

    expect($dot->get('users.*.email'))->toBe(['ahmed@example.com', null])
        ->and($dot->get('users.*.email', 'x'))->toBe(['ahmed@example.com', 'x'])
        ->and($dot->get('users.*.phone'))->toBe([null, null]);
});

it('uses the default for null values', function () {
    $dot = new DotArray(['users' => [['email' => null], ['email' => 'b@example.com'], []]]);

    expect($dot->get('users.*.email', '-'))->toBe(['-', 'b@example.com', '-'])
        ->and($dot->get('users.*.email'))->toBe([null, 'b@example.com', null])
        ->and($dot->has('users.0.email'))->toBeTrue();
});

it('flattens nested wildcards into one list', function () {
    $dot = new DotArray(wildcardGroups());

    expect($dot->get('groups.*.users.*.name'))->toBe(['A', 'B', 'C'])
        ->and($dot->get('groups.*.users'))->toBe([[['name' => 'A'], ['name' => 'B']], [['name' => 'C']]]);
});

it('skips branches that do not reach the last wildcard', function () {
    $dot = new DotArray([
        'groups' => [
            ['users' => [['name' => 'A']]],
            ['title' => 'no users'],
            ['users' => 'not an array'],
            ['users' => []],
            ['users' => [['name' => 'B']]],
        ],
    ]);

    expect($dot->get('groups.*.users.*.name'))->toBe(['A', 'B']);
});

it('skips non-array elements when keys follow the wildcard', function () {
    $dot = new DotArray(['items' => [1, ['id' => 2], 'x', ['id' => 3]]]);

    expect($dot->get('items.*.id'))->toBe([2, 3])
        ->and($dot->get('items.*'))->toBe([1, ['id' => 2], 'x', ['id' => 3]]);
});

it('returns the default when nothing matches', function () {
    $dot = new DotArray(['empty' => [], 'scalar' => 'x', 'scalars' => [1, 2]]);

    expect($dot->get('empty.*.name'))->toBeNull()
        ->and($dot->get('empty.*.name', 'd'))->toBe('d')
        ->and($dot->get('scalar.*', 'd'))->toBe('d')
        ->and($dot->get('missing.*.name', 'd'))->toBe('d')
        ->and($dot->get('scalars.*.name', 'd'))->toBe('d');
});

it('returns a list for associative arrays', function () {
    $dot = new DotArray(['roles' => ['admin' => ['level' => 1], 'editor' => ['level' => 2]]]);

    expect($dot->get('roles.*.level'))->toBe([1, 2])
        ->and($dot->get('roles.*'))->toBe([['level' => 1], ['level' => 2]]);
});

it('supports a leading wildcard', function () {
    $dot = new DotArray([['id' => 1], ['id' => 2]]);

    expect($dot->get('*.id'))->toBe([1, 2])
        ->and($dot->get('*'))->toBe([['id' => 1], ['id' => 2]]);
});

it('keeps array values intact', function () {
    $dot = new DotArray(['a' => [['tags' => [1, 2]], ['tags' => [3]]]]);

    expect($dot->get('a.*.tags'))->toBe([[1, 2], [3]]);
});

it('mixes associative and indexed arrays', function () {
    $dot = new DotArray([
        'products' => [
            'p1' => ['variants' => [['price' => 10], ['price' => 12]]],
            'p2' => ['variants' => [['price' => 20]]],
        ],
    ]);

    expect($dot->get('products.*.variants.*.price'))->toBe([10, 12, 20]);
});

it('treats * as a wildcard only as a whole segment', function () {
    $dot = new DotArray(['a' => ['b*' => 1, 'b' => 2]]);

    expect($dot->get('a.b*'))->toBe(1);
});

// has()

it('requires every matched element to have the path', function () {
    $dot = new DotArray(wildcardUsers());

    expect($dot->has('users.*.name'))->toBeTrue()
        ->and($dot->has('users.*.profile.age'))->toBeTrue()
        ->and($dot->has('users.*.email'))->toBeFalse()
        ->and($dot->has('users.*.phone'))->toBeFalse();
});

it('counts null values as present', function () {
    $dot = new DotArray(['users' => [['email' => null], ['email' => 'x']]]);

    expect($dot->has('users.*.email'))->toBeTrue();
});

it('checks nested wildcards', function () {
    $dot = new DotArray(wildcardGroups());

    expect($dot->has('groups.*.users.*.name'))->toBeTrue()
        ->and($dot->has('groups.*.users.*.email'))->toBeFalse();
});

it('is false when nothing matches', function () {
    $dot = new DotArray(['empty' => [], 'scalar' => 'x']);

    expect($dot->has('empty.*.name'))->toBeFalse()
        ->and($dot->has('empty.*'))->toBeFalse()
        ->and($dot->has('scalar.*'))->toBeFalse()
        ->and($dot->has('missing.*'))->toBeFalse();
});

it('checks a trailing wildcard', function () {
    expect((new DotArray(['list' => [null, 0]]))->has('list.*'))->toBeTrue();
});

// set()

it('updates every element', function () {
    $dot = new DotArray(wildcardUsers());
    $dot->set('users.*.active', true);

    expect($dot->get('users.*.active'))->toBe([true, true])
        ->and($dot->get('users.0.name'))->toBe('Ahmed');
});

it('creates nested keys inside each element', function () {
    $dot = new DotArray(wildcardUsers());
    $dot->set('users.*.settings.theme', 'dark');

    expect($dot->get('users.*.settings.theme'))->toBe(['dark', 'dark']);
});

it('sets through nested wildcards', function () {
    $dot = new DotArray(wildcardGroups());
    $dot->set('groups.*.users.*.active', true);

    expect($dot->all())->toBe([
        'groups' => [
            ['users' => [['name' => 'A', 'active' => true], ['name' => 'B', 'active' => true]]],
            ['users' => [['name' => 'C', 'active' => true]]],
        ],
    ]);
});

it('never creates wildcard branches', function () {
    $dot = new DotArray(['empty' => [], 'groups' => [['title' => 'no users']]]);
    $dot->set('missing.*.active', true);
    $dot->set('empty.*.active', true);
    $dot->set('groups.*.users.*.active', true);

    expect($dot->all())->toBe(['empty' => [], 'groups' => [['title' => 'no users']]]);
});

it('leaves non-array elements alone when keys follow the wildcard', function () {
    $dot = new DotArray(['items' => [1, ['id' => 2]]]);
    $dot->set('items.*.id', 9);

    expect($dot->all())->toBe(['items' => [1, ['id' => 9]]]);
});

it('replaces every element with a trailing wildcard', function () {
    $dot = new DotArray(['flags' => ['a' => false, 'b' => true]]);
    $dot->set('flags.*', null);

    expect($dot->all())->toBe(['flags' => ['a' => null, 'b' => null]]);
});

// delete()

it('removes the key from every element', function () {
    $dot = new DotArray(wildcardUsers());

    expect($dot->delete('users.*.profile'))->toBeTrue()
        ->and($dot->all())->toBe([
            'users' => [
                ['name' => 'Ahmed', 'email' => 'ahmed@example.com'],
                ['name' => 'Sara'],
            ],
        ]);
});

it('returns true when any value was deleted', function () {
    $dot = new DotArray(wildcardUsers());

    expect($dot->delete('users.*.email'))->toBeTrue()
        ->and($dot->has('users.0.email'))->toBeFalse()
        ->and($dot->delete('users.*.email'))->toBeFalse()
        ->and($dot->delete('missing.*.email'))->toBeFalse();
});

it('deletes through nested wildcards', function () {
    $dot = new DotArray(wildcardGroups());

    expect($dot->delete('groups.*.users.*.name'))->toBeTrue()
        ->and($dot->all())->toBe(['groups' => [['users' => [[], []]], ['users' => [[]]]]]);
});

it('empties the array with a trailing wildcard', function () {
    $dot = new DotArray(['users' => [1, 2], 'other' => 1]);

    expect($dot->delete('users.*'))->toBeTrue()
        ->and($dot->all())->toBe(['users' => [], 'other' => 1]);
});

// pull() / count()

it('pulls through a wildcard', function () {
    $dot = new DotArray(wildcardUsers());

    expect($dot->pull('users.*.email'))->toBe(['ahmed@example.com', null])
        ->and($dot->has('users.0.email'))->toBeFalse();
});

it('counts matched elements', function () {
    $dot = new DotArray(wildcardGroups());

    expect($dot->count('groups.*.users.*.name'))->toBe(3)
        ->and($dot->count('groups.*.missing.*'))->toBe(0);
});

// Consistency between operations

it('agrees on matched elements across operations', function () {
    $dot = new DotArray([
        'rows' => [
            ['cells' => [['v' => 1], ['v' => 2]]],
            ['cells' => 'skip'],
            ['nothing' => true],
            ['cells' => [['v' => 3], 'skip']],
        ],
    ]);

    expect($dot->get('rows.*.cells.*.v'))->toBe([1, 2, 3])
        ->and($dot->has('rows.*.cells.*.v'))->toBeTrue();

    $dot->set('rows.*.cells.*.v', 0);
    expect($dot->get('rows.*.cells.*.v'))->toBe([0, 0, 0]);

    $dot->delete('rows.*.cells.*.v');
    // Nothing follows the trailing wildcard, so the scalar element is matched as well.
    expect($dot->get('rows.*.cells.*'))->toBe([[], [], [], 'skip'])
        ->and($dot->get('rows.1.cells'))->toBe('skip')
        ->and($dot->get('rows.3.cells.1'))->toBe('skip');
});
