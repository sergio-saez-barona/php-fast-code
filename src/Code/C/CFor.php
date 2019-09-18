<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:59
 */

namespace ItiCps\Code\C;

use ItiCps\Code\Expression;
use ItiCps\Code\Node;

/**
 * Class CFor
 * @package ItiCps\Code\C
 */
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

    /**
     * @param null $init
     */
    public function setInit($init): CFor
    {
        $this->init = $init;

        return $this;
    }

    /**
     * @param mixed $condition
     */
    public function setCondition($condition): CFor
    {
        $this->condition = $condition;

        return $this;
    }

    /**
     * @param mixed $step
     */
    public function setStep($step): CFor
    {
        $this->step = $step;

        return $this;
    }

    public function dump()
    {
        $init = Expression::string($this->init);
        $condition = Expression::string($this->condition);
        $step = Expression::string($this->step);

        $this->put("for ({$init}; {$condition}; {$step}) {");
        $this->tab();

        parent::dump();

        $this->untab();
        $this->put("}");
    }

}
