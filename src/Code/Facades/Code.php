<?php

namespace Ssaezba\PhpFastCode\Facades;

use Ssaezba\PhpFastCode\Contracts\CodeInterface;
use Ssaezba\AppSupport\Support\Facades\Facade;

/**
 * Class Code
 *
 * @package Ssaezba\PhpFastCode\Facades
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
