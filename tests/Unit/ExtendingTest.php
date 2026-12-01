<?php

declare(strict_types=1);

use Pharaonic\DotArray\DotArray;

/**
 * Subclasses written against earlier releases override methods without return types
 * and use the protected items array directly. They must keep loading and working.
 */
function settings(array $items = []): DotArray
{
    return new class ($items) extends DotArray {
        /** @var array<mixed> */
        protected $_ITEMS = [];

        public function get(string|int $key, mixed $default = null, ?array $arr = null)
        {
            return parent::get('settings.' . $key, $default, $arr);
        }

        public function set(string $key, mixed $value = null, ?array &$arr = null)
        {
            return parent::set('settings.' . $key, $value, $arr);
        }

        public function keys(): array
        {
            return array_keys($this->_ITEMS['settings'] ?? []);
        }
    };
}

it('loads subclasses that override methods without return types', function () {
    $dot = settings(['settings' => ['theme' => 'dark']]);

    expect($dot)->toBeInstanceOf(DotArray::class)
        ->and($dot->get('theme'))->toBe('dark')
        ->and($dot->get('missing', 'light'))->toBe('light');
});

it('lets subclasses read and write the protected items', function () {
    $dot = settings();

    expect($dot->set('locale', 'ar'))->toBe($dot)
        ->and($dot->keys())->toBe(['locale'])
        ->and($dot->all())->toBe(['settings' => ['locale' => 'ar']]);
});

it('routes ArrayAccess through overridden methods', function () {
    $dot = settings(['settings' => ['token' => 'abc']]);

    $dot['theme'] = 'dark';

    expect($dot['theme'])->toBe('dark')
        ->and($dot->all())->toBe(['settings' => ['token' => 'abc', 'theme' => 'dark']]);
});
