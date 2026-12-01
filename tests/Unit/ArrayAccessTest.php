<?php

declare(strict_types=1);

use Pharaonic\DotArray\DotArray;

beforeEach(function () {
    $this->dot = new DotArray(people());
});

it('checks offsets', function () {
    expect($this->dot->offsetExists('0.first_name'))->toBeTrue()
        ->and($this->dot->offsetExists('0.non_existed_key'))->toBeFalse();
});

it('reads offsets', function () {
    expect($this->dot->offsetGet('0.first_name'))->toBe('Moamen')
        ->and($this->dot->offsetGet('0.non_existed_key'))->toBeNull();
});

it('sets offsets', function () {
    $this->dot->offsetSet('0.middle_name', 'middle_name');

    expect($this->dot->offsetGet('0.middle_name'))->toBe('middle_name');
});

it('appends with a null offset', function () {
    $this->dot->offsetSet(null, 'middle_name');

    expect($this->dot->get('2'))->toBe('middle_name');
});

it('unsets offsets', function () {
    $this->dot->offsetUnset('0.first_name');

    expect($this->dot->offsetExists('0.first_name'))->toBeFalse();
});

it('supports array syntax', function () {
    $dot = new DotArray();

    $dot['user.name'] = 'Raggi';
    $dot['user.email'] = null;

    expect($dot['user.name'])->toBe('Raggi')
        ->and(isset($dot['user.name']))->toBeTrue()
        ->and(isset($dot['user.email']))->toBeTrue()
        ->and(isset($dot['user.phone']))->toBeFalse()
        ->and($dot['user.phone'])->toBeNull();

    unset($dot['user.name']);
    expect($dot->all())->toBe(['user' => ['email' => null]]);
});

it('supports integer offsets', function () {
    $dot = new DotArray(['a', 'b']);

    $dot[1] = 'B';
    $dot[] = 'c';

    expect($dot[0])->toBe('a')
        ->and($dot->all())->toBe(['a', 'B', 'c'])
        ->and(isset($dot[2]))->toBeTrue();

    unset($dot[0]);
    expect($dot->all())->toBe([1 => 'B', 2 => 'c']);
});

it('supports wildcard offsets', function () {
    $dot = new DotArray(['users' => [['name' => 'A'], ['name' => 'B']]]);

    expect($dot['users.*.name'])->toBe(['A', 'B']);

    $dot['users.*.active'] = true;
    expect($dot['users.*.active'])->toBe([true, true]);

    unset($dot['users.*.name']);
    expect(isset($dot['users.*.name']))->toBeFalse();
});

it('supports escaped offsets', function () {
    $dot = new DotArray(['config' => ['app.name' => 'Pharaonic']]);

    expect($dot['config.app\.name'])->toBe('Pharaonic');
});
