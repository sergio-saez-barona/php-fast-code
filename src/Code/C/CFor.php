<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:59
 */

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
        $this->init = $init;
        $this->condition = $condition;
        $this->step = $step;
    }

    /**
     * @param mixed $init
     * @return CFor
     */
    public function setInit($init): CFor
    {
        $this->init = $init;

        return $this;
    }

    /**
     * @param mixed $condition
     * @return CFor
     */
    public function setCondition($condition): CFor
    {
        $this->condition = $condition;

        return $this;
    }

    /**
     * @param mixed $step
     * @return CFor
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

        Buffer::put("for ({$init}; {$condition}; {$step}) {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }

}
