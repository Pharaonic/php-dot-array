<?php

declare(strict_types=1);

use Pharaonic\DotArray\DotArray;

it('creates an instance with dot()', function () {
    expect(dot())->toBeInstanceOf(DotArray::class)
        ->and(dot(['a' => 1])->all())->toBe(['a' => 1])
        ->and(dot(null)->all())->toBe([])
        ->and(dot(dot(['a' => 1]))->all())->toBe(['a' => 1]);
});

it('keeps array_is_numeric() working', function () {
    expect(array_is_numeric(people()))->toBeTrue()
        ->and(array_is_numeric(['a' => 1]))->toBeFalse()
        ->and(array_is_numeric([1 => 'a']))->toBeFalse()
        ->and(array_is_numeric([]))->toBeTrue();
});

it('keeps array_is_null() working', function () {
    expect(array_is_null([]))->toBeTrue()
        ->and(array_is_null([null, null]))->toBeTrue()
        ->and(array_is_null([null, 0]))->toBeFalse();
});

it('keeps array_is_multidimensional() working', function () {
    expect(array_is_multidimensional(people()))->toBeTrue()
        ->and(array_is_multidimensional([1, 2]))->toBeFalse()
        ->and(array_is_multidimensional(['a' => []]))->toBeTrue();
});

it('keeps the deprecated inspection methods working on edge cases', function () {
    $dot = new DotArray(['a' => null]);

    expect($dot->isNumericKeys())->toBeFalse()
        ->and($dot->isMultidimensional())->toBeFalse()
        ->and($dot->isNulledValues())->toBeTrue()
        ->and((new DotArray(['a' => []]))->isMultidimensional())->toBeTrue()
        ->and((new DotArray())->isNumericKeys())->toBeTrue();
});
