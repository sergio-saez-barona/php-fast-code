<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Facades;

use Ssaezba\PhpFastCode\Contracts\CodeFactoryInterface;
use Ssaezba\PhpFastCode\Core\Block;
use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\AppSupport\Support\Facades\Facade;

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