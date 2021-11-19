<?php

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class TSElseIf extends TextBlock
{
    public static $sections = [
        "<default>" => "Adds stuff to the else if-then body",
    ];

    private $condition;

    /**
     * TSElseIf constructor.
     * @param $condition
     * @throws \Exception
     */
    public function __construct($condition)
    {
        parent::__construct();

        $this->condition = $condition;
    }

    /**
     * @throws \Exception
     */
    public function dump()
    {
        $condition = Expression::string($this->condition);

        Buffer::untab();
        Buffer::put("} else if ({$condition}) {");
        Buffer::tab();

        // then
        parent::dump();
    }
}