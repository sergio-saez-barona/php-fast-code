<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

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
