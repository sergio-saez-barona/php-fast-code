<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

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