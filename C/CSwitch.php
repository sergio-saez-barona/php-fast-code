<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 18:13
 */

namespace ItiCps\Support\Code\C;

use ItiCps\Support\Code\Node;
use ItiCps\Support\Code\FinalNode;

class CSwitch extends FinalNode
{
    private $expression;

    /**
     * CSwitch constructor.
     * @param $expression
     */
    public function __construct($expression)
    {
        parent::__construct();

        $this->expression = $expression;

        $defaultHeader = Node::create("block");
        $defaultHeader->addUntab();
        $defaultHeader->addString("default:");
        $defaultHeader->addTab();

        $default = Node::create("block");
        $default->setHeader($defaultHeader, true);

        $this->setPlace($default, "default");
    }

    protected function appendContents($node)
    {
        if (!$node instanceof CCase) {
            throw new \Exception("'Switch' nodes only accept 'Case' nodes");
        }

        return parent::appendContents($node);
    }


    public function dump()
    {
        $expression = ($this->expression instanceof Expression) ? $this->expression->toString() : $this->expression;

        $this->put("switch ({$expression}) {");
        $this->tab(2);

        parent::dump();

        $this->getPlace("default")->dump();

        $this->untab(2);
        $this->put("}");
    }

}