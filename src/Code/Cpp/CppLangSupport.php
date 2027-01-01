<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cpp;


use Ssaezba\PhpFastCode\Facades\Code;

class CppLangSupport
{
    private array $constructs = [
        "for-each" => \Ssaezba\PhpFastCode\Cpp\CppForEach::class,

        "class" => \Ssaezba\PhpFastCode\Cpp\CppClass::class,
        "enum-class" => \Ssaezba\PhpFastCode\Cpp\CppEnumClass::class,
        "method" => \Ssaezba\PhpFastCode\Cpp\CppMethod::class,
        "member" => \Ssaezba\PhpFastCode\Cpp\CppMember::class,
        "include" => \Ssaezba\PhpFastCode\Cpp\CppInclude::class,
        "namespace" => \Ssaezba\PhpFastCode\Cpp\CppNamespace::class,

        "try" => \Ssaezba\PhpFastCode\Cpp\CppTry::class,

        "cfile" => \Ssaezba\PhpFastCode\C\CFileBody::class,
        "hfile" => \Ssaezba\PhpFastCode\C\CFileSpec::class,
    ];

    public function __construct()
    {
        Code::addLanguage("c++", $this->constructs, "c");
    }

}