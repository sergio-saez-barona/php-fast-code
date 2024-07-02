<?php

namespace ItiCps\Code\Java;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Code\Facades\Buffer;

/**
 * Class JavaTry
 * @package ItiCps\Code\Core
 */
class JavaTry extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the try body",
        "catch" => "Adds stuff to the catch body",
    ];

    private Expression|string $catchCondition;

    /**
     * JavaTry constructor.
     * @param Expression|string $catchCondition
     */
    public function __construct(Expression|string $catchCondition)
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

    public function dump(): void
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