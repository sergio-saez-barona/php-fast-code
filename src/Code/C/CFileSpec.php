<?php


namespace ItiCps\Code\C;


use ItiCps\Code\Facades\Factory;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\File;
use ItiCps\Support\Facades\Config;

class CFileSpec extends CFile
{
    protected $sections = [
        "includes" => "Includes",
        "defines" => "Defines",
        "macros" => "Macros",
        "types" => "Types",
        "inlines" => "Inline Functions",
    ];

    /**
     * CFileSpec constructor.
     */
    public function __construct(string $name)
    {
        parent::__construct($name, "h");
    }


    protected function addHeader()
    {
        parent::addHeader();

        $str = strtoupper(str_replace(["-", "."], "_", $this->getFilename()));
        $this->addString("#ifndef {$str}");
        $this->addString("#define {$str}");
    }

    protected function addFooter()
    {
        $this->addString("#endif");

        parent::addFooter();
    }


}