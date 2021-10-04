<?php

namespace ItiCps\Code;


use ItiCps\Code\Contracts\BufferInterface;

class Buffer implements BufferInterface
{
    private $tabSize = 3;
    private $column = 0;
    private $lastNewline = true;

    /**
     * @return int
     */
    public function getTabSize(): int
    {
        return $this->tabSize;
    }

    /**
     * @param int $tabSize
     */
    public function setTabSize($tabSize)
    {
        $this->tabSize = $tabSize;
    }

    /**
     * @return string
     */
    public function getTab(): string {
        return str_repeat(" ", $this->tabSize);
    }

    public function tab(int $inc = 1)
    {
        $this->column += $inc;
    }

    public function untab(int $dec = 1)
    {
        $this->column -= $dec;

        if ($this->column < 0) {
            $this->column = 0;
        }
    }

    protected function indent($str, $column)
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
    public function put(string $input, bool $newline = true)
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
    public function write(string $input, bool $newline = true)
    {
        echo $input . (($newline) ? "\n" : "");
        $this->lastNewline = $newline;
    }

    /**
     * Writes an empty line
     */
    public function emptyline()
    {
        echo "\n";
        $this->lastNewline = true;
    }


}