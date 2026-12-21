<?php

namespace Ssaezba\PhpFastCode\Ada;

/**
 * Ada specification file (.ads)
 */
class AdaFileSpec extends AdaFile
{
    public static array $sections = [
        "withs" => "Context Clauses",
        "types" => "Types",
        "decls" => "Subprogram Declarations",
    ];

    public function __construct(string $name, string $brief = "", bool $allowDate = true, bool $allowNote = true)
    {
        parent::__construct($name, "ads", $brief, $allowDate, $allowNote);
    }
}
