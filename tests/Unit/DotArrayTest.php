<?php

declare(strict_types=1);

use Pharaonic\DotArray\DotArray;

beforeEach(function () {
    $this->dot = new DotArray(people());
});

// Basics

it('returns all items', function () {
    expect($this->dot->all())->toBe(people());
});

it('follows a referenced array', function () {
    $items = ['Moamen', 'Eltouny', 'Pharaonic'];
    $this->dot->setReference($items);

    $items[0] = 'Menna';
    $items[1] = 'Elhendy';

    expect($this->dot->all())->toBe($items);
});

it('checks, reads, writes and deletes paths', function () {
    expect($this->dot->has('*.first_name'))->toBeTrue()
        ->and($this->dot->get('*.first_name'))->toBe(['Moamen', 'Menna']);

    $this->dot->set('1.last_name', 'Eltouny');
    expect($this->dot->get('1.last_name'))->toBe('Eltouny');

    $this->dot->delete('0.last_name');
    expect($this->dot->get('0.last_name'))->toBeNull();
});

it('checks whether a path is empty', function () {
    expect($this->dot->isEmpty('0.first_name'))->toBeFalse()
        ->and($this->dot->isEmpty('0.non_existed_key'))->toBeTrue();
});

it('keeps the deprecated inspection methods working', function () {
    expect($this->dot->isNumericKeys())->toBeTrue()
        ->and($this->dot->isMultidimensional())->toBeTrue()
        ->and($this->dot->isNulledValues())->toBeFalse();
});

it('encodes the items as JSON', function () {
    expect($this->dot->toJson())
        ->toBeJson()
        ->toBe('[{"first_name":"Moamen","last_name":"Eltouny"},{"first_name":"Menna","last_name":"Elhendy"}]');
});

it('clears the items', function () {
    $this->dot->clear();

    expect($this->dot->all())->toBe([]);
});

it('returns an ArrayIterator and serializes to the items', function () {
    expect($this->dot->getIterator())->toBeInstanceOf(ArrayIterator::class)
        ->and($this->dot->jsonSerialize())->toBe($this->dot->all());
});

it('counts wildcard matches', function () {
    expect($this->dot->count('*.first_name'))->toBe(2);
});

it('copies another instance on construction', function () {
    expect(new DotArray($this->dot))->toEqual($this->dot);
});

// Construction

it('accepts arrays, objects, scalars and null', function () {
    $object = new stdClass();
    $object->a = 1;

    expect((new DotArray())->all())->toBe([])
        ->and((new DotArray(null))->all())->toBe([])
        ->and((new DotArray($object))->all())->toBe(['a' => 1])
        ->and((new DotArray('x'))->all())->toBe(['x']);
});

it('replaces the items fluently with setArray()', function () {
    expect($this->dot->setArray(['a' => 1]))->toBe($this->dot)
        ->and($this->dot->all())->toBe(['a' => 1]);
});

it('does not share items with the instance it was copied from', function () {
    $source = new DotArray(['a' => 1]);
    $copy = new DotArray($source);
    $copy->set('a', 2);

    expect($source->all())->toBe(['a' => 1])
        ->and($copy->all())->toBe(['a' => 2]);
});

// get()

it('reads root and nested values', function () {
    $dot = new DotArray(['name' => 'Pharaonic', 'user' => ['profile' => ['name' => 'Raggi']]]);

    expect($dot->get('name'))->toBe('Pharaonic')
        ->and($dot->get('user.profile.name'))->toBe('Raggi')
        ->and($dot->get('user.profile'))->toBe(['name' => 'Raggi']);
});

it('returns the default for missing paths', function () {
    $dot = new DotArray(['user' => ['name' => 'Raggi']]);

    expect($dot->get('user.phone'))->toBeNull()
        ->and($dot->get('user.phone', 'x'))->toBe('x')
        ->and($dot->get('missing.deep.path', 'x'))->toBe('x');
});

it('does not descend into scalars', function () {
    $dot = new DotArray(['user' => 'Raggi']);

    expect($dot->get('user.name', 'x'))->toBe('x')
        ->and($dot->has('user.name'))->toBeFalse();
});

it('returns existing falsy values but the default for null', function () {
    $dot = new DotArray(['a' => false, 'b' => 0, 'c' => '', 'd' => [], 'e' => null, 'f' => [null, null]]);

    expect($dot->get('a', 'x'))->toBeFalse()
        ->and($dot->get('b', 'x'))->toBe(0)
        ->and($dot->get('c', 'x'))->toBe('')
        ->and($dot->get('d', 'x'))->toBe([])
        ->and($dot->get('e', 'x'))->toBe('x')
        ->and($dot->get('e'))->toBeNull()
        ->and($dot->get('f', 'x'))->toBe([null, null]);
});

it('reads the whole array with an empty path', function () {
    expect($this->dot->get(''))->toBe($this->dot->all())
        ->and($this->dot->get('.'))->toBe($this->dot->all())
        ->and($this->dot->has(''))->toBeTrue();
});

