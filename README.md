<p align="center"><a href="https://pharaonic.dev/packages/php/dot-array" target="_blank"><img src="https://raw.githubusercontent.com/Pharaonic/php-dot-array/develop/docs/cover.webp"></a></p>

<p align="center">
  <a href="https://php.net" target="_blank"><img src="https://img.shields.io/static/v1?label=PHP&message=8.6&color=blue&style=flat-square" alt="PHP Version : 8.6"></a>
  <img src="https://img.shields.io/static/v1?label=License&message=MIT&color=brightgreen&style=flat-square" alt="License">
  <img src="https://github.com/Pharaonic/php-dot-array/actions/workflows/build.yml/badge.svg?branch=develop" alt="Build">
  <br>
  <a href="https://packagist.org/packages/pharaonic/php-dot-array" target="_blank"><img src="https://img.shields.io/static/v1?label=Packagist&message=pharaonic/php-dot-array&color=blue&logo=packagist&logoColor=white" alt="Source"></a>
  <a href="https://packagist.org/packages/pharaonic/php-dot-array" target="_blank"><img src="https://poser.pugx.org/pharaonic/php-dot-array/v" alt="Packagist Version"></a>
  <a href="https://packagist.org/packages/pharaonic/php-dot-array" target="_blank"><img src="https://poser.pugx.org/pharaonic/php-dot-array/downloads" alt="Packagist Downloads"></a>
</p>

<h3 align="center">Read, write, check and delete values in nested PHP arrays with dot-notation paths and wildcards.</h3>
<br>

## Installation

```bash
composer require pharaonic/php-dot-array
```

## Usage

```php
$dot = dot(['users' => [['name' => 'Ahmed'], ['name' => 'Sara', 'phone' => null]]]);

$dot->get('users.0.name');           // "Ahmed"
$dot->get('users.*.name');           // ["Ahmed", "Sara"]
$dot->get('users.1.phone', 'n/a');   // "n/a"

$dot->set('users.*.active', true)->delete('users.1.phone');
```

## Documentation

Full documentation: [PHP Dot Array Documentation](https://pharaonic.dev/packages/php/dot-array).

## Support & Security

See [SUPPORT.md](SUPPORT.md) and [SECURITY.md](SECURITY.md). Contributions are welcome; see [CONTRIBUTING.md](CONTRIBUTING.md).

## License

MIT. See [LICENSE](LICENSE).
