<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\AppSupport\Utilities\Str;

class CFileBody extends CFile
{
    public static array $sections = [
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

    protected function addHeader(): void
    {
        parent::addHeader();

        $header = $this->getHeader();

        $str = strtoupper(str_replace(["-", ".", " "], "_", Str::separateCapsCase($this->getFilename())));
        $header->addText("#define {$str}");
        $header->addEmptyLine();
    }

}