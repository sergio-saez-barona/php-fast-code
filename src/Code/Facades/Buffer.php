<?php

namespace ItiCps\Code\Facades;

use ItiCps\Code\Contracts\BufferInterface;
use ItiCps\Support\Facades\Facade;

/**
 * Class Buffer
 * @package ItiCps\Code\Facades
 *
 * @method static getTabSize(): int;
 * @method static setTabSize(int $tabSize);
 * @method static incColumn(int $inc = 1);
 * @method static decColumn(int $dec = 1);
 * @method static put(string $input, bool $newline = true);
 * @method static write(string $input, bool $newline = true);
 */
class Buffer extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return BufferInterface::class;
    }
}