<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace ItiCps\Code\Php;

use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Core\NewLine;
use ItiCps\Code\Core\TextBlock;

class PhpTrait extends PhpClass
{
    public function dump()
    {
        if ($this->namespace != "") {
            Buffer::put("namespace {$this->namespace};");
            Buffer::emptyline();
        }

        if (count($this->uses) > 0) {
            foreach ($this->uses as $classname) {
                Buffer::put("use {$classname};");
            }
            Buffer::emptyline();
        }

        Buffer::put("trait {$this->name}", false);
        Buffer::emptyline(); // newline after class declaration
        Buffer::put("{");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}