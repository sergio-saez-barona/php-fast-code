<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Unconditional loop (equivalent to C's while(true))
 * Use "exit when <condition>;" sentences inside to break out.
 */
class AdaLoop extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    public function __construct()
    {
        parent::__construct();
    }

    public function dump(): void
    {
        Buffer::put("loop");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("end loop;");
    }
}
