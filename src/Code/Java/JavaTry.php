<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Java;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\CodeFactory;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Class JavaTry
 * @package Ssaezba\PhpFastCode\Core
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