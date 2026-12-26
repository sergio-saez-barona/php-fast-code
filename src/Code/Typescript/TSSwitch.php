<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;


class TSSwitch extends TextBlock
{
    public static array $sections = [
        "default" => "Default case (optional)"
    ];

    private Expression|string $expression;

    /**
     * TSSwitch constructor.
     * @param Expression|string $expression
     */
    public function __construct(Expression|string $expression)
    {
        parent::__construct();

        $this->allow(TSCase::class);

        $this->expression = $expression;

        /** @var TextBlock $defaultHeader */
        $defaultHeader = CodeFactory::createTextBlock();
        $defaultHeader->addUntab();
        $defaultHeader->addString("default:");
        $defaultHeader->addTab();

        /** @var TextBlock $default */
        $default = CodeFactory::createTextBlock();
        $default->setHeader($defaultHeader);
        $default->setConditionalHeader(true);

        $this->setPlace($default, "default");
    }

    /**
     * @param Expression|string  $expression
     * @return TSSwitch
     */
    public function setExpression(Expression|string $expression): static
    {
        $this->expression = $expression;

        return $this;
    }

    public function dump(): void
    {
        $expression = Expression::string($this->expression);

        Buffer::put("switch ({$expression}) {");
        Buffer::tab(2);

        parent::dump();

        $this->getPlace("default")->dump();

        Buffer::untab(2);
        Buffer::put("}");
    }
}