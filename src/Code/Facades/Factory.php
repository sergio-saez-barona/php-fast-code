<?php


namespace ItiCps\Code\Facades;

use ItiCps\Code\Contracts\FactoryInterface;
use ItiCps\Support\Facades\Facade;

/**
 * Class Factory
 * @package ItiCps\Code\Facades
 *
 * @method getLang(): string;
 * @method create(string $nodeName, $arguments): Node;
 */
class Factory extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return FactoryInterface::class;
    }
}