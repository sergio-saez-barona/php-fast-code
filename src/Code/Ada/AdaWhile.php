<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class AdaWhile extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string $condition;

    public function __construct(Expression|string $condition)
    {
        parent::__construct();

        $this->condition = $condition;
    }

    public function dump(): void
    {
        $condition = Expression::string($this->condition);

        Buffer::put("while {$condition} loop");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("end loop;");
    }
}
