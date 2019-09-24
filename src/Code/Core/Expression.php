<?php

namespace ItiCps\Code\Core;


abstract class Expression
{
    abstract public function toString();

    public static function string($value)
    {
        return ($value instanceof Expression) ? $value->toString() : $value;
    }
}