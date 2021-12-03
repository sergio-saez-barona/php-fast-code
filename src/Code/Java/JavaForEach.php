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
    public static $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private $arrayName;
    private $elementType;
    private $elementName;

    /**
     * JavaForEach constructor.
     * @param $arrayName
     * @param $arrayType
     * @param $elementName
     */
    public function __construct($arrayName, $elementName, $elementType)
    {
        parent::__construct();

        $this->arrayName = $arrayName;
        $this->elementType = $elementType;
        $this->elementName = $elementName;
    }

    public function dump()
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
