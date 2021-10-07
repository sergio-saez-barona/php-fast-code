<?php

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Code\Facades\Buffer;

/**
 * Class CElseIf
 * @package ItiCps\Code\Core
 */
class CElseIf extends TextBlock
{
    public static $sections = [
        "<default>" => "Adds stuff to the else if-then body",
    ];

    private $condition;

    /**
     * CElseIf constructor.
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

        Buffer::put("} else if ({$condition}) {");
        Buffer::tab();

        // then
        parent::dump();

        Buffer::untab();
    }
}