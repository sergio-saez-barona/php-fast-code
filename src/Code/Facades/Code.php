<?php

namespace ItiCps\Code\Facades;

use ItiCps\Code\Contracts\CodeInterface;
use AppSupport\Support\Facades\Facade;

/**
 * Class Code
 *
 * @package ItiCps\Code\Facades
 *
 * @method static void setCurrentLanguage(string $lang)
 * @method static string getCurrentLanguage()
 * @method static array getLanguages()
 * @method static void addLanguage(string $lang, array $constructs, string $extends = "core")
 *
 */
class Code extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return CodeInterface::class;
    }
}
