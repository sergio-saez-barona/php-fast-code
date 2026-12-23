<?php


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