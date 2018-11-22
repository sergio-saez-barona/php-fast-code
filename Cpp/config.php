<?php

return [
    "extends" => "c",
    "factory" => [
        "node" => \ItiCps\Support\Code\Php\CppNode::class,
        "file" => \ItiCps\Support\Code\Php\CppFile::class,

        "class" => \ItiCps\Support\Code\Cpp\CppClass::class,
        "const" => \ItiCps\Support\Code\Cpp\CppConst::class,
        "member" => \ItiCps\Support\Code\Cpp\CppMember::class,
        "method" => \ItiCps\Support\Code\Cpp\CppMethod::class,

//    "function" => \ItiCps\Support\Code\C\CFunction::class,
        "parameter" => \ItiCps\Support\Code\Cpp\CppParameter::class,

    ],
];