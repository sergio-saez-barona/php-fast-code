<?php

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CDo extends TextBlock
{
    public static $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string $condition;

    /**
     * CDo constructor.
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

        Buffer::put("do {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("} while ({$condition});");
    }

}