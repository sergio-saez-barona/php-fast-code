<?php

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