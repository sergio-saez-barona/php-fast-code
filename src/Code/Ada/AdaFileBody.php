<?php

namespace Ssaezba\PhpFastCode\Ada;

/**
 * Ada body file (.adb)
 */
class AdaFileBody extends AdaFile
{
    public static array $sections = [
        "withs" => "Context Clauses",
        "types" => "Types",
        "decls" => "Subprogram Declarations",
        "defs" => "",
        "code" => "Subprogram Implementations",
    ];

    public function __construct(string $name, string $brief = "", bool $allowDate = true, bool $allowNote = true)
    {
        parent::__construct($name, "adb", $brief, $allowDate, $allowNote);
    }
}
