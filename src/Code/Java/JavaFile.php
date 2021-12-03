<?php

namespace ItiCps\Code\Java;

use ItiCps\Code\C\CFile;

class JavaFile extends CFile
{
    /**
     * @var string
     */
    private $namespace;

    public function __construct(string $filename, string $namespace = "", string $brief = "", bool $allowDate = true, bool $allowNote = true)
    {
        $this->namespace = $namespace;

        parent::__construct($filename, "java", $brief, $allowDate, $allowNote);
    }

    protected function addHeader()
    {
        parent::addHeader();

        $header = $this->getHeader();

        if ($this->namespace != "") {
            $header->addText("package {$this->namespace};");
            $header->addNewLine();
        }
    }

}