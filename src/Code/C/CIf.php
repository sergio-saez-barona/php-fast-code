<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:03
 */

namespace ItiCps\Code\C;

use ItiCps\Code\Expression;
use ItiCps\Code\Node;
use ItiCps\Code\Facades\Factory;

class CIf extends Node
{
    private $condition;

    /**
     * CIf constructor.
     * @param $condition
     * @throws \Exception
     */
    public function __construct($condition)
    {
        parent::__construct();

        $this->condition = $condition;

        /** @var Node $else */
        $else = Factory::create("block");

        $elseHeader = Factory::create("block");
        $elseHeader->addUntab();
        $elseHeader->addString("} else {");
        $elseHeader->addTab();

        $else->setHeader($elseHeader, true);

        $this->setPlace($else, "else");
    }

    /**
     * @param null $condition
     */
    public function setCondition($condition): CIf
    {
        $this->condition = $condition;

        return $this;
    }

    /**
     * @throws \Exception
     */
    public function dump()
    {
        $condition = Expression::string($this->condition);

        $this->put("if ({$condition}) {");
        $this->tab();

        // then
        parent::dump();

        // else, if any
        $this->getPlace("else")->dump();

        $this->untab();
        $this->put("}");
    }

}