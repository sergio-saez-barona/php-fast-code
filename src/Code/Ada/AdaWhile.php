<?php

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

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
