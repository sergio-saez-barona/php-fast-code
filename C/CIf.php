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

    public function dump()
    {
        $condition = ($this->condition instanceof Expression) ? $this->condition->toString() : $this->condition;

        $this->put("if ({$condition}) {");
        $this->tab();

        parent::dump();

        $this->getPlace("else")->dump();

        $this->untab();
        $this->put("}");
    }

}