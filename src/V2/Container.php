<?php

namespace Zapheus\Bridge\Psr\V2;

use Zapheus\Container\Container as Base;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Container extends Base
{
    /**
     * Returns true if the container can return an entry for the given identifier.
     *
     * @param string $id
     *
     * @return boolean
     */
    public function has($id): bool
    {
        return isset($this->items[$id]);
    }
}
