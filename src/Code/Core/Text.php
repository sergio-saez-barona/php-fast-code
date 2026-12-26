<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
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