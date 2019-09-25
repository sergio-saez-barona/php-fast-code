<?php


namespace ItiCps\Code\C;


class CFileBody extends CFile
{
    protected $sections = [
        "includes" => "Includes",
        "global-vars" => "Global Variables",
        "local-vars" => "Local Variables",
        "defs" => "", // Without header
        "local-code" => "Local Functions",
        "global-code" => "Exported Functions",
    ];

    public function __construct(string $name)
    {
        parent::__construct($name, "c");
    }

    protected function addHeader()
    {
        parent::addHeader();

        $str = strtoupper(str_replace(["-", "."], "_", $this->getFilename()));
        $this->addString("#define {$str}");

        $this->addNewLine();
    }


}