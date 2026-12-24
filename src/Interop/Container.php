<?php

namespace Zapheus\Bridge\Psr\Interop;

use Psr\Container\ContainerInterface as Psr;
use Zapheus\Bridge\Psr\Version;
use Zapheus\Contract\Container\Container as Zapheus;

Version::register('Container', __NAMESPACE__);

/**
 * @property \Zapheus\Contract\Container\Container $container
 *
 * @method mixed   get(string $id)
 * @method boolean has(string $id)
 *
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Container extends PsrContainer implements Psr
{
    /**
     * Initializes the container instance.
     *
     * @param \Zapheus\Contract\Container\Container $container
     */
    public function __construct(Zapheus $container)
    {
        $this->container = $container;
    }
}
