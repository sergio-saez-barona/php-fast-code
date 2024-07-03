<?php

namespace ItiCps\Code\Php;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

/**
 * Class PhpForEach
 * @package ItiCps\Code\Core
 */
class PhpForEach extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string $arrayName;
    private Expression|string $elementName;

    /**
     * PhpForEach constructor.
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

        Buffer::put("foreach ({$arrayName} as {$elementName}) {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}
