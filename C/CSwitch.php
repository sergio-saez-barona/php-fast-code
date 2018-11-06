<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 18:13
 */

namespace ItiCps\Support\Code\C;


class CSwitch extends CBlock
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

        $default = new CBlock();
        $defaultHeader = new CBlock();
        $defaultHeader->addUntab()->add("default:")->addTab();
        $default->setHeader($defaultHeader, true);

        $this->setPlace($default, "default");
    }

    public function add($block)
    {
        if (! $block instanceof CCase) {
            throw new \Exception("'Switch' blocks only accept 'Case' blocks");
        }

        return parent::add($block);
    }


    public function dump()
    {
        $this->put("switch ({$this->expression}) {");
        $this->tab(2);

        parent::dump();

        $this->getPlace("default")->dump();

        $this->untab(2);
        $this->put("}");
    }

}