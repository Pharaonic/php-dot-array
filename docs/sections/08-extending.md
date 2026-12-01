## Extending

`DotArray` is not final, and subclassing it is supported. A subclass can override any public method and use the protected `$_ITEMS` array, which holds the items (or the referenced array in [Reference Mode](#reference-mode)).

```php
use Pharaonic\DotArray\DotArray;

class Settings extends DotArray
{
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
}

$settings = new Settings(['settings' => ['theme' => 'dark']]);

$settings->get('theme');            // "dark"
$settings->set('locale', 'ar');
$settings->keys();                  // ["theme", "locale"]
$settings['locale'];                // "ar" (ArrayAccess uses your get() and set())
```

### What Stays Stable

On every release line:

- Public methods keep their names, parameters and declared return types. Methods without a native return type (`get()`, `set()`, `has()`, `all()`, `clear()`, `setArray()`, `setReference()`) don't gain one, so overrides without a return type keep working.
- `$_ITEMS` stays an untyped `protected` property.
- ArrayAccess calls `get()`, `set()`, `has()` and `delete()`, and `pull()` calls `get()` and `delete()`, so overriding those four methods changes array syntax and `pull()` too.

:::warning Override related methods together
`pull()` reads with your `get()` but deletes with `delete()`. If you change how `get()` maps a path, override `delete()` and `has()` the same way.
:::
