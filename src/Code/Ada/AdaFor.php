<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

class AdaFor extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private string $variable;
    private Expression|string $range;
    private bool $reverse;

    /**
     * @param string $variable Loop variable name
     * @param Expression|string $range Range expression (e.g. "1 .. 10", "My_Array'Range")
     * @param bool $reverse If true, iterates in reverse
     */
    public function __construct(string $variable, Expression|string $range, bool $reverse = false)
    {
        parent::__construct();

        $this->variable = $variable;
        $this->range = $range;
        $this->reverse = $reverse;
    }

    public function dump(): void
    {
        $range = Expression::string($this->range);
        $reverseStr = $this->reverse ? "reverse " : "";

        Buffer::put("for {$this->variable} in {$reverseStr}{$range} loop");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("end loop;");
    }
}
