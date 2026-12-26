<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class AdaIf extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the if-then body",
        "else" => "Adds stuff to the if-else body (optional)",
    ];

    private Expression|string $condition;

    public function __construct(Expression|string $condition)
    {
        parent::__construct();

        $this->condition = $condition;

        $this->setPlace($this, "then");

        /** @var TextBlock $elsifBlock */
        $elsifBlock = CodeFactory::createTextBlock();
        $this->setPlace($elsifBlock, "elsif");

        /** @var TextBlock $elseHeader */
        $elseHeader = CodeFactory::createTextBlock();
        $elseHeader->addUntab();
        $elseHeader->addString("else");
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

        Buffer::put("if {$condition} then");
        Buffer::tab();

        // then
        parent::dump();

        // elsif, if any
        $this->getPlace("elsif")->dump();

        // else, if any
        $this->getPlace("else")->dump();

        Buffer::untab();
        Buffer::put("end if;");
    }
}
