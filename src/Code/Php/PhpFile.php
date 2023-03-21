<?php

namespace ItiCps\Code\Php;

use ItiCps\Code\C\CFile;

class PhpFile extends CFile
{
    private string $namespace = "";
    /** @var string[] */
    private array $uses = [];

    public function __construct(string $filename, string $namespace = "", string $brief = "", bool $allowDate = true, bool $allowNote = true)
    {
        $this->namespace = $namespace;

        parent::__construct($filename, "php", $brief, $allowDate, $allowNote);
    }

    /**
     * @param string $namespace
     * @return static
     */
    public function setNamespace(string $namespace): static
    {
        $this->namespace = $namespace;
        return $this;
    }

    /**
     * @param string $classname
     * @return static
     */
    public function addUse(string $classname): static
    {
        $this->uses[$classname] = $classname;
        return $this;
    }

    protected function addHeader()
    {
        parent::addHeader();

        $header = $this->getHeader();

        $header->prependText("<?php\n");

        if ($this->namespace != "") {
            $header->addText("namespace {$this->namespace};");
            $header->addNewLine();

            if (count($this->uses) > 0) {
                foreach ($this->uses as $use) {
                    $header->addText("use {$use};");
                }
                $header->addNewLine();
            }
        }
    }
}