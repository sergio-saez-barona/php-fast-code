<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Core;


abstract class Expression
{
    abstract public function toString();

    /**
     * @param Expression|string $value
     * @return string
     */
    public static function string(Expression|string $value): string
    {
        return ($value instanceof Expression) ? $value->toString() : $value;
    }
}