<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:59
 */

namespace ItiCps\Support\Code\C;

use ItiCps\Support\Code\Expression;
use ItiCps\Support\Code\Node;

class CFor extends Node
{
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
        $this->put("for ({$this->init}; {$this->condition}; {$this->step}) {");
        $this->tab();

        parent::dump();

        $this->untab();
        $this->put("}");
    }

}
