<?php

namespace Zapheus\Bridge\Psr;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Version
{
    /**
     * @return boolean
     */
    public static function isVersion2()
    {
        $class = 'Psr\Container\ContainerInterface';

        $method = new \ReflectionMethod($class, 'has');

        $has = 'hasReturnType';

        $exists = method_exists($method, $has);

        return $exists && $method->hasReturnType();
    }

    /**
     * @param string      $name
     * @param string|null $namespace
     *
     * @return void
     */
    public static function register($name, $namespace = null)
    {
        $ns = $namespace === null ? __NAMESPACE__ : $namespace;

        $num = static::isVersion2() ? '\V2' : '\V1';

        $alias = $ns . '\Psr' . $name;

        if (! class_exists($alias, false))
        {
            $orig = $ns . $num . '\\' . $name;

            class_alias($orig, $alias);
        }
    }
}
