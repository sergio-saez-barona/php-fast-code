<?php
/*
 * php-fast-code
 * @file: PhpLangSupport.php
 * @author: ssaez
 */

namespace ItiCps\Code\Php;


use ItiCps\Code\Facades\Code;

class PhpLangSupport
{
    private $constructs = [
        "file" => \ItiCps\Code\Php\PhpFile::class,

        "function" => \ItiCps\Code\Php\PhpFunction::class,
        "parameter" => \ItiCps\Code\Php\PhpParameter::class,

        "class" => \ItiCps\Code\Php\PhpClass::class,
        "const" => \ItiCps\Code\Php\PhpConst::class,
        "member" => \ItiCps\Code\Php\PhpMember::class,
        "method" => \ItiCps\Code\Php\PhpMethod::class,

        "c-file" => false, // Discard c-file construct from C Language
        "h-file" => false, // Discard h-file construct from C Language
    ];

    public function __construct()
    {
        Code::addLanguage("php", $this->constructs, "c");
    }

}