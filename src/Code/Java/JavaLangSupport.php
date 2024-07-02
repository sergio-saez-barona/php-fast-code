<?php
/*
 * php-fast-code
 * @file: JavaLangSupport.php
 * @author: ssaez
 */

namespace ItiCps\Code\Java;


use ItiCps\Code\Facades\Code;

class JavaLangSupport
{
    private array $constructs = [
        "file" => \ItiCps\Code\Java\JavaFile::class,

        "for-each" => \ItiCps\Code\Java\JavaForEach::class,

        "class" => \ItiCps\Code\Java\JavaClass::class,
        "interface" => \ItiCps\Code\Java\JavaInterface::class,
        "enum" => \ItiCps\Code\Java\JavaEnum::class,

        "dictionary" => \ItiCps\Code\Java\JavaDictionary::class,
        "function" => \ItiCps\Code\Java\JavaFunction::class,
        "try" => \ItiCps\Code\Java\JavaTry::class,

        "c-file" => false, // Discard c-file construct from C Language
        "h-file" => false, // Discard h-file construct from C Language
    ];

    public function __construct()
    {
        Code::addLanguage("java", $this->constructs, "c");
    }

}