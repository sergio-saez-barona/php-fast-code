<?php
/*
 * php-fast-code
 * @file: Text.php
 * @author: ssaez
 */

namespace Ssaezba\PhpFastCode\Core;

abstract class Text extends Node
{
    public function toString(): string
    {
        ob_start();
        $this->dump();
        return ob_get_clean();
    }
}