<?php

namespace ItiCps\Code\Facades;

use ItiCps\Code\Contracts\CodeInterface;
use ItiCps\Support\Facades\Facade;

/**
 * Class Code
 *
 * @package ItiCps\Code\Facades
 *
 * @method static setCurrentLanguage(string $lang);
 * @method static getCurrentLanguage(): string;
 *
 */
class Code extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return CodeInterface::class;
    }
}
