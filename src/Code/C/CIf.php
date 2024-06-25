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

    /**
     * CIf constructor.
     * @param $condition
     * @throws \Exception
     */
    public function __construct($condition)
    {
        parent::__construct();

        $this->condition = $condition;

        $this->setPlace($this, "then");

        /** @var TextBlock $elseIf */
        $elseIf = CodeFactory::createTextBlock();
        $this->setPlace($elseIf, "else-if");

        /** @var TextBlock $elseHeader */
        $elseHeader = CodeFactory::createTextBlock();
        $elseHeader->addUntab();
        $elseHeader->addString("} else {");
        $elseHeader->addTab();

        /** @var TextBlock $else */
        $else = CodeFactory::createTextBlock();
        $else->setHeader($elseHeader);
        $else->setConditionalHeader(true);

        $this->setPlace($else, "else");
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

        // else if, if any
        $this->getPlace("else-if")->dump();

        // else, if any
        $this->getPlace("else")->dump();

        Buffer::untab();
        Buffer::put("}");
    }

}