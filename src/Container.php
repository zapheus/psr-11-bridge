<?php

namespace Zapheus\Bridge\Psr;

use Psr\Container\ContainerInterface;

Version::register('Container');

/**
 * @method mixed   get(string $id)
 * @method boolean has(string $id)
 * @method self    set(string $id, $concrete)
 *
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Container extends PsrContainer implements ContainerInterface
{
}
