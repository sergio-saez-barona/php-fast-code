<?php


namespace ItiCps\Code\C;


use ItiCps\Code\Facades\Factory;
use ItiCps\Code\Facades\Buffer;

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

    protected function dumpPrefix()
    {
        parent::dumpPrefix();

        $str = strtoupper(str_replace(["-", "."], "_", $this->getFilename()));
        Buffer::put("#define {$str}");
        Buffer::emptyline();
    }

}