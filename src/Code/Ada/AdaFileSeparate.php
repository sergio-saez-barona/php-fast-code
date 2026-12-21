<?php

namespace Ssaezba\PhpFastCode\Ada;

/**
 * Ada body file (.adb)
 */
class AdaFileSeparate extends AdaFile
{
    public static array $sections = [
        "code" => "",
    ];

    public function __construct(string $name, string $brief = "", bool $allowDate = true, bool $allowNote = true)
    {
        parent::__construct($name, "ada", $brief, $allowDate, $allowNote);
        $this->unsetHeader();
    }
}
