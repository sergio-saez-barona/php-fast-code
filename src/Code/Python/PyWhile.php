<?php

namespace ItiCps\Code\Python;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class PyWhile extends TextBlock
{
    public static $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private $condition;

    /**
     * PyWhile constructor.
     * @param $condition
     */
    public function __construct($condition)
    {
        parent::__construct();

        $this->condition = $condition;
    }

    public function dump()
    {
        $condition = Expression::string($this->condition);

        Buffer::put("while {$condition}:");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
    }
}