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

        "parameter" => \ItiCps\Code\Cpp\CppParameter::class,
        "try" => \ItiCps\Code\Cpp\CppTry::class,

        "c-file" => \ItiCps\Code\Cpp\CppFileBody::class,
    ];

    public function __construct()
    {
        Code::addLanguage("c++", $this->constructs, "c");
    }

}