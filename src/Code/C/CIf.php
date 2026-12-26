<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\CodeFactory;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Class CIf
 * @package Ssaezba\PhpFastCode\Core
 */
class CIf extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the if-then body",
        "else" => "Adds stuff to the if-else body (optional)",
    ];

    private Expression|string $condition;

    /**
     * CIf constructor.
     * @param Expression|string $condition
     */
    public function __construct(Expression|string $condition)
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

    public function dump(): void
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