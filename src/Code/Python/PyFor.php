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
    public static $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private $arrayName;
    private $elementName;

    /**
     * PyFor constructor.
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

        Buffer::put("for {$elementName} in {$arrayName}:");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
    }
}
