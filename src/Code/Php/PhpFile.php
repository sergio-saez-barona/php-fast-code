<?php

namespace ItiCps\Code\Php;

use ItiCps\Code\C\CFile;

class PhpFile extends CFile
{
    /**
     * @var string
     */
    private $namespace;

    public function __construct(string $filename, string $namespace = "", string $brief = "", bool $allowDate = true, bool $allowNote = true)
    {
        $this->namespace = $namespace;

        parent::__construct($filename, "php", $brief, $allowDate, $allowNote);
    }

    protected function addHeader()
    {
        parent::addHeader();

        $header = $this->getHeader();

        $header->prependText("<?php\n");

        if ($this->namespace != "") {
            $header->addText("namespace {$this->namespace};");
            $header->addNewLine();
        }
    }
}