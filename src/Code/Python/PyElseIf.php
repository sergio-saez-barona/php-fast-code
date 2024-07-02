<?php

namespace ItiCps\Code\Python;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

/**
 * Class CElseIf
 * @package ItiCps\Code\Core
 */
class PyElseIf extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the else if-then body",
    ];

    private Expression|string $condition;

    /**
     * PyElseIf constructor.
     * @param Expression|string $condition
     */
    public function __construct(Expression|string $condition)
    {
        parent::__construct();

        $this->condition = $condition;
    }

    /**
     * @throws \Exception
     */
    public function dump(): void
    {
        $condition = Expression::string($this->condition);

        Buffer::untab();
        Buffer::put("elif {$condition}:");
        Buffer::tab();

        // then
        parent::dump();
    }
}