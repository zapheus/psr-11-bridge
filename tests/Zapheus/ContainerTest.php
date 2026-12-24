<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Zapheus\Bridge\Psr\Container as BridgeContainer;
use Zapheus\Bridge\Psr\Fixture\FoodController;
use Zapheus\Bridge\Psr\Testcase;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ContainerTest extends Testcase
{
    /**
     * @var \Zapheus\Contract\Container\Container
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
        $bridge = new BridgeContainer;

        $bridge->set('food', new FoodController);

        $this->self = new Container($bridge);
    }
}
