<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:03
 */

namespace ItiCps\Support\Code\C;

use ItiCps\Support\Code\Expression;
use ItiCps\Support\Code\Node;

class CIf extends Node
{
    private $condition;

    /**
     * CIf constructor.
     * @param $condition
     */
    public function __construct($condition)
    {
        parent::__construct();

        $this->condition = $condition;

        $else = Node::create("block");

        $elseHeader = Node::create("block");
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