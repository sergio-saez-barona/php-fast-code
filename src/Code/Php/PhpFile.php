<?php

namespace ItiCps\Code\Php;

use ItiCps\Code\C\CFile;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Factory;

class PhpFile extends CFile
{
    /**
     * @var string
     */
    private $namespace;

    public function __construct(string $filename, string $namespace = "")
    {
        parent::__construct($filename, "php");

        $this->namespace = $namespace;
    }

    protected function getHeaderNode() : TextBlock
    {
        $header = parent::getHeaderNode();

        $text = Factory::createTextBlock();
        $text->addText("<?php");
        $text->add($header);

        if ($this->namespace != "") {
            $text->addText("namespace {$this->namespace};");
            $text->addNewLine();
        }

        return $text;
    }


}