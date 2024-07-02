<?php

namespace ItiCps\Code\Cpp;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

/**
 * Class CppForEach
 * @package ItiCps\Code\Core
 */
class CppForEach extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string $arrayName;
    private Expression|string $arrayType;
    private Expression|string $elementName;

    /**
     * CppForEach constructor.
     * @param Expression|string $arrayName
     * @param Expression|string $arrayType
     * @param Expression|string $elementName
     */
    public function __construct(Expression|string  $arrayName, Expression|string  $arrayType, Expression|string  $elementName)
    {
        parent::__construct();

        $this->arrayName = $arrayName;
        $this->arrayType = $arrayType;
        $this->elementName = $elementName;
    }

    public function dump(): void
    {
        $arrayName = Expression::string($this->arrayName);
        $arrayType = Expression::string($this->arrayType);
        $elementName = Expression::string($this->elementName);

        Buffer::put("for ({$arrayType} {$arrayName} : {$elementName}) {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}
