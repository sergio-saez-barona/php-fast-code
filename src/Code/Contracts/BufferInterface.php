<?php

namespace ItiCps\Code\Contracts;

interface BufferInterface
{
    public function getTabSize(): int;

    public function setTabSize(int $tabSize);

    public function incColumn(int $inc = 1);

    public function decColumn(int $dec = 1);

    public function put(string $input, bool $newline = true);

    public function write(string $input, bool $newline = true);
}