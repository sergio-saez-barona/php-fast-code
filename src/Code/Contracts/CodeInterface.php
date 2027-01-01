<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Contracts;

interface CodeInterface
{
    /**
     * @param string $lang
     */
    public function setCurrentLanguage(string $lang): string;

    /**
     * @return string
     */
    public function getCurrentLanguage(): string;
}