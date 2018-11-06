<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:03
 */

namespace ItiCps\Support\Code\C;


class CIf extends CBlock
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

        $else = new CBlock();
        $elseHeader = new CBlock();
        $elseHeader->addUntab();
        $elseHeader->add("} else {");
        $elseHeader->addTab();
        $else->setHeader($elseHeader, true);

        $this->setPlace($else, "else");
    }

    public function dump()
    {
        $this->put("if ({$this->condition}) {");
        $this->tab();

        parent::dump();

        $this->getPlace("else")->dump();

        $this->untab();
        $this->put("}");
    }

}