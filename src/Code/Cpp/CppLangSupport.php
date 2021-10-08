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
    private $constructs = [
        "for-each" => \ItiCps\Code\Cpp\CppForEach::class,

        "class" => \ItiCps\Code\Cpp\CppClass::class,
        "enum-class" => \ItiCps\Code\Cpp\CppEnumClass::class,
        "const" => \ItiCps\Code\Cpp\CppConst::class,
        "member" => \ItiCps\Code\Cpp\CppMember::class,
        "method" => \ItiCps\Code\Cpp\CppMethod::class,
        "namespace" => \ItiCps\Code\Cpp\CppNamespace::class,

        "parameter" => \ItiCps\Code\Cpp\CppParameter::class,
        "try" => \ItiCps\Code\Cpp\CppTry::class,

        "h-file" => \ItiCps\Code\C\CFileSpec::class,
    ];

    public function __construct()
    {
        Code::addLanguage("c++", $this->constructs, "c");
    }

}