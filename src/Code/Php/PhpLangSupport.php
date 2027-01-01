<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Php;


use Ssaezba\PhpFastCode\Facades\Code;

class PhpLangSupport
{
    private array $constructs = [
        "file" => \Ssaezba\PhpFastCode\Php\PhpFile::class,

        "function" => \Ssaezba\PhpFastCode\Php\PhpFunction::class,
        "parameter" => \Ssaezba\PhpFastCode\Php\PhpParameter::class,

        "for-each" => \Ssaezba\PhpFastCode\Php\PhpForEach::class,
        "try" => \Ssaezba\PhpFastCode\Php\PhpTry::class,
        "struct-decl" => \Ssaezba\PhpFastCode\Php\PhpStructDecl::class,
        "match" => \Ssaezba\PhpFastCode\Php\PhpMatch::class,
        "match-arm" => \Ssaezba\PhpFastCode\Php\PhpMatchArm::class,

        "class" => \Ssaezba\PhpFastCode\Php\PhpClass::class,
        "interface" => \Ssaezba\PhpFastCode\Php\PhpInterface::class,
        "trait" => \Ssaezba\PhpFastCode\Php\PhpTrait::class,
        "enum" => \Ssaezba\PhpFastCode\Php\PhpEnum::class,

        "const" => \Ssaezba\PhpFastCode\Php\PhpConst::class,
        "member" => \Ssaezba\PhpFastCode\Php\PhpMember::class,
        "method" => \Ssaezba\PhpFastCode\Php\PhpMethod::class,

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