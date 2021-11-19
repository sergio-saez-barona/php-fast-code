<?php

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class TSForEach extends TextBlock
{
    public static $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private $arrayName;
    private $elementName;
    private $elementType;

    /**
     * TSForEach constructor.
     * @param $arrayName
     * @param $elementName
     * @param $elementType
     */
    public function __construct($arrayName, $elementName, $elementType)
    {
        parent::__construct();

        $this->arrayName = $arrayName;
        $this->elementName = $elementName;
        $this->elementType = $elementType;
    }

    public function dump()
    {
        $arrayName = Expression::string($this->arrayName);
        $elementName = Expression::string($this->elementName);
        $elementType = Expression::string($this->elementType);

        Buffer::put("{$arrayName}.forEach(({$elementName}: {$elementType}) => {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("});");
    }
}
