# PSR-11 (Container) Bridge

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]][link-license]
[![Build Status][ico-build]][link-build]
[![Coverage Status][ico-coverage]][link-coverage]
[![Total Downloads][ico-downloads]][link-downloads]

Converts [PSR-11](https://www.php-fig.org/psr/psr-11) packages to [Zapheus](https://roug.in/zapheus/) containers and vice versa with its own PSR-11 implementation.

## Installation

Install `PSR-11 Bridge` via [Composer](https://getcomposer.org/):

``` bash
$ composer require zapheus/psr-11-bridge
```

## Basic usage

The bridge converts containers in both directions, and also ships its own
[PSR-11](https://www.php-fig.org/psr/psr-11) implementation under the
`Zapheus\Bridge\Psr` namespace (`Container`).

### PSR to Zapheus

Install a PSR-11 compliant package first (e.g [League Container](http://container.thephpleague.com)):

``` bash
$ composer require league/container
```

Wrap a PSR-11 container in a Zapheus container:

``` php
use Zapheus\Bridge\Psr\Zapheus\Container;

$psr = new League\Container\Container;

// ... set dependencies here

/** @var \Zapheus\Contract\Container\Container */
$app = new Container($psr);
```

### Zapheus to PSR

Wrap a Zapheus container back into a PSR-11 container:

``` php
use Zapheus\Bridge\Psr\Interop\Container;

$zapheus = new Zapheus\Container\Container;

// ... set dependencies here

/** @var \Psr\Container\ContainerInterface */
$app = new Container($zapheus);
```

### Standalone PSR implementation

The bridge's own PSR-11 container can also be used directly:

``` php
use Zapheus\Bridge\Psr\Container;

// Defines a sample "Hello" class ---
class Hello
{
    public function greet()
    {
        return 'Hello world';
    }
}
// ----------------------------------

$app = new Container;

$hello = new Hello;

// Sets an entry in the container ---
$app->set('hello', $hello);
// ----------------------------------

// Returns the "Hello" class ---
echo $app->get('hello');
// -----------------------------

// Returns "true" if the class exists ---
$exists = $app->has('hello');
// --------------------------------------
```

## Changelog

Please see [CHANGELOG][link-changelog] for more recent changes and latest updates.

## Contributing

See [CONTRIBUTING][link-contributing] on how to contribute to the project.

## License

The MIT License (MIT). Please see [LICENSE][link-license] for more information.

[ico-build]: https://img.shields.io/github/actions/workflow/status/zapheus/psr-11-bridge/build.yml?style=flat-square
[ico-coverage]: https://img.shields.io/codecov/c/github/zapheus/psr-11-bridge?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/zapheus/psr-11-bridge.svg?style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-version]: https://img.shields.io/packagist/v/zapheus/psr-11-bridge.svg?style=flat-square

[link-build]: https://github.com/zapheus/psr-11-bridge/actions
[link-changelog]: https://github.com/zapheus/psr-11-bridge/blob/master/CHANGELOG.md
[link-contributing]: https://github.com/zapheus/psr-11-bridge/blob/master/CONTRIBUTING.md
[link-coverage]: https://app.codecov.io/gh/zapheus/psr-11-bridge
[link-downloads]: https://packagist.org/packages/zapheus/psr-11-bridge
[link-license]: https://github.com/zapheus/psr-11-bridge/blob/master/LICENSE.md
[link-packagist]: https://packagist.org/packages/zapheus/psr-11-bridge
