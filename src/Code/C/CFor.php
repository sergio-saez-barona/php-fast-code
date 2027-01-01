<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Class CFor
 * @package Ssaezba\PhpFastCode\Core
 */
class CFor extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string $init;
    private Expression|string $condition;
    private Expression|string $step;

    /**
     * CFor constructor.
     * @param Expression|string $init
     * @param Expression|string $condition
     * @param Expression|string $step
     */
    public function __construct(Expression|string $init, Expression|string $condition, Expression|string $step)
    {
        parent::__construct();

        $this->init = $init;
        $this->condition = $condition;
        $this->step = $step;
    }

    public function dump(): void
    {
        $init = Expression::string($this->init);
        $condition = Expression::string($this->condition);
        $step = Expression::string($this->step);

        Buffer::put("for ({$init}; {$condition}; {$step}) {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }

}
