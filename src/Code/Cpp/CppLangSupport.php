<?php
/*
 * php-fast-code
 * @file: CppLangSupport.php
 * @author: ssaez
 */

namespace ItiCps\Code\Cpp;


use ItiCps\Code\Facades\Code;

class CppLangSupport
{
    private array $constructs = [
        "for-each" => \ItiCps\Code\Cpp\CppForEach::class,

        "class" => \ItiCps\Code\Cpp\CppClass::class,
        "enum-class" => \ItiCps\Code\Cpp\CppEnumClass::class,
        "method" => \ItiCps\Code\Cpp\CppMethod::class,
        "member" => \ItiCps\Code\Cpp\CppMember::class,
        "include" => \ItiCps\Code\Cpp\CppInclude::class,
        "namespace" => \ItiCps\Code\Cpp\CppNamespace::class,

        "try" => \ItiCps\Code\Cpp\CppTry::class,

        "cfile" => \ItiCps\Code\C\CFileBody::class,
        "hfile" => \ItiCps\Code\C\CFileSpec::class,
    ];

    public function __construct()
    {
        Code::addLanguage("c++", $this->constructs, "c");
    }

}