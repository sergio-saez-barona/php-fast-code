<?php

namespace ItiCps\Code\Python;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

/**
 * Class PyFor
 * @package ItiCps\Code\Core
 */
class PyFor extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string $arrayName;
    private Expression|string $elementName;

    /**
     * PyFor constructor.
     * @param Expression|string $arrayName
     * @param Expression|string $elementName
     */
    public function __construct(Expression|string $arrayName, Expression|string $elementName)
    {
        parent::__construct();

        $this->arrayName = $arrayName;
        $this->elementName = $elementName;
    }

    public function dump(): void
    {
        $arrayName = Expression::string($this->arrayName);
        $elementName = Expression::string($this->elementName);

        Buffer::put("for {$elementName} in {$arrayName}:");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
    }
}
