<?php

return [
    "factory" => [
        "file" => \ItiCps\Code\Plain\File::class,
        "directory" => \ItiCps\Code\Plain\Directory::class,

        "new-line" => \ItiCps\Code\Plain\NewLine::class,
        "tab" => \ItiCps\Code\Plain\Tab::class,
        "untab" => \ItiCps\Code\Plain\Untab::class,

        "block" => \ItiCps\Code\Node::class,
    ],
];