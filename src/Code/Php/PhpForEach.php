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
    public static $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private $arrayName;
    private $elementName;

    /**
     * PhpForEach constructor.
     * @param $arrayName
     * @param $elementName
     */
    public function __construct($arrayName, $elementName)
    {
        parent::__construct();

        $this->arrayName = $arrayName;
        $this->elementName = $elementName;
    }

    public function dump()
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
