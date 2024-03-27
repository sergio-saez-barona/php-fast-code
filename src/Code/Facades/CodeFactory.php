<?php

namespace ItiCps\Code\Facades;

use ItiCps\Code\Contracts\CodeFactoryInterface;
use ItiCps\Support\Facades\Facade;

/**
 * Class Factory
 *
 * @method static getLang(): string;
 * @method static create(string $nodeName, ...$arguments): Node;
 * @method static createBlock(): Block
 * @method static createTextBlock(): TextBlock
 */
class CodeFactory extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return CodeFactoryInterface::class;
    }

}