<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml\Traits;


use Ssaezba\PhpFastCode\Facades\Buffer;

trait IdmlFlagsTrait
{
    protected $flags = [];

    public function addToFlags(string $flag) {
        $this->flags[$flag] = $flag;
    }

    public function flagsToString() {
        return implode(", ", array_values($this->flags));
    }

    public function dumpFlags(bool $newline = true) {
        if (count($this->flags) > 0) {
            Buffer::put(" is " . $this->flagsToString(), $newline);
        } elseif ($newline) {
            Buffer::emptyline();
        }
    }
}