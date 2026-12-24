<?php

namespace Zapheus\Bridge\Psr\Interop;

use Zapheus\Bridge\Psr\Fixture\FoodController;
use Zapheus\Bridge\Psr\Testcase;
use Zapheus\Container\Container as Base;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ContainerTest extends Testcase
{
    /**
     * @var \Psr\Container\ContainerInterface
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_entry_exists()
    {
        $expect = true;

        $actual = $this->self->has('food');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_entry_is_returned()
    {
        $expect = new FoodController;

        $actual = $this->self->get('food');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $zapheus = new Base;

        $zapheus->set('food', new FoodController);

        $this->self = new Container($zapheus);
    }
}
