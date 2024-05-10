<?php


namespace ItiCps\Code\C;


use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Utilities\Str;

class CFileBody extends CFile
{
    public static $sections = [
        "includes" => "Includes",
        "global-vars" => "Global Variables",
        "local-vars" => "Local Variables",
        "decls" => "Function Declarations",
        "defs" => "", // Without header
        "local-code" => "Local Functions",
        "global-code" => "Exported Functions",
    ];

    public function __construct(string $name, string $extension = "c", string $brief = "", bool $allowDate = true, bool $allowNote = true)
    {
        parent::__construct($name, $extension, $brief, $allowDate, $allowNote);
    }

    protected function addHeader()
    {
        parent::addHeader();

        $header = $this->getHeader();

        $str = strtoupper(str_replace(["-", ".", " "], "_", Str::separateCapsCase($this->getFilename())));
        $header->addText("#define {$str}");
        $header->addEmptyLine();
    }

}