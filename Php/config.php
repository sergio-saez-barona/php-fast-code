<?php

return [
    "extends" => "c",
    "factory" => [
        "node" => \ItiCps\Support\Code\Php\PhpNode::class,
        "file" => \ItiCps\Support\Code\Php\PhpFile::class,

        "function" => \ItiCps\Support\Code\Php\PhpFunction::class,
        "parameter" => \ItiCps\Support\Code\Php\PhpParameter::class,

        "class" => \ItiCps\Support\Code\Php\PhpClass::class,
        "const" => \ItiCps\Support\Code\Php\PhpConst::class,
        "member" => \ItiCps\Support\Code\Php\PhpMember::class,
        "method" => \ItiCps\Support\Code\Php\PhpMethod::class,

    ],
];