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
    public static $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private $arrayName;
    private $arrayType;
    private $elementName;

    /**
     * CppForEach constructor.
     * @param $arrayName
     * @param $arrayType
     * @param $elementName
     */
    public function __construct($arrayName, $arrayType, $elementName)
    {
        parent::__construct();

        $this->arrayName = $arrayName;
        $this->arrayType = $arrayType;
        $this->elementName = $elementName;
    }

    public function dump()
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
