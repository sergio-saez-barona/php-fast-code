<?php

namespace ItiCps\Code\C;

use ItiCps\Code\Facades\Buffer;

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

    protected function preDump()
    {
        parent::preDump();

        $str = strtoupper(str_replace(["-", "."], "_", $this->getFilename()));
        Buffer::put("#ifndef {$str}");
        Buffer::put("#define {$str}");
        Buffer::emptyline();
    }

    protected function postDump()
    {
        Buffer::emptyline();
        Buffer::put("#endif");

        parent::postDump();
    }

}