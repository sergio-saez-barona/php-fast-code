<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class AdaElsIf extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the elsif-then body",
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

        Buffer::untab();
        Buffer::put("elsif {$condition} then");
        Buffer::tab();

        parent::dump();
    }
}
