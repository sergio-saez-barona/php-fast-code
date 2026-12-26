<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Java;


use Ssaezba\PhpFastCode\Facades\Code;

class JavaLangSupport
{
    private array $constructs = [
        "file" => \Ssaezba\PhpFastCode\Java\JavaFile::class,

        "for-each" => \Ssaezba\PhpFastCode\Java\JavaForEach::class,

        "class" => \Ssaezba\PhpFastCode\Java\JavaClass::class,
        "interface" => \Ssaezba\PhpFastCode\Java\JavaInterface::class,
        "enum" => \Ssaezba\PhpFastCode\Java\JavaEnum::class,

        "dictionary" => \Ssaezba\PhpFastCode\Java\JavaDictionary::class,
        "function" => \Ssaezba\PhpFastCode\Java\JavaFunction::class,
        "try" => \Ssaezba\PhpFastCode\Java\JavaTry::class,

        "cfile" => false, // Discard c-file construct from C Language
        "hfile" => false, // Discard h-file construct from C Language
    ];

    public function __construct()
    {
        Code::addLanguage("java", $this->constructs, "c");
    }

}