<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace ItiCps\Code\Php;


use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Core\NewLine;
use ItiCps\Code\Core\TextBlock;

class PhpTrait extends TextBlock
{
    private $name = "";
    /**
     * PhpTrait constructor.
     * @param string $name
     * @param string $superclass
     */
    public function __construct($name)
    {
        parent::__construct();

        $this->name = $name;

        $methods = $this->addTextBlock()->as("methods");
        $methods->addTextBlock()->as("public");
        $methods->addTextBlock()->as("protected");
        $methods->addTextBlock()->as("private");
    }

    public function dump()
    {
        Buffer::put("trait {$this->name}", false);
        Buffer::emptyline(); // newline after class declaration
        Buffer::put("{");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}