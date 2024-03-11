<?php


namespace ItiCps\Code\Facades;

use ItiCps\Code\Contracts\CodeFactoryInterface;
use ItiCps\Support\Facades\Facade;

/**
 * Class Factory
 * @package ItiCps\Code\Facades
 *
 * @method static getLang(): string;
 * @method static addConstruct(string $name, string $className)
 * @method static getConstructs(): array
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