<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Facades;

use Ssaezba\PhpFastCode\Contracts\BufferInterface;
use Ssaezba\AppSupport\Support\Facades\Facade;

/**
 * Class Buffer
 * @package Ssaezba\PhpFastCode\Facades
 *
 * @method static int getTabSize();
 * @method static void setTabSize(int $tabSize);
 * @method static void tab(int $inc = 1);
 * @method static void untab(int $dec = 1);
 * @method static void put(string $input, bool $newline = true);
 * @method static void write(string $input, bool $newline = true);
 * @method static void emptyline();
 */
class Buffer extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return BufferInterface::class;
    }
}