<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Python;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\CodeFactory;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Class PyTry
 * @package Ssaezba\PhpFastCode\Core
 */
class PyTry extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the try body",
        "catch" => "Adds stuff to the catch body",
    ];

    private Expression|string $catchCondition;

    /**
     * PyTry constructor.
     * @param Expression|string $catchCondition
     */
    public function __construct(Expression|string $catchCondition = "")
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

    public function dump(): void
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