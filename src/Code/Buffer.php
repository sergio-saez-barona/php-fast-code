<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode;


use Ssaezba\PhpFastCode\Contracts\BufferInterface;

class Buffer implements BufferInterface
{
    private int $tabSize = 4;
    private int $column = 0;
    private bool $lastNewline = true;

    public function getTabSize(): int
    {
        return $this->tabSize;
    }

    public function setTabSize(int $tabSize): void
    {
        $this->tabSize = $tabSize;
    }

    public function getTab(): string {
        return str_repeat(" ", $this->tabSize);
    }

    public function tab(int $inc = 1): void
    {
        $this->column += $inc;
    }

    public function untab(int $dec = 1): void
    {
        $this->column -= $dec;

        if ($this->column < 0) {
            $this->column = 0;
        }
    }

    protected function indent($str, $column): string
    {
        $tab = str_repeat(" ", $this->tabSize * $column);
        $str = $tab . str_replace("\n", "\n$tab", $str);

        return $str;
    }

    /**
     * Writes indent text
     *
     * @param string $input
     * @param bool $newline
     */
    public function put(string $input, bool $newline = true): void
    {
        if ($this->lastNewline) {
            $input = $this->indent($input, $this->column);
        }
        $this->write($input, $newline);
    }

    /**
     * Writes raw text
     * @param string $input
     * @param bool $newline
     */
    public function write(string $input, bool $newline = true): void
    {
        echo (($newline) ? rtrim($input) . "\n" : $input);
        $this->lastNewline = $newline;
    }

    /**
     * Writes an empty line
     */
    public function emptyline(): void
    {
        echo "\n";
        $this->lastNewline = true;
    }


}