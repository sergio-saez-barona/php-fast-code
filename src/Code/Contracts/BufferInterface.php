<?php

namespace Ssaezba\PhpFastCode\Contracts;

interface BufferInterface
{
    public function getTabSize(): int;

    public function setTabSize(int $tabSize);

    public function tab(int $inc = 1);

    public function untab(int $dec = 1);

    public function put(string $input, bool $newline = true);

    public function write(string $input, bool $newline = true);

    public function emptyline();
}