<?php

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Code\Facades\Buffer;

/**
 * Class CIf
 * @package ItiCps\Code\Core
 */
class CIf extends TextBlock
{
    public static $sections = [
        "<default>" => "Adds stuff to the if-then body",
        "else" => "Adds stuff to the if-else body (optional)",
    ];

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
            $else = CodeFactory::createTextBlock();

            /** @var TextBlock $elseHeader */
            $elseHeader = CodeFactory::createTextBlock();
            $elseHeader->addUntab();
            $elseHeader->addString("} else {");
            $elseHeader->addTab();

            $else->setHeader($elseHeader, true);

            $this->setPlace($else, "else");
        }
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