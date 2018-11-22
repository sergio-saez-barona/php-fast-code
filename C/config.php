<?php

return [
    "extends" => "plain",
    "factory" => [
        "line-comment" => \ItiCps\Support\Code\C\CCommentLine::class,
        "line-sep-comment" => \ItiCps\Support\Code\C\CCommentLineSeparator::class,
        "node-comment" => \ItiCps\Support\Code\C\CCommentNode::class,

        "if" => \ItiCps\Support\Code\C\CIf::class,
        "swicth" => \ItiCps\Support\Code\C\CSwitch::class,
        "case" => \ItiCps\Support\Code\C\CCase::class,
        "while" => \ItiCps\Support\Code\C\CWhile::class,
        "do" => \ItiCps\Support\Code\C\CDo::class,
        "for" => \ItiCps\Support\Code\C\CFor::class,

        "var-decl" => \ItiCps\Support\Code\C\CVarDecl::class,
        "lvalue" => \ItiCps\Support\Code\C\CLValue::class,
        "sentence" => \ItiCps\Support\Code\C\CSentence::class,

        "function" => \ItiCps\Support\Code\C\CFunction::class,
        "parameter" => \ItiCps\Support\Code\C\CParameter::class,

    ],
];