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
    private array $constructs = [
        "file" => \ItiCps\Code\Php\PhpFile::class,

        "function" => \ItiCps\Code\Php\PhpFunction::class,
        "parameter" => \ItiCps\Code\Php\PhpParameter::class,

        "for-each" => \ItiCps\Code\Php\PhpForEach::class,
        "try" => \ItiCps\Code\Php\PhpTry::class,
        "struct-decl" => \ItiCps\Code\Php\PhpStructDecl::class,
        "match" => \ItiCps\Code\Php\PhpMatch::class,
        "match-arm" => \ItiCps\Code\Php\PhpMatchArm::class,

        "class" => \ItiCps\Code\Php\PhpClass::class,
        "interface" => \ItiCps\Code\Php\PhpInterface::class,
        "trait" => \ItiCps\Code\Php\PhpTrait::class,
        "enum" => \ItiCps\Code\Php\PhpEnum::class,

        "const" => \ItiCps\Code\Php\PhpConst::class,
        "member" => \ItiCps\Code\Php\PhpMember::class,
        "method" => \ItiCps\Code\Php\PhpMethod::class,

        "cfile" => false, // Discard c-file construct from C Language
        "hfile" => false, // Discard h-file construct from C Language
        "typedef" => false, // Discard typedef construct from C Language
        "include" => false, // Discard include construct from C Language
    ];

    public function __construct()
    {
        Code::addLanguage("php", $this->constructs, "c");
    }
}