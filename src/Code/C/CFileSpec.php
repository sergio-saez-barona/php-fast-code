<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\AppSupport\Utilities\Str;

class CFileSpec extends CFile
{
    public static array $sections = [
        "includes" => "Includes",
        "defines" => "Defines",
        "macros" => "Macros",
        "types" => "Types",
        "decls" => "Function Declarations",
        "inlines" => "Inline Functions",
    ];

    /**
     * CFileSpec constructor.
     */
    public function __construct(string $name, string $extension = "h", string $brief = "", bool $allowDate = true, bool $allowNote = true)
    {
        parent::__construct($name, $extension, $brief, $allowDate, $allowNote);
    }

    protected function addHeader(): void
    {
        parent::addHeader();

        $header = $this->getHeader();

        $str = strtoupper(str_replace(["-", ".", " "], "_", Str::separateCapsCase($this->getFilename())));
        $header->addText("#ifndef {$str}");
        $header->addText("#define {$str}");
        $header->addEmptyLine();
    }

    protected function addFooter(): void
    {
        parent::addFooter();

        $footer = $this->getFooter();

        // Added in reverse order. It will be clear to create a TextBlock and prepend it
        $str = strtoupper(str_replace(["-", ".", " "], "_", Str::separateCapsCase($this->getFilename())));
        $footer->prependText("#endif /* {$str} */");
        $footer->prependEmptyLine();
    }
}