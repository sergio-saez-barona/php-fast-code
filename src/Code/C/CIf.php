<?php

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Factory;
use ItiCps\Code\Facades\Buffer;

/**
 * Class CIf
 * @package ItiCps\Code\Core
 */
class CIf extends TextBlock
{
    private $condition;
    private $hasElse;

    /**
     * CIf constructor.
     * @param $condition
     * @throws \Exception
     */
    public function __construct($condition, $hasElse = false)
    {
        parent::__construct();

        $this->condition = $condition;
        $this->hasElse = $hasElse;

        if($this->hasElse) {
            /** @var TextBlock $else */
            $else = Factory::createTextBlock();

            /** @var TextBlock $elseHeader */
            $elseHeader = Factory::createTextBlock();
            $elseHeader->addUntab();
            $elseHeader->addString("} else {");
            $elseHeader->addTab();

            $else->setHeader($elseHeader, true);

            $this->setPlace($else, "else");
        }
    }

    /**
     * @param mixed $condition
     * @return CIf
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

        Buffer::put("if ({$condition}) {");
        Buffer::tab();

        // then
        parent::dump();

        // else, if any
        if($this->hasElse) {
            $this->getPlace("else")->dump();
        }

        Buffer::untab();
        Buffer::put("}");
    }

}