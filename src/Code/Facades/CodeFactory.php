<?php

namespace ItiCps\Code\Facades;

use ItiCps\Code\Contracts\CodeFactoryInterface;
use ItiCps\Code\Core\Block;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use AppSupport\Support\Facades\Facade;

/**
 * Class Factory
 *
 * @method static string getLang()
 * @method static Node create(string $nodeName, ...$arguments)
 * @method static Block createBlock()
 * @method static TextBlock createTextBlock()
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