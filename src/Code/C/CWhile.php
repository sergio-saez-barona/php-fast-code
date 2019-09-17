<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:52
 */

namespace ItiCps\Support\Code\C;

use ItiCps\Support\Code\Expression;
use ItiCps\Support\Code\Node;

class CWhile extends Node
{
    private $condition;

    /**
     * CWhile constructor.
     * @param $condition
     */
    public function __construct($condition)
    {
        parent::__construct();

        $this->condition = $condition;
    }

    /**
     * @param null $condition
     */
    public function setCondition($condition): CWhile
    {
        $this->condition = $condition;

        return $this;
    }

    public function dump()
    {
        $condition = Expression::string($this->condition);

        $this->put("while ({$condition}) {");
        $this->tab();

        parent::dump();

        $this->untab();
        $this->put("}");
    }

}