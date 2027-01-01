<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Python;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Class CElseIf
 * @package Ssaezba\PhpFastCode\Core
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