<?php

namespace ItiCps\Code\Php;

use ItiCps\Code\C\CFile;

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

    protected function addHeader()
    {
        $this->addText("<?php");

        parent::addHeader(); // C style comment header

        if ($this->namespace != "") {
            $this->addText("namespace {$this->namespace};");
            $this->addNewLine();
        }
    }


}