<?php

namespace ItiCps\Code\Cpp;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class CppNamespace extends TextBlock
{
    public static $sections = [
        "<default>" => "Adds stuff to the namespace body"
    ];

    private $name;

    /**
     * CppNamespace constructor.
     * @param $name
     */
    public function __construct($name)
    {
        parent::__construct();

        $this->name = $name;
    }

    public function dump()
    {
        $name = Expression::string($this->name);

        Buffer::put("namespace {$name} {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }

}