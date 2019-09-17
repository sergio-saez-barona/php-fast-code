<?php

return [
    "factory" => [
        "file" => \ItiCps\Support\Code\Plain\File::class,
        "directory" => \ItiCps\Support\Code\Plain\Directory::class,

        "new-line" => \ItiCps\Support\Code\Plain\NewLine::class,
        "tab" => \ItiCps\Support\Code\Plain\Tab::class,
        "untab" => \ItiCps\Support\Code\Plain\Untab::class,

        "block" => \ItiCps\Support\Code\Node::class,
    ],
];