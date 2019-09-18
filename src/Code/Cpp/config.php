<?php

return [
    "extends" => "c",
    "factory" => [
        "node" => \ItiCps\Code\Cpp\CppNode::class,
        "file" => \ItiCps\Code\Cpp\CppFile::class,

        "class" => \ItiCps\Code\Cpp\CppClass::class,
        "const" => \ItiCps\Code\Cpp\CppConst::class,
        "member" => \ItiCps\Code\Cpp\CppMember::class,
        "method" => \ItiCps\Code\Cpp\CppMethod::class,

//    "function" => \ItiCps\Code\C\CFunction::class,
        "parameter" => \ItiCps\Code\Cpp\CppParameter::class,

    ],
];