it('reads from an empty array', function () {
    $dot = new DotArray([]);

    expect($dot->get('a'))->toBeNull()
        ->and($dot->get('a.b', 'x'))->toBe('x');
});

it('reads the deprecated array argument', function () {
    expect($this->dot->get('a.b', null, ['a' => ['b' => 1]]))->toBe(1)
        ->and($this->dot->has('a.b', ['a' => ['b' => 1]]))->toBeTrue();
});

// Null semantics

it('treats null values as existing but returns the default for them', function () {
    $dot = new DotArray(['user' => ['email' => null]]);

    expect($dot->has('user.email'))->toBeTrue()
        ->and($dot->get('user.email'))->toBeNull()
        ->and($dot->get('user.email', 'x'))->toBe('x')
        ->and($dot->has('user.phone'))->toBeFalse()
        ->and($dot->get('user.phone'))->toBeNull()
        ->and($dot->get('user.phone', 'x'))->toBe('x');
});

it('deletes null values', function () {
    $dot = new DotArray(['user' => ['email' => null, 'name' => 'Raggi']]);

    expect($dot->delete('user.email'))->toBeTrue()
        ->and($dot->all())->toBe(['user' => ['name' => 'Raggi']]);
});

// Numeric indexes

it('reads numeric indexes', function () {
    $dot = new DotArray([
        'users' => [['name' => 'A'], ['email' => 'b@example.com']],
        'matrix' => [[1, 2], [3, 4]],
    ]);

    expect($dot->get('users.0.name'))->toBe('A')
        ->and($dot->get('users.1.email'))->toBe('b@example.com')
        ->and($dot->get('matrix.0.1'))->toBe(2)
        ->and($dot->get('users.0'))->toBe(['name' => 'A']);
});

it('accepts integer keys', function () {
    $dot = new DotArray(['a', null, 'c']);

    expect($dot->get(0))->toBe('a')
        ->and($dot->has(1))->toBeTrue()
        ->and($dot->get(1, 'x'))->toBe('x')
        ->and($dot->has(5))->toBeFalse()
        ->and($dot->get(5, 'x'))->toBe('x')
        ->and($dot->delete(2))->toBeTrue()
        ->and($dot->all())->toBe(['a', null])
        ->and($dot->delete(9))->toBeFalse();
});

it('treats the path 0 as a key, not as an empty path', function () {
    $dot = new DotArray(['a', 'b']);

    expect($dot->get('0'))->toBe('a');

    $dot->set('0', 'x');
    expect($dot->all())->toBe(['x', 'b'])
        ->and($dot->delete('0'))->toBeTrue()
        ->and($dot->all())->toBe([1 => 'b']);
});

it('follows PHP normalization of numeric string keys', function () {
    // PHP stores '1' as the integer key 1, so both spellings reach the same element,
    // while '01' stays a string key.
    $dot = new DotArray([0 => 'A', '1' => 'B', '01' => 'C']);

    expect(array_keys($dot->all()))->toBe([0, 1, '01'])
        ->and($dot->get('1'))->toBe('B')
        ->and($dot->get(1))->toBe('B')
        ->and($dot->get('01'))->toBe('C');

    $dot->set('2', 'D');
    expect(array_keys($dot->all()))->toBe([0, 1, '01', 2]);
});

// set()

it('sets values fluently', function () {
    $dot = new DotArray();

    $result = $dot
        ->set('user.name', 'Raggi')
        ->set('user.active', true);

    expect($result)->toBe($dot)
        ->and($dot->all())->toBe(['user' => ['name' => 'Raggi', 'active' => true]]);
});

it('creates missing nested arrays', function () {
    $dot = new DotArray();
    $dot->set('a.b.c', 1);

    expect($dot->all())->toBe(['a' => ['b' => ['c' => 1]]]);
});

it('replaces existing values', function () {
    $dot = new DotArray(['a' => ['b' => 1, 'c' => 2]]);
    $dot->set('a.b', ['x' => 1]);
    $dot->set('a.c', null);

    expect($dot->all())->toBe(['a' => ['b' => ['x' => 1], 'c' => null]])
        ->and($dot->has('a.c'))->toBeTrue();
});

it('replaces non-array values in the way', function () {
    $dot = new DotArray(['a' => 'hello', 'b' => 5, 'c' => null]);
    $dot->set('a.x', 1);
    $dot->set('b.x', 2);
    $dot->set('c.x', 3);

    expect($dot->all())->toBe(['a' => ['x' => 1], 'b' => ['x' => 2], 'c' => ['x' => 3]]);
});

it('sets numeric indexes', function () {
    $dot = new DotArray(['users' => [['name' => 'A']]]);
    $dot->set('users.0.name', 'B');
    $dot->set('users.1.name', 'C');

    expect($dot->all())->toBe(['users' => [['name' => 'B'], ['name' => 'C']]]);
});

it('does nothing when setting an empty path', function () {
    $dot = new DotArray(['a' => 1]);
    $dot->set('', 'x');

    expect($dot->all())->toBe(['a' => 1]);
});

