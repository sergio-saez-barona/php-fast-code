<?php

namespace ItiCps\Code\Python;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Code\Facades\Buffer;

/**
 * Class PyTry
 * @package ItiCps\Code\Core
 */
class PyTry extends TextBlock
{
    public static $sections = [
        "<default>" => "Adds stuff to the try body",
        "catch" => "Adds stuff to the catch body",
    ];

    private $catchCondition;

    /**
     * PyTry constructor.
     * @param $catchCondition
     * @throws \Exception
     */
    public function __construct($catchCondition = "")
    {
        parent::__construct();

        /** @var TextBlock $catch */
        $catch = CodeFactory::createTextBlock();

        /** @var TextBlock $catchHeader */
        $catchHeader = CodeFactory::createTextBlock();
        $catchHeader->addUntab();
        if ($catchCondition != "") {
            $condition = Expression::string($catchCondition);
            $catchHeader->addString("except {$condition}:");
        }
        else {
            $catchHeader->addString("except:");
        }
        $catchHeader->addTab();

        $catch->setHeader($catchHeader);

        $this->setPlace($catch, "catch");
    }

    /**
     * @throws \Exception
     */
    public function dump()
    {
        Buffer::put("try:");
        Buffer::tab();

        // try
        parent::dump();

        // catch
        $this->getPlace("catch")->dump();

        Buffer::untab();
    }
}