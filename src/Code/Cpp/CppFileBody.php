<?php


namespace ItiCps\Code\Cpp;


use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\C\CFile;

class CppFileBody extends CFile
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

    public function __construct(string $name, string $extension = "c", string $brief = "")
    {
        parent::__construct($name, $extension, $brief);
    }
}