<?php

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class CWhile extends TextBlock
{
    public static $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string $condition;

    /**
     * CWhile constructor.
     * @param Expression|string $condition
     */
    public function __construct(Expression|string $condition)
    {
        parent::__construct();

        $this->condition = $condition;
    }

    public function dump(): void
    {
        $condition = Expression::string($this->condition);

        Buffer::put("while ({$condition}) {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }

}