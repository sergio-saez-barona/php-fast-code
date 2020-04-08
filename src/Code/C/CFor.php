<?php

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

/**
 * Class CFor
 * @package ItiCps\Code\Core
 */
class CFor extends TextBlock
{
    public static $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private $init;
    private $condition;
    private $step;

    /**
     * CFor constructor.
     * @param $init
     * @param $condition
     * @param $step
     */
    public function __construct($init, $condition, $step)
    {
        parent::__construct();

        $this->init = $init;
        $this->condition = $condition;
        $this->step = $step;
    }

    public function dump()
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
