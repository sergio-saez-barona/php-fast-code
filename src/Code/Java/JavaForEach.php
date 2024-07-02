<?php

namespace ItiCps\Code\Java;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

/**
 * Class JavaForEach
 * @package ItiCps\Code\Core
 */
class JavaForEach extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string  $arrayName;
    private Expression|string  $elementType;
    private Expression|string  $elementName;

    /**
     * JavaForEach constructor.
     * @param Expression|string $arrayName
     * @param Expression|string $elementName
     * @param Expression|string $elementType
     */
    public function __construct(Expression|string $arrayName, Expression|string $elementName, Expression|string $elementType)
    {
        parent::__construct();

        $this->arrayName = $arrayName;
        $this->elementType = $elementType;
        $this->elementName = $elementName;
    }

    public function dump(): void
    {
        $arrayName = Expression::string($this->arrayName);
        $elementName = Expression::string($this->elementName);
        $elementType = Expression::string($this->elementType);

        Buffer::put("for ({$elementType} {$elementName} : {$arrayName}) {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}