it('writes to the deprecated array argument', function () {
    $other = ['a' => 1];
    $this->dot->set('b.c', 2, $other);

    expect($other)->toBe(['a' => 1, 'b' => ['c' => 2]])
        ->and($this->dot->has('b'))->toBeFalse();
});

// delete()

it('deletes existing paths and reports missing ones', function () {
    $dot = new DotArray(['a' => ['b' => ['c' => 1, 'd' => 2]], 'list' => ['x', 'y', 'z']]);

    expect($dot->delete('a.b.c'))->toBeTrue()
        ->and($dot->delete('list.1'))->toBeTrue()
        ->and($dot->delete('a.b.missing'))->toBeFalse()
        ->and($dot->delete('missing'))->toBeFalse()
        ->and($dot->all())->toBe(['a' => ['b' => ['d' => 2]], 'list' => [0 => 'x', 2 => 'z']]);
});

it('leaves siblings alone when the parent is missing', function () {
    $dot = new DotArray(['a' => ['b' => 1], 'b' => 2]);

    expect($dot->delete('x.b'))->toBeFalse()
        ->and($dot->all())->toBe(['a' => ['b' => 1], 'b' => 2]);
});

it('does not delete inside scalars', function () {
    $dot = new DotArray(['a' => 'hello']);

    expect($dot->delete('a.0'))->toBeFalse()
        ->and($dot->all())->toBe(['a' => 'hello']);
});

it('never clears with an empty path', function () {
    $dot = new DotArray(['a' => 1]);

    expect($dot->delete(''))->toBeFalse()
        ->and($dot->delete('.'))->toBeFalse()
        ->and($dot->all())->toBe(['a' => 1]);
});

it('deletes from the deprecated array argument', function () {
    $other = ['a' => 1, 'b' => 2];

    expect($this->dot->delete('a', $other))->toBeTrue()
        ->and($other)->toBe(['b' => 2]);
});

// pull()

it('returns a value and deletes it', function () {
    $dot = new DotArray(['token' => 'secret', 'user' => ['password' => null]]);

    expect($dot->pull('token'))->toBe('secret')
        ->and($dot->pull('user.password', 'x'))->toBe('x')
        ->and($dot->pull('missing', 'x'))->toBe('x')
        ->and($dot->all())->toBe(['user' => []]);
});

// all() / clear() / isEmpty() / count()

it('clears fluently', function () {
    expect($this->dot->clear())->toBe($this->dot)
        ->and($this->dot->isEmpty())->toBeTrue()
        ->and($this->dot)->toHaveCount(0);
});

it('checks emptiness of the array and of paths', function () {
    $dot = new DotArray(['a' => [], 'b' => 0, 'c' => 'x', '0' => '']);

    expect($dot->isEmpty())->toBeFalse()
        ->and($dot->isEmpty('a'))->toBeTrue()
        ->and($dot->isEmpty('b'))->toBeTrue()
        ->and($dot->isEmpty('c'))->toBeFalse()
        ->and($dot->isEmpty('0'))->toBeTrue()
        ->and((new DotArray())->isEmpty())->toBeTrue();
});

it('counts the array and paths', function () {
    $dot = new DotArray(['a' => [1, 2, 3], 'b' => 'x', 'c' => null]);

    expect($dot->count())->toBe(3)
        ->and($dot)->toHaveCount(3)
        ->and(count($dot))->toBe(3)
        ->and($dot->count('a'))->toBe(3)
        ->and($dot->count('b'))->toBe(0)
        ->and($dot->count('c'))->toBe(0)
        ->and($dot->count('missing'))->toBe(0);
});

// toJson()

it('encodes a path with options', function () {
    $dot = new DotArray(['a' => ['b' => 'c/d'], 'list' => [[1], [2]]]);

    expect($dot->toJson('a', JSON_UNESCAPED_SLASHES))->toBe('{"b":"c/d"}')
        ->and($dot->toJson('list.1'))->toBe('[2]')
        ->and($dot->toJson('missing'))->toBe('null')
        ->and($dot->toJson())->toBe('{"a":{"b":"c\/d"},"list":[[1],[2]]}');
});

it('encodes an integer key', function () {
    expect((new DotArray([[1], [2]]))->toJson(0))->toBe('[1]');
});

it('returns an empty string when encoding fails, or throws on request', function () {
    $dot = new DotArray(["\xB1"]);

    expect($dot->toJson())->toBe('')
        ->and(fn () => $dot->toJson(null, JSON_THROW_ON_ERROR))->toThrow(JsonException::class);
});

it('uses jsonSerialize() for json_encode()', function () {
    expect(json_encode($this->dot))->toBe(json_encode($this->dot->all()));
});

// IteratorAggregate

it('iterates the top-level items', function () {
    expect(iterator_to_array(new DotArray(['a' => 1, 'b' => 2])))->toBe(['a' => 1, 'b' => 2]);
});
