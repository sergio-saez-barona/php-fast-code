<?php

namespace ItiCps\Code\Php;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Code\Facades\Buffer;

/**
 * Class PhpTry
 * @package ItiCps\Code\Core
 */
class PhpTry extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the try body",
        "catch" => "Adds stuff to the catch body",
    ];

    /**
     * PhpTry constructor.
     * @param string|Expression $catchCondition
     * @throws \Exception
     */
    public function __construct(string|Expression $catchCondition)
    {
        parent::__construct();

        /** @var TextBlock $catch */
        $catch = CodeFactory::createTextBlock();

        /** @var TextBlock $catchHeader */
        $condition = Expression::string($catchCondition);
        $catchHeader = CodeFactory::createTextBlock();
        $catchHeader->addUntab();
        $catchHeader->addString("} catch ({$condition}) {");
        $catchHeader->addTab();

        $catch->setHeader($catchHeader);

        $this->setPlace($catch, "catch");
    }

    /**
     * @throws \Exception
     */
    public function dump()
    {
        Buffer::put("try {");
        Buffer::tab();

        // try
        parent::dump();

        // catch
        $this->getPlace("catch")->dump();

        Buffer::untab();
        Buffer::put("}");
    }
